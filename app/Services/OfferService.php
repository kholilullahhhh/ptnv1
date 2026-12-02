<?php

namespace App\Services;

use App\Models\CoffeeLot;
use App\Models\Offer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Repositories\OfferRepository;
use App\Notifications\SimpleDbNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OfferService extends BaseService
{
    public function __construct(OfferRepository $repository, protected StockService $stockService)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function create(array $data)
    {
        $data['offerer_id'] = $data['offerer_id'] ?? auth()->id();
        $data['currency'] = $data['currency'] ?? 'IDR';
        $data['status'] = $data['status'] ?? 'pending';
        $data['total_amount'] = (float) $data['quantity_kg'] * (float) $data['unit_price'];
        $data['code'] = $data['code'] ?? $this->generateCode('OFR');

        if (! empty($data['lot_id'])) {
            $lot = CoffeeLot::findOrFail($data['lot_id']);
            $data['commodity_id'] = $data['commodity_id'] ?? $lot->commodity_id;
            $data['variety_id'] = $data['variety_id'] ?? $lot->variety_id;
            $data['grade_id'] = $data['grade_id'] ?? $lot->grade_id;
        }

        return parent::create($data);
    }

    public function accept(int $id): Offer
    {
        return DB::transaction(function () use ($id) {
            $offer = Offer::whereKey($id)->lockForUpdate()->with('lot')->firstOrFail();
            $user = auth()->user();
            abort_unless($offer->receiver_id === $user->id || in_array($user->role->slug ?? '', ['super-admin', 'admin'], true), 403, 'Bukan penerima penawaran.');
            abort_unless($offer->status === 'pending', 422, 'Penawaran tidak dalam status pending.');

            $lot = $offer->lot_id ? CoffeeLot::whereKey($offer->lot_id)->lockForUpdate()->firstOrFail() : null;
            abort_if(! $lot, 422, 'Penawaran Phase 5 harus terkait lot.');

            $sellerId = $lot->owner_id;
            $buyerId = $offer->offerer_id === $sellerId ? $offer->receiver_id : $offer->offerer_id;
            // purchase: offerer wants to buy from receiver (owner); sale: offerer sells to receiver
            if ($offer->direction === 'purchase') {
                $buyerId = $offer->offerer_id;
                $sellerId = $offer->receiver_id;
            } else {
                $sellerId = $offer->offerer_id;
                $buyerId = $offer->receiver_id;
            }
            abort_unless($lot->owner_id === $sellerId, 422, 'Pemilik lot tidak sesuai penjual.');

            $tx = Transaction::create([
                'code' => $this->generateCode('TRX'),
                'type' => $offer->direction === 'purchase' ? 'purchase' : 'sale',
                'seller_id' => $sellerId,
                'buyer_id' => $buyerId,
                'offer_id' => $offer->id,
                'transacted_at' => now(),
                'currency' => $offer->currency,
                'total_amount' => $offer->total_amount,
                'status' => 'confirmed',
                'notes' => $offer->notes,
            ]);

            TransactionItem::create([
                'transaction_id' => $tx->id,
                'lot_id' => $lot->id,
                'quantity_kg' => $offer->quantity_kg,
                'unit_price' => $offer->unit_price,
                'subtotal' => $offer->total_amount,
            ]);

            $this->stockService->transferLot($lot, $sellerId, $buyerId, (float) $offer->quantity_kg, Transaction::class, $tx->id, 'Accept offer ' . $offer->code);

            $offer->update(['status' => 'accepted', 'accepted_at' => now(), 'transaction_id' => $tx->id]);
            $offer->logCustomActivity('accepted', "Penawaran {$offer->code} diterima, transaksi {$tx->code} dibuat");

            $target = User::find($offer->offerer_id);
            if ($target) {
                $target->notify(new SimpleDbNotification('Penawaran diterima', "Penawaran {$offer->code} diterima. Transaksi {$tx->code} dibuat.", ['offer_id' => $offer->id, 'transaction_id' => $tx->id]));
            }

            return $offer->refresh();
        });
    }

    public function reject(int $id): Offer
    {
        $offer = Offer::findOrFail($id);
        $user = auth()->user();
        abort_unless($offer->receiver_id === $user->id || in_array($user->role->slug ?? '', ['super-admin', 'admin'], true), 403);
        abort_unless($offer->status === 'pending', 422, 'Penawaran tidak dalam status pending.');
        $offer->update(['status' => 'rejected']);
        $offer->logCustomActivity('rejected', "Penawaran {$offer->code} ditolak");
        return $offer;
    }

    public function cancel(int $id): Offer
    {
        $offer = Offer::findOrFail($id);
        $user = auth()->user();
        abort_unless($offer->offerer_id === $user->id || in_array($user->role->slug ?? '', ['super-admin', 'admin'], true), 403);
        abort_unless(in_array($offer->status, ['draft', 'pending'], true), 422, 'Penawaran tidak dapat dibatalkan.');
        $offer->update(['status' => 'cancelled']);
        return $offer;
    }

    public function assertParty(Offer $offer): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        if (in_array($slug, ['super-admin', 'admin'], true)) return;
        abort_unless(in_array($user->id, [$offer->offerer_id, $offer->receiver_id], true), 403);
    }

    private function generateCode(string $prefix): string
    {
        $base = $prefix . '-' . now()->format('Ymd') . '-';
        $n = (Offer::withTrashed()->where('code', 'like', $base . '%')->count()) + (Transaction::withTrashed()->where('code', 'like', $base . '%')->count()) + 1;
        return $base . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}

