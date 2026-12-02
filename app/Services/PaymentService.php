<?php

namespace App\Services;

use App\Models\Payment;
use App\Repositories\PaymentRepository;
use App\Notifications\SimpleDbNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService extends BaseService
{
    public function __construct(PaymentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function create(array $data)
    {
        $data['code'] = $data['code'] ?? $this->generateCode();
        $data['status'] = $data['status'] ?? 'pending';
        $data['payer_id'] = $data['payer_id'] ?? auth()->id();
        return parent::create($data);
    }

    public function visible()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        $q = Payment::with(['payer', 'payee', 'contract', 'transaction'])->latest('paid_at');
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $q->where(fn ($qq) => $qq->where('payer_id', $user->id)->orWhere('payee_id', $user->id));
        }
        return $q->get();
    }

    public function confirm(int $id): Payment
    {
        return DB::transaction(function () use ($id) {
            $payment = Payment::whereKey($id)->lockForUpdate()->firstOrFail();
            $user = auth()->user();
            abort_unless($payment->payee_id === $user->id || in_array($user->role->slug ?? '', ['super-admin', 'admin'], true), 403);
            abort_unless($payment->status === 'pending', 422, 'Pembayaran tidak pending.');
            $payment->update(['status' => 'confirmed', 'confirmed_at' => now()]);
            $payment->logCustomActivity('confirmed', "Pembayaran {$payment->code} dikonfirmasi");

            $payer = User::find($payment->payer_id);
            if ($payer) {
                $payer->notify(new SimpleDbNotification('Pembayaran dikonfirmasi', "Pembayaran {$payment->code} telah dikonfirmasi.", ['payment_id' => $payment->id]));
            }

            return $payment->refresh();
        });
    }

    public function reject(int $id): Payment
    {
        $payment = Payment::findOrFail($id);
        $user = auth()->user();
        abort_unless($payment->payee_id === $user->id || in_array($user->role->slug ?? '', ['super-admin', 'admin'], true), 403);
        abort_unless($payment->status === 'pending', 422, 'Pembayaran tidak pending.');
        $payment->update(['status' => 'rejected']);
        return $payment;
    }

    public function assertParty(Payment $payment): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        if (in_array($slug, ['super-admin', 'admin'], true)) return;
        abort_unless(in_array($user->id, [$payment->payer_id, $payment->payee_id], true), 403);
    }

    private function generateCode(): string
    {
        $base = 'PAY-' . now()->format('Ymd') . '-';
        $n = Payment::where('code', 'like', $base . '%')->count() + 1;
        return $base . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}

