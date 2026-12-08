<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerificationRequest;
use App\Http\Resources\Web\LandVerificationResource;
use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Services\LandService;
use App\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VerificationController extends Controller
{
    public function __construct(
        protected VerificationService $service,
        protected LandService $landService
    ) {}

    /**
     * GET /api/v1/web/verifications
     * Admin: semua histori. Collector: miliknya. Petani: lahan miliknya sendiri.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return LandVerificationResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/verifications/options
     * Pengganti create(): daftar lahan yang bisa diverifikasi
     * sesuai role user (collector / admin).
     */
    public function options(): JsonResponse
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if ($slug === 'collector') {
            $lands = FarmerLand::whereIn(
                'id',
                CollectorAssignment::where('collector_id', $user->id)
                    ->whereIn('status', ['assigned', 'in_progress'])
                    ->pluck('land_id')
            )
                ->with(['farmer', 'variety'])
                ->get();
        } else {
            $lands = FarmerLand::where('status', 'submitted')
                ->with(['farmer', 'variety'])
                ->get();
        }

        $mapLands = $this->landService->mapCollection($lands);

        return response()->json([
            'success' => true,
            'data'    => [
                'lands'     => $mapLands,
                'raw_lands' => $lands->map(fn ($land) => [
                    'id'      => $land->id,
                    'code'    => $land->code ?? null,
                    'status'  => $land->status ?? null,
                    'farmer'  => $land->farmer ? [
                        'id'   => $land->farmer->id,
                        'name' => $land->farmer->name,
                    ] : null,
                    'variety' => $land->variety ? [
                        'id'   => $land->variety->id,
                        'name' => $land->variety->name,
                    ] : null,
                ])->values(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/verifications
     */
    public function store(VerificationRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photos')) {
            $data['photos'] = $this->uploadPhotos($request->file('photos'));
        }

        $verification = $this->service->verify($data);

        if ($verification) {
            $verification->load(['land.farmer', 'land.variety', 'collector']);

            return (new LandVerificationResource($verification))
                ->additional([
                    'success' => true,
                    'message' => 'Hasil verifikasi tersimpan!',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hasil verifikasi tersimpan!',
        ], 201);
    }

    /**
     * GET /api/v1/web/verifications/{id}
     */
    public function show(int $id): JsonResponse|LandVerificationResource
    {
        $verification = $this->service->find($id);

        if (! $verification) {
            return $this->notFound();
        }

        $verification->load(['land.farmer', 'land.variety', 'collector']);

        return (new LandVerificationResource($verification))
            ->additional(['success' => true]);
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $files
     * @return array<int, string>
     */
    private function uploadPhotos(array $files): array
    {
        $service = app(\App\Services\FileUploadService::class);
        $paths = [];

        foreach ($files as $file) {
            $paths[] = $service->upload($file, 'verifications')->path;
        }

        return $paths;
    }

    /**
     * Response ketika verifikasi tidak ditemukan.
     */
    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Data verifikasi tidak ditemukan.',
        ], 404);
    }
}