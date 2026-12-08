<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LotRequest;
use App\Http\Resources\Web\LotResource;
use App\Models\CoffeeCommodity;
use App\Models\CoffeeGrade;
use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\User;
use App\Services\LotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LotController extends Controller
{
    /** Relasi dasar yang ditampilkan setelah store/update. */
    private const BASE_RELATIONS = ['owner', 'commodity', 'variety', 'grade'];

    public function __construct(
        protected LotService $service
    ) {}

    /**
     * GET /api/v1/web/lots
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $lots = $this->service->getPaginated($request->query());

        return LotResource::collection($lots)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/lots/options
     * Data dropdown untuk form create/edit (pengganti create() dan edit()).
     */
    public function options(Request $request): JsonResponse
    {
        $user = $request->user()->loadMissing('role');

        // Pemilik lot default = diri sendiri; admin memilih pemilik
        $owners = in_array($user->role->slug ?? '', ['super-admin', 'admin'], true)
            ? User::orderBy('name')->get(['id', 'name'])
            : collect([['id' => $user->id, 'name' => $user->name]]);

        return response()->json([
            'success' => true,
            'data'    => [
                'commodities' => CoffeeCommodity::where('is_active', true)->orderBy('name')->get(),
                'varieties'   => CoffeeVariety::where('is_active', true)->orderBy('name')->get(),
                'grades'      => CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get(),
                'owners'      => $owners,
            ],
        ]);
    }

    /**
     * POST /api/v1/web/lots
     */
    public function store(LotRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user()->loadMissing('role');
        $slug = $user->role->slug ?? '';

        // Selain admin, pemilik lot selalu diri sendiri
        if ($slug !== 'super-admin' && $slug !== 'admin') {
            $data['owner_id'] = $user->id;
        }

        $lot = $this->service->create($data);

        return (new LotResource($lot->loadMissing(self::BASE_RELATIONS)))
            ->additional([
                'success' => true,
                'message' => "Lot '{$lot->code}' berhasil dibuat",
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/v1/web/lots/{id}
     * Detail lot (juga dipakai untuk mengisi form edit).
     */
    public function show(int $id): LotResource
    {
        $lot = CoffeeLot::with([
            'owner',
            'commodity',
            'variety',
            'grade',
            'originLand',
            'harvest',
            'inspections.inspector',
            'targetLineages.sourceLot',
        ])->findOrFail($id);

        $this->service->assertOwner($lot);

        return (new LotResource($lot))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/lots/{id}
     */
    public function update(LotRequest $request, int $id): JsonResponse
    {
        $lot = CoffeeLot::findOrFail($id);
        $this->service->assertOwner($lot);

        $data = $request->validated();
        unset($data['harvest_id']);

        // Kuantitas asli tidak dapat diubah — sisa mengikuti pergerakan stok (Phase 5)
        unset($data['quantity_kg'], $data['owner_id']);

        $this->service->update($id, $data);

        return (new LotResource(CoffeeLot::with(self::BASE_RELATIONS)->findOrFail($id)))
            ->additional([
                'success' => true,
                'message' => 'Lot berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/lots/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $lot = CoffeeLot::findOrFail($id);
        $this->service->assertOwner($lot);

        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Lot berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus lot: ' . $e->getMessage(),
            ], 422);
        }
    }
}
