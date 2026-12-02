<?php

namespace App\Services;

use App\Models\CoffeeGrade;
use App\Models\CoffeeQualityInspection;
use App\Repositories\CoffeeQualityInspectionRepository;
use Illuminate\Support\Facades\DB;

/**
 * W3 — Inspeksi kualitas lot (histori append-only).
 */
class InspectionService extends BaseService
{
    public function __construct(CoffeeQualityInspectionRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Get inspections with pagination and search
     */
    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Catat inspeksi. Bila pelaku adalah admin/collector (inspector),
     * status dan grade lot langsung ditentukan; selain itu status pending.
     */
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = auth()->user();
            $isInspector = in_array($user->role->slug, ['super-admin', 'admin', 'collector'], true);

            $lot = \App\Models\CoffeeLot::findOrFail($data['lot_id']);

            $grade = $this->matchGrade($lot->commodity_id, (float) $data['total_score']);

            $inspection = parent::create([
                'lot_id' => $lot->id,
                'inspector_id' => $user->id,
                'inspected_at' => now(),
                'total_score' => $data['total_score'],
                'moisture_content' => $data['moisture_content'] ?? null,
                'defect_count' => $data['defect_count'] ?? 0,
                'cup_notes' => $data['cup_notes'] ?? null,
                'details' => $data['details'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => $isInspector ? ($grade ? 'passed' : 'failed') : 'pending',
                'grade_id' => $isInspector ? ($grade?->id) : null,
            ]);

            // Grade lot diperbarui bila passed (business rule #11)
            if ($isInspector && $grade) {
                $lot->update(['grade_id' => $grade->id]);
            }

            return $inspection;
        });
    }

    /**
     * Admin menyelesaikan inspeksi pending → passed/failed + perbarui grade lot.
     */
    public function finalize(int $id): CoffeeQualityInspection
    {
        $inspection = $this->find($id);

        abort_unless($inspection->status === 'pending', 403, 'Inspeksi sudah final.');

        $lot = $inspection->lot;
        $grade = $this->matchGrade($lot->commodity_id, (float) $inspection->total_score);

        DB::transaction(function () use ($inspection, $lot, $grade) {
            $inspection->update([
                'status' => $grade ? 'passed' : 'failed',
                'grade_id' => $grade?->id,
                'inspected_at' => $inspection->inspected_at ?? now(),
            ]);

            if ($grade) {
                $lot->update(['grade_id' => $grade->id]);
            }

            $lot->logCustomActivity(
                'inspected',
                "Lot '{$lot->code}' diperiksa: skor {$inspection->total_score} → " . ($grade ? "grade {$grade->code}" : 'gagal')
            );
        });

        return $inspection->refresh();
    }

    /**
     * Cari grade komoditas yang menampung skor (rentang min..max, null = terbuka).
     */
    public function matchGrade(int $commodityId, float $score): ?CoffeeGrade
    {
        return CoffeeGrade::where('commodity_id', $commodityId)
            ->where('is_active', true)
            ->get()
            ->first(function (CoffeeGrade $grade) use ($score) {
                $min = $grade->min_score !== null ? (float) $grade->min_score : -INF;
                $max = $grade->max_score !== null ? (float) $grade->max_score : INF;

                return $score >= $min && $score <= $max;
            });
    }

    /**
     * Ownership: pemilik lot atau admin.
     */
    public function assertLotOwner(\App\Models\CoffeeQualityInspection $inspection): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin', 'collector'], true)) {
            return;
        }

        if ($inspection->lot->owner_id !== $user->id) {
            abort(403, 'Anda hanya dapat memeriksa lot milik Anda sendiri.');
        }
    }
}
