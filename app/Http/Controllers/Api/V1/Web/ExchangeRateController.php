<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExchangeRateRequest;
use App\Http\Resources\Web\ExchangeRateResource;
use App\Models\ExchangeRate;
use App\Services\ExchangeRateService;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExchangeRateController extends Controller
{
    public function __construct(
        protected ExchangeRateService $service
    ) {}

    /**
     * GET /api/v1/web/rates
     * Menampilkan daftar kurs dengan pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $rates = $this->service->getPaginated($request->query());

        return ExchangeRateResource::collection($rates)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/rates/create
     * Informasi untuk form tambah kurs.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Form tambah kurs siap digunakan.',
            'data'    => null,
        ]);
    }

    /**
     * POST /api/v1/web/rates
     * Menyimpan kurs baru.
     */
    public function store(ExchangeRateRequest $request): JsonResponse
    {
        try {
            $rate = $this->service->create($request->validated());

            if ($rate instanceof ExchangeRate) {
                return (new ExchangeRateResource($rate))
                    ->additional([
                        'success' => true,
                        'message' => 'Kurs tersimpan',
                    ])
                    ->response()
                    ->setStatusCode(201);
            }

            return response()->json([
                'success' => true,
                'message' => 'Kurs tersimpan',
                'data'    => null,
            ], 201);

        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Kurs untuk mata uang dan tanggal tersebut sudah ada.',
                'data'    => null,
            ], 422);
        }
    }

    /**
     * GET /api/v1/web/rates/{id}/edit
     * Mengambil data kurs untuk form edit.
     */
    public function edit(int $id): JsonResponse
    {
        try {
            $rate = ExchangeRate::findOrFail($id);

            return (new ExchangeRateResource($rate))
                ->additional([
                    'success' => true,
                    'message' => 'Data kurs berhasil diambil.',
                ])
                ->response();

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kurs tidak ditemukan.',
                'data'    => null,
            ], 404);
        }
    }

    /**
     * PUT /api/v1/web/rates/{id}
     * Memperbarui data kurs.
     */
    public function update(ExchangeRateRequest $request, int $id): JsonResponse
    {
        try {
            $this->service->update($id, $request->validated());

            $rate = ExchangeRate::findOrFail($id);

            return (new ExchangeRateResource($rate))
                ->additional([
                    'success' => true,
                    'message' => 'Kurs diperbarui',
                ])
                ->response();

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kurs tidak ditemukan.',
                'data'    => null,
            ], 404);
        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Kurs untuk mata uang dan tanggal tersebut sudah ada.',
                'data'    => null,
            ], 422);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui kurs: ' . $e->getMessage(),
                'data'    => null,
            ], 422);
        }
    }

    /**
     * DELETE /api/v1/web/rates/{id}
     * Menghapus data kurs.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Kurs dihapus',
                'data'    => null,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kurs tidak ditemukan.',
                'data'    => null,
            ], 404);

        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kurs',
                'data'    => null,
            ], 422);
        }
    }
}
