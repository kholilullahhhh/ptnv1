<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $service
    ) {}

    /**
     * GET /api/v1/web/transactions
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return TransactionResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/transactions/options
     * Pengganti create() karena tidak ada data tambahan
     * yang dibutuhkan untuk form tambah transaksi.
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [],
        ]);
    }

    /**
     * GET /api/v1/web/transactions/{id}
     * Detail transaksi.
     */
    public function show(int $id): JsonResponse|TransactionResource
    {
        $tx = Transaction::with(['seller', 'buyer', 'offer', 'items.lot', 'payments'])->find($id);

        if (! $tx) {
            return $this->notFound();
        }

        // Pastikan user berhak melihat transaksi ini
        $this->service->assertParty($tx);

        return (new TransactionResource($tx))
            ->additional(['success' => true]);
    }

    /**
     * Response ketika transaksi tidak ditemukan.
     */
    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Transaksi tidak ditemukan.',
        ], 404);
    }
}
