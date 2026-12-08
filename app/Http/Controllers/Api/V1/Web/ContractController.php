<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Http\Resources\Web\ContractResource;
use App\Models\Contract;
use App\Services\ContractService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContractController extends Controller
{
    public function __construct(
        protected ContractService $service
    ) {}

    /**
     * GET /api/v1/web/contracts
     * Menampilkan daftar kontrak.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $contracts = $this->service->getPaginated($request->query());

        return ContractResource::collection($contracts)
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/contracts
     * Membuat kontrak baru.
     */
    public function store(ContractRequest $request): JsonResponse
    {
        $contract = $this->service->create($request->validated());

        if ($contract instanceof Contract) {
            return (new ContractResource($contract))
                ->additional([
                    'success' => true,
                    'message' => 'Kontrak berhasil dibuat.',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kontrak berhasil dibuat.',
            'data'    => null,
        ], 201);
    }

    /**
     * GET /api/v1/web/contracts/{id}
     * Menampilkan detail kontrak.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $contract = Contract::with([
                'buyer',
                'seller',
                'commodity',
                'grade',
                'payments',
                'transactions',
            ])->findOrFail($id);

            $this->service->assertParty($contract);

            return (new ContractResource($contract))
                ->additional([
                    'success' => true,
                    'message' => 'Detail kontrak berhasil diambil.',
                ])
                ->response();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kontrak tidak ditemukan.',
                'data'    => null,
            ], 404);
        }
    }


    /**
     * GET /api/v1/web/contracts/{id}/edit
     * Mengambil data kontrak dan opsi untuk form edit.
     */
    public function edit(int $id): JsonResponse
    {
        try {
            $contract = Contract::findOrFail($id);

            $this->service->assertParty($contract);

            $users = \App\Models\User::orderBy('name')->get();

            $commodities = \App\Models\CoffeeCommodity::where('is_active', true)
                ->orderBy('name')
                ->get();

            $grades = \App\Models\CoffeeGrade::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'contract'   => new ContractResource($contract),
                    'users'      => $users,
                    'commodities' => $commodities,
                    'grades'     => $grades,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kontrak tidak ditemukan.',
                'data'    => null,
            ], 404);
        }
    }


    /**
     * PUT /api/v1/web/contracts/{id}
     * Memperbarui kontrak.
     */
    public function update(ContractRequest $request, int $id): JsonResponse
    {
        try {
            $contract = Contract::findOrFail($id);

            $this->service->assertParty($contract);

            $data = $request->validated();

            $data['total_value'] = (float) $data['quantity_kg']
                * (float) $data['unit_price'];

            $this->service->update($id, $data);

            $contract = Contract::with([
                'buyer',
                'seller',
                'commodity',
                'grade',
                'payments',
                'transactions',
            ])->findOrFail($id);

            return (new ContractResource($contract))
                ->additional([
                    'success' => true,
                    'message' => 'Kontrak berhasil diperbarui.',
                ])
                ->response();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kontrak tidak ditemukan.',
                'data'    => null,
            ], 404);
        }
    }
}
