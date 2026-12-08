<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\HarvestRequest;
use App\Http\Resources\Web\HarvestResource;
use App\Models\CoffeeHarvest;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Services\HarvestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HarvestController extends Controller
{
    public function __construct(
        protected HarvestService $service
    ) {}

    /**
     * GET /api/v1/web/harvests
     * Petani melihat panennya sendiri; role lain melihat semua
     * (pembatasan ini ditangani HarvestService).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $harvests = $this->service->getPaginated($request->query());

        return HarvestResource::collection($harvests)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/harvests/options
     * Data dropdown untuk form create (pengganti create()).
     */
    public function options(Request $request): JsonResponse
    {
        $user = $request->user()->loadMissing('role');
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            $lands = FarmerLand::where('status', 'verified')->with('farmer')->get();
        } else {
            $lands = FarmerLand::where('farmer_id', $user->id)
                ->where('status', 'verified')
                ->get();
        }

        $varieties = CoffeeVariety::where('is_active', true)
            ->with('commodity')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'lands'     => $lands,
                'varieties' => $varieties,
            ],
        ]);
    }

    /**
     * GET /api/v1/web/harvests/{id}
     * Pengganti halaman edit: mengambil satu data untuk diisi ke form.
     */
    public function show(int $id): HarvestResource
    {
        $harvest = CoffeeHarvest::with('lots')->findOrFail($id);
        $this->service->assertOwner($harvest);

        return (new HarvestResource($harvest))
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/harvests
     */
    public function store(HarvestRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Panen selalu tercatat atas nama pemilik lahan
        $land = FarmerLand::findOrFail($data['land_id']);
        $data['farmer_id'] = $land->farmer_id;

        $harvest = $this->service->create($data);
        $harvest->load('lots');
        $lot = $harvest->lots->first();

        return (new HarvestResource($harvest))
            ->additional([
                'success' => true,
                'message' => $lot
                    ? "Panen tercatat — lot '{$lot->code}' dibuat otomatis."
                    : 'Panen tercatat.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PUT /api/v1/web/harvests/{id}
     */
    public function update(HarvestRequest $request, int $id): JsonResponse
    {
        $harvest = CoffeeHarvest::findOrFail($id);
        $this->service->assertOwner($harvest);

        $this->service->update($id, $request->validated());

        return (new HarvestResource(CoffeeHarvest::with('lots')->findOrFail($id)))
            ->additional([
                'success' => true,
                'message' => 'Panen berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/harvests/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $harvest = CoffeeHarvest::findOrFail($id);
        $this->service->assertOwner($harvest);

        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Panen berhasil dihapus',
        ]);
    }
}
