<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfferRequest;
use App\Http\Resources\Web\OfferResource;
use App\Models\CoffeeLot;
use App\Models\Offer;
use App\Models\User;
use App\Services\OfferService;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class OfferController extends Controller
{
    /** Relasi yang ditampilkan di respons. */
    private const RELATIONS = ['offerer', 'receiver', 'lot', 'commodity', 'variety', 'grade'];

    public function __construct(protected OfferService $service) {}

    /**
     * GET /api/v1/web/offers
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $offers = $this->service->getPaginated($request->query());

        return OfferResource::collection($offers)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/offers/options
     * Data dropdown untuk form create (pengganti create()).
     */
    public function options(Request $request): JsonResponse
    {
        $lots = CoffeeLot::with(['owner', 'commodity', 'variety', 'grade'])
            ->where('status', 'available')
            ->where('remaining_kg', '>', 0)
            ->get()
            ->map(fn($lot) => [
                'id'           => $lot->id,
                'code'         => $lot->code,
                'remaining_kg' => $lot->remaining_kg,
                'owner'        => ['id' => $lot->owner?->id, 'name' => $lot->owner?->name],
                'commodity'    => ['id' => $lot->commodity?->id, 'name' => $lot->commodity?->name],
                'variety'      => ['id' => $lot->variety?->id, 'name' => $lot->variety?->name],
                'grade'        => ['id' => $lot->grade?->id, 'name' => $lot->grade?->name],
            ])
            ->values();

        $users = User::where('id', '!=', $request->user()->id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data'    => [
                'lots'     => $lots,
                'users'    => $users,
                'statuses' => Offer::STATUSES,
            ],
        ]);
    }

    /**
     * POST /api/v1/web/offers
     * Penawaran tidak mengubah stok sampai diterima.
     */
    public function store(OfferRequest $request): JsonResponse
    {
        $offer = $this->service->create($request->validated());

        $message = 'Penawaran berhasil dibuat. Penawaran tidak mengubah stok sampai diterima.';

        if ($offer instanceof Offer) {
            return (new OfferResource($offer->loadMissing(self::RELATIONS)))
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
     * GET /api/v1/web/offers/{id}
     */
    public function show(int $id): OfferResource
    {
        $offer = Offer::with(self::RELATIONS)->findOrFail($id);

        $this->service->assertParty($offer);

        return (new OfferResource($offer))
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/offers/{id}/accept
     */
    public function accept(int $id): JsonResponse
    {
        return $this->transition(
            $id,
            fn() => $this->service->accept($id),
            'Penawaran diterima dan transaksi/stok diperbarui.'
        );
    }

    /**
     * POST /api/v1/web/offers/{id}/reject
     */
    public function reject(int $id): JsonResponse
    {
        return $this->transition(
            $id,
            fn() => $this->service->reject($id),
            'Penawaran ditolak.'
        );
    }

    /**
     * POST /api/v1/web/offers/{id}/cancel
     */
    public function cancel(int $id): JsonResponse
    {
        return $this->transition(
            $id,
            fn() => $this->service->cancel($id),
            'Penawaran dibatalkan.'
        );
    }

    /**
     * Menjalankan perubahan status penawaran lalu mengembalikan data terbaru.
     */
    private function transition(int $id, Closure $action, string $message): JsonResponse
    {
        try {
            $action();

            return (new OfferResource(Offer::with(self::RELATIONS)->findOrFail($id)))
                ->additional(['success' => true, 'message' => $message])
                ->response();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Penawaran tidak ditemukan.',
            ], 404);
        } catch (AuthorizationException | HttpExceptionInterface $e) {
            // Penolakan akses (403) dari service tidak diubah menjadi 422
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
