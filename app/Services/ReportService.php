<?php

namespace App\Services;

use App\Models\CoffeeLot;
use App\Models\Contract;
use App\Models\FarmerLand;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function summary(User $user): array
    {
        $slug = $user->role->slug ?? '';
        $scoped = ! in_array($slug, ['super-admin', 'admin'], true);

        $landQ = FarmerLand::query();
        $lotQ = CoffeeLot::query();
        $offerQ = Offer::query();
        $txQ = Transaction::query();
        $contractQ = Contract::query();
        $paymentQ = Payment::query();

        if ($scoped) {
            $uid = $user->id;
            $landQ->where('farmer_id', $uid);
            $lotQ->where(function ($q) use ($uid) {
                $q->where('owner_id', $uid)->orWhereHas('harvest', fn ($h) => $h->where('recorded_by', $uid));
            });
            $offerQ->where(fn ($q) => $q->where('offerer_id', $uid)->orWhere('receiver_id', $uid));
            $txQ->where(fn ($q) => $q->where('seller_id', $uid)->orWhere('buyer_id', $uid));
            $contractQ->where(fn ($q) => $q->where('seller_id', $uid)->orWhere('buyer_id', $uid));
            $paymentQ->where(fn ($q) => $q->where('payer_id', $uid)->orWhere('payee_id', $uid));
        }

        $stockQ = StockMovement::query();
        if ($scoped) {
            $uid = $user->id;
            $stockQ->where(fn ($q) => $q->where('from_owner_id', $uid)->orWhere('to_owner_id', $uid)->orWhere('created_by', $uid));
        }

        return [
            'lands' => $landQ->count(),
            'lands_verified' => (clone $landQ)->where('status', 'verified')->count(),
            'lots' => $lotQ->count(),
            'lot_qty' => (float) (clone $lotQ)->sum('quantity_kg'),
            'offers' => $offerQ->count(),
            'offers_accepted' => (clone $offerQ)->where('status', 'accepted')->count(),
            'transactions' => $txQ->count(),
            'transaction_value' => (float) (clone $txQ)->sum('total_amount'),
            'contracts' => $contractQ->count(),
            'contracts_active' => (clone $contractQ)->whereIn('status', ['active', 'partially_fulfilled'])->count(),
            'payments' => $paymentQ->count(),
            'payments_confirmed' => (float) (clone $paymentQ)->where('status', 'confirmed')->sum('amount'),
            'stock_movements' => $stockQ->count(),
        ];
    }

    public function recentTransactions(User $user, int $limit = 10)
    {
        $slug = $user->role->slug ?? '';
        $q = Transaction::with(['seller', 'buyer'])->latest('transacted_at');
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $q->where(fn ($qq) => $qq->where('seller_id', $user->id)->orWhere('buyer_id', $user->id));
        }
        return $q->limit($limit)->get();
    }

    public function recentPayments(User $user, int $limit = 10)
    {
        $slug = $user->role->slug ?? '';
        $q = Payment::with(['payer', 'payee', 'contract'])->latest('paid_at');
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $q->where(fn ($qq) => $qq->where('payer_id', $user->id)->orWhere('payee_id', $user->id));
        }
        return $q->limit($limit)->get();
    }
}
