<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LandRequest;
use App\Http\Resources\Web\ActivityLogResource;
use App\Http\Resources\Web\LandResource;
use App\Models\ActivityLog;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Models\Role;
use App\Models\User;
use App\Services\FileUploadService;
use App\Services\LandService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LandController extends Controller
{
    public function __construct(
        protected LandService $service
    ) {}

    /**
     * GET /api/v1/web/lands
     * Farmer melihat lahan sendiri; admin semua; collector yang ditugaskan;
     * pengepul/koperasi hanya lahan terverifikasi
     * (pembatasan ini ditangani LandService).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $lands = $this->service->getPaginated($request->query());
        $mapLands = $this->service->mapCollection($lands->getCollection());

        return LandResource::collection($lands)
            ->additional([
                'success' => true,
                'map'     => $mapLands,
            ]);
    }

    /**
     * GET /api/v1/web/lands/options
     * Data dropdown untuk form create (pengganti create()).
     */
    public function options(Request $request): JsonResponse
    {
        $user = $request->user()->loadMissing('role');
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            $farmers = User::whereIn('role_id', Role::where('slug', 'farmer')->pluck('id'))
                ->orderBy('name')
                ->get(['id', 'name']);
        } else {
            $farmers = collect([['id' => $user->id, 'name' => $user->name]]);
        }

        $varieties = CoffeeVariety::where('is_active', true)
            ->with('commodity')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'farmers'   => $farmers,
                'varieties' => $varieties,
            ],
        ]);
    }

    /**
     * POST /api/v1/web/lands   (multipart/form-data bila ada foto)
     */
    public function store(LandRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user()->loadMissing('role');
        $slug = $user->role->slug ?? '';

        // Farmer selalu membuat lahan untuk dirinya sendiri
        if ($slug !== 'super-admin' && $slug !== 'admin') {
            $data['farmer_id'] = $user->id;
        }

        if ($request->hasFile('photos')) {
            $data['photos'] = $this->uploadPhotos($request->file('photos'));
        }

        $land = $this->service->create($data);

        $message = 'Lahan berhasil ditambahkan — ajukan untuk verifikasi.';

        if ($land instanceof Model) {
            return (new LandResource($land->loadMissing(['farmer', 'variety'])))
                ->additional(['success' => true, 'message' => $message])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ], 201);
    }

    /**
     * GET /api/v1/web/lands/{id}
     * Detail lahan, termasuk data peta dan riwayat aktivitas.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $land = FarmerLand::with([
            'farmer',
            'variety',
            'verifications.collector',
            'reports.collector',
            'assignments.collector',
            'harvests',
        ])->findOrFail($id);

        $this->service->authorizeView($land);

        $role = $request->user()->loadMissing('role')->role->slug ?? '';
        $isAssignedCollector = $role === 'collector'
            && $this->service->isAssignedCollector($land, $request->user()->id);

        $activityLogs = ActivityLog::with('user')
            ->where('subject_type', FarmerLand::class)
            ->where('subject_id', $land->id)
            ->latest()
            ->limit(25)
            ->get();

        return (new LandResource($land))
            ->additional([
                'success'               => true,
                'map_data'              => $this->service->mapData($land),
                'activity_logs'         => ActivityLogResource::collection($activityLogs)->resolve(),
                'is_assigned_collector' => $isAssignedCollector,
            ])
            ->response();
    }

    /**
     * PUT /api/v1/web/lands/{id}
     *
     * Catatan: Laravel tidak membaca multipart/form-data pada method PUT.
     * Jika ikut mengirim foto, kirim sebagai POST dengan field "_method" = "PUT".
     */
    public function update(LandRequest $request, int $id): JsonResponse
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        $data = $request->validated();
        unset($data['farmer_id']);

        if ($request->hasFile('photos')) {
            $data['photos'] = array_merge($land->photos ?? [], $this->uploadPhotos($request->file('photos')));
        } elseif (isset($data['remove_photos'])) {
            unset($data['remove_photos']);
        }

        $this->service->update($id, $data);

        return (new LandResource(FarmerLand::with(['farmer', 'variety'])->findOrFail($id)))
            ->additional([
                'success' => true,
                'message' => 'Lahan berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/lands/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Lahan berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus lahan: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * POST /api/v1/web/lands/{id}/submit
     * Ajukan lahan untuk verifikasi (W1).
     */
    public function submit(int $id): JsonResponse
    {
        $this->service->submit($id);

        return response()->json([
            'success' => true,
            'message' => 'Lahan diajukan untuk verifikasi',
        ]);
    }

    private function uploadPhotos(array $files): array
    {
        $service = app(FileUploadService::class);
        $paths = [];

        foreach ($files as $file) {
            $paths[] = $service->upload($file, 'lands')->path;
        }

        return $paths;
    }
}
