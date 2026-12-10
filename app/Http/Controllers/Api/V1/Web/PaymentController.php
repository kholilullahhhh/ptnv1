<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Http\Resources\Web\PaymentResource;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PaymentService;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class PaymentController extends Controller
{
    /** Relasi yang ditampilkan di respons. */
    private const RELATIONS = ['payer', 'payee'];

    public function __construct(protected PaymentService $service) {}

    /**
     * GET /api/v1/web/payments
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $payments = $this->service->getPaginated($request->query());

        return PaymentResource::collection($payments)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/payments/options
     * Data dropdown untuk form create (pengganti create()).
     */
    public function options(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'users'        => User::where('id', '!=', $request->user()->id)
                    ->orderBy('name')
                    ->get(['id', 'name']),
                'contracts'    => Contract::orderByDesc('id')->get()
                    ->map(fn($contract) => ['id' => $contract->id, 'code' => $contract->code])
                    ->values(),
                'transactions' => Transaction::orderByDesc('id')->get()
                    ->map(fn($transaction) => ['id' => $transaction->id, 'code' => $transaction->code])
                    ->values(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/payments
     */
    public function store(PaymentRequest $request): JsonResponse
    {
        $payment = $this->service->create($request->validated());

        $message = 'Pembayaran dicatat (pending).';

        if ($payment instanceof Payment) {
            return (new PaymentResource($payment->loadMissing(self::RELATIONS)))
                ->additional(['success' => true, 'message' => $message])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json(['success' => true, 'message' => $message], 201);
    }

    /**
     * POST /api/v1/web/payments/{id}/confirm
     */
    public function confirm(int $id): JsonResponse
    {
        return $this->transition($id, fn() => $this->service->confirm($id), 'Pembayaran dikonfirmasi.');
    }

    /**
     * POST /api/v1/web/payments/{id}/reject
     */
    public function reject(int $id): JsonResponse
    {
        return $this->transition($id, fn() => $this->service->reject($id), 'Pembayaran ditolak.');
    }

    /**
     * Menjalankan perubahan status pembayaran lalu mengembalikan data terbaru.
     */
    private function transition(int $id, Closure $action, string $message): JsonResponse
    {
        try {
            $action();

            return (new PaymentResource(Payment::with(self::RELATIONS)->findOrFail($id)))
                ->additional(['success' => true, 'message' => $message])
                ->response();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan.',
            ], 404);
        } catch (AuthorizationException | HttpExceptionInterface $e) {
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
