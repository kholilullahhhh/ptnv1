<?php

namespace App\Services;

use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Models\User;
use App\Repositories\FarmerLandRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LandService extends BaseService
{
    public function __construct(
        FarmerLandRepository $repository,
        protected LandGeometryService $geometry
    ) {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Buat lahan baru. Petani mengirim langsung berstatus submitted agar
     * masuk antrean collector; admin/collector tetap mulai dari draft.
     */
    public function create(array $data, ?string $status = null): FarmerLand
    {
        $data['status'] = $status ?? 'draft';
        $data['submitted_at'] = $data['status'] === 'submitted' ? now() : null;
        $data = $this->applyGeospatialData($data);

        // Petani tidak mengisi luas (dilengkapi collector saat survei), jadi
        // default 0 agar kolom NOT NULL terpenuhi sebelum diverifikasi.
        $data['area_hectares'] = $data['area_hectares'] ?? 0;

        $land = parent::create($data);

        if ($land->hasBoundary()) {
            $land->logCustomActivity(
                'boundary_saved',
                "Batas lahan '{$land->name}' disimpan ({$land->calculated_area_hectare} ha)",
                [
                    'area_sqm' => (float) $land->calculated_area_sqm,
                    'area_hectare' => (float) $land->calculated_area_hectare,
                    'point_count' => $this->geometry->pointCountFromGeometry($land->boundary_geojson),
                ]
            );
        }

        if ($land->status === 'submitted') {
            $land->logCustomActivity('submitted', "Lahan '{$land->name}' diajukan untuk verifikasi");
        }

        return $land;
    }

    /**
     * Update lahan — hanya boleh selama belum diverifikasi.
     *
     * @param  bool  $allowStatus  Dipakai alur internal (petani submit ulang).
     */
    public function update(int $id, array $data, bool $allowStatus = false)
    {
        $land = $this->find($id);

        abort_if(in_array($land->status, ['verified'], true), 403, 'Lahan terverifikasi tidak dapat diubah.');

        if (! $allowStatus) {
            unset($data['status'], $data['submitted_at']);
        }

        $data = $this->applyGeospatialData($data, $land);
        $updated = parent::update($id, $data);

        if (array_key_exists('boundary_geojson', $data) && $updated->hasBoundary()) {
            $updated->logCustomActivity(
                'boundary_updated',
                "Batas lahan '{$updated->name}' diperbarui ({$updated->calculated_area_hectare} ha)",
                [
                    'area_sqm' => (float) $updated->calculated_area_sqm,
                    'area_hectare' => (float) $updated->calculated_area_hectare,
                    'point_count' => $this->geometry->pointCountFromGeometry($updated->boundary_geojson),
                ]
            );
        }

        return $updated;
    }

    /**
     * Petani mengajukan lahan untuk verifikasi (W1: draft|rejected|revision → submitted).
     */
    public function submit(int $id): FarmerLand
    {
        $land = $this->find($id);

        $this->assertOwner($land);

        abort_unless(
            in_array($land->status, ['draft', 'rejected', 'revision'], true),
            403,
            'Hanya lahan berstatus draft, ditolak, atau revisi yang dapat diajukan.'
        );

        DB::transaction(function () use ($land) {
            $land->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
            $land->logCustomActivity('submitted', "Lahan '{$land->name}' diajukan untuk verifikasi");
        });

        return $land->refresh();
    }

    /**
     * Petani memperbarui data dasarnya. Jika lahan baru ditolak/diminta
     * revisi, simpan sekaligus mengajukannya kembali agar tidak ada
     * langkah tambahan yang membingungkan.
     */
    public function updateByFarmer(FarmerLand $land, array $data): FarmerLand
    {
        if (in_array($land->status, ['draft', 'rejected', 'revision'], true)) {
            $data['status'] = 'submitted';
            $data['submitted_at'] = now();
        }

        return $this->update($land->id, $data, true);
    }

    /**
     * Ownership: petani hanya boleh menyentuh lahan miliknya sendiri.
     * Admin/super-admin lolos. Collector boleh mengubah lahan yang
     * ditugaskan untuk melengkapi data lapangan.
     */
    public function assertOwner(FarmerLand $land): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($land->farmer_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengelola lahan milik Anda sendiri.');
        }
    }

    /**
     * Aturan edit data lahan (form biasa maupun form survei collector).
     */
    public function assertCanEdit(FarmerLand $land): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($land->farmer_id === $user->id) {
            abort_if($land->status === 'verified', 403, 'Lahan terverifikasi tidak dapat diubah.');
            abort_if(
                $land->hasActiveAssignment(),
                403,
                'Lahan sedang diperiksa collector. Perubahan data petani ditahan sampai verifikasi selesai.'
            );

            return;
        }

        if ($slug === 'collector') {
            abort_unless(
                $this->isAssignedCollector($land, $user->id),
                403,
                'Lahan ini tidak ditugaskan kepada Anda.'
            );
            abort_if($land->status === 'verified', 403, 'Lahan sudah terverifikasi dan tidak dapat diubah.');

            return;
        }

        abort(403, 'Anda tidak memiliki akses untuk mengubah lahan ini.');
    }

    /**
     * Hanya collector (atau super-admin) yang melengkapi & memverifikasi.
     * Collector yang membuka lahan dari antrean otomatis mengambil tugas.
     */
    public function assertCanSurvey(FarmerLand $land): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        $slug = $user->role->slug ?? '';

        if ($slug === 'super-admin') {
            return;
        }

        if ($slug !== 'collector') {
            abort(403, 'Hanya collector yang dapat melengkapi dan memverifikasi lahan.');
        }

        $this->claimForSurvey($land, $user);
    }

    /**
     * Ambil lahan dari antrean collector lain (self-assign).
     * Idempoten: collector yang sama tidak mendapat tugas ganda.
     */
    public function claimForSurvey(FarmerLand $land, User $collector): CollectorAssignment
    {
        $existing = $land->assignments()
            ->where('collector_id', $collector->id)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->first();

        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($land, $collector) {
            // Kunci baris lahan agar dua collector tidak mengambil tugas yang sama.
            $fresh = FarmerLand::whereKey($land->id)->lockForUpdate()->firstOrFail();

            // Hanya lahan yang benar-benar diajukan petani yang bisa disurvei.
            // Status revision berarti menunggu petani memperbaiki datanya dulu.
            abort_unless(
                $fresh->status === 'submitted',
                403,
                'Lahan belum diajukan atau sedang menunggu revisi dari petani.'
            );

            abort_if(
                $fresh->assignments()->whereIn('status', ['assigned', 'in_progress'])->exists(),
                403,
                'Lahan sedang ditangani collector lain.'
            );

            $assignment = CollectorAssignment::create([
                'land_id' => $fresh->id,
                'collector_id' => $collector->id,
                'assigned_by' => $collector->id,
                'status' => 'assigned',
                'assigned_at' => now(),
            ]);

            $fresh->logCustomActivity(
                'assignment_claimed',
                "Lahan '{$fresh->name}' diambil collector {$collector->name} untuk survei"
            );

            return $assignment;
        });
    }

    /**
     * Catat bahwa data lahan sudah dilengkapi collector.
     */
    public function markCompleted(FarmerLand $land, int $userId): FarmerLand
    {
        $land->forceFill([
            'completed_by' => $userId,
            'completed_at' => now(),
        ])->save();

        return $land->refresh();
    }

    /**
     * Collector hanya boleh melihat lahan yang ditugaskan kepadanya.
     * Kelompok/koperasi hanya boleh melihat lahan terverifikasi.
     */
    public function authorizeView(FarmerLand $land): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($land->farmer_id === $user->id) {
            return;
        }

        if ($slug === 'collector') {
            $assigned = $land->assignments()
                ->where('collector_id', $user->id)
                ->exists();

            if ($assigned) {
                return;
            }

            // Antrean terbuka: collector boleh melihat lahan submitted/revision
            // yang belum dipegang collector lain sebelum mengambil tugas.
            abort_unless(
                in_array($land->status, ['submitted', 'revision'], true) && ! $land->hasActiveAssignment(),
                403,
                'Lahan ini tidak ditugaskan kepada Anda.'
            );

            return;
        }

        if (in_array($slug, ['kelompok', 'cooperative', 'exporter'], true)) {
            abort_unless($land->status === 'verified', 403, 'Lahan belum terverifikasi.');
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke lahan ini.');
    }

    public function isAssignedCollector(FarmerLand $land, int $userId): bool
    {
        return $land->assignments()->where('collector_id', $userId)->exists();
    }

    /**
     * Data siap pakai untuk peta Leaflet.
     */
    public function mapData(FarmerLand $land): array
    {
        $boundary = $land->boundary_geojson;
        $outerRing = $this->outerRing($boundary);

        return [
            'id' => $land->id,
            'code' => $land->land_code,
            'name' => $land->name,
            'owner' => $land->farmer->name ?? '-',
            'variety' => $land->variety->name ?? '-',
            'status' => $land->status,
            'status_label' => $land->status_label,
            'color' => $land->map_color,
            'area_hectare' => (float) $land->display_area_hectare,
            'area_sqm' => (float) ($land->calculated_area_sqm ?? 0),
            'centroid_latitude' => $land->centroid_latitude !== null ? (float) $land->centroid_latitude : null,
            'centroid_longitude' => $land->centroid_longitude !== null ? (float) $land->centroid_longitude : null,
            'point_count' => $this->geometry->pointCountFromGeometry($boundary),
            'boundary' => $boundary,
            'detail' => $land->detail_geojson,
            'coordinates' => $outerRing,
            'plant_count' => $land->plant_count,
            'submitted_at' => $land->submitted_at?->format('d M Y H:i'),
            'created_at' => $land->created_at?->format('d M Y H:i'),
            'show_url' => route('lands.show', $land->id),
        ];
    }

    /**
     * @param  Collection<int, FarmerLand>  $lands
     * @return array<int, array<string, mixed>>
     */
    public function mapCollection(Collection $lands): array
    {
        return $lands
            ->filter(fn (FarmerLand $land) => $land->hasBoundary())
            ->map(fn (FarmerLand $land) => $this->mapData($land))
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0: float, 1: float}>
     */
    public function outerRing(?array $geometry): array
    {
        if (! is_array($geometry) || empty($geometry['coordinates'])) {
            return [];
        }

        $coordinates = $geometry['type'] === 'Polygon'
            ? $geometry['coordinates'][0] ?? []
            : ($geometry['coordinates'][0][0] ?? []);

        return array_map(
            fn ($position) => [(float) $position[0], (float) $position[1]],
            is_array($coordinates) ? $coordinates : []
        );
    }

    /**
     * Hitung dan simpan metadata geospasial dari boundary yang dikirim.
     * Semua hasil kalkulasi dihitung ulang di backend — input klien tidak dipercaya.
     */
    private function applyGeospatialData(array $data, ?FarmerLand $existing = null): array
    {
        if (array_key_exists('boundary_geojson', $data)) {
            if (empty($data['boundary_geojson'])) {
                $data['boundary_geojson'] = null;
                $data['centroid_latitude'] = null;
                $data['centroid_longitude'] = null;
                $data['calculated_area_sqm'] = null;
                $data['calculated_area_hectare'] = null;
                $data['boundary_updated_at'] = null;

                if (($data['area_hectares'] ?? null) === null && $existing) {
                    $data['area_hectares'] = $existing->area_hectares;
                }
            } else {
                try {
                    $metrics = $this->geometry->analyze($data['boundary_geojson']);
                } catch (InvalidArgumentException $e) {
                    abort(422, $e->getMessage());
                }

                $data['boundary_geojson'] = $metrics['geometry'];
                $data['centroid_latitude'] = $metrics['centroid_lat'];
                $data['centroid_longitude'] = $metrics['centroid_lon'];
                $data['calculated_area_sqm'] = $metrics['area_sqm'];
                $data['calculated_area_hectare'] = $metrics['area_hectare'];
                $data['boundary_updated_at'] = now();

                // area_hectares tetap dipertahankan sebagai luas final untuk
                // kompatibilitas modul panen/verifikasi yang sudah ada.
                $data['area_hectares'] = round($metrics['area_hectare'], 2);
                $data['latitude'] = $metrics['centroid_lat'];
                $data['longitude'] = $metrics['centroid_lon'];
            }
        }

        if (array_key_exists('detail_geojson', $data)) {
            $data['detail_geojson'] = empty($data['detail_geojson'])
                ? null
                : $this->geometry->normalizeDetails($data['detail_geojson']);
        }

        return $data;
    }
}
