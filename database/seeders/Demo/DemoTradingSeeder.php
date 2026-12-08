<?php

namespace Database\Seeders\Demo;

use App\Models\CoffeeLot;
use App\Models\InventoryStock;
use App\Models\Offer;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoTradingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        $farmers = DemoUserSeeder::usersByRole('farmer');
        $kelompoks = DemoUserSeeder::usersByRole('kelompok');
        $coops = DemoUserSeeder::usersByRole('cooperative');
        $exporters = DemoUserSeeder::usersByRole('exporter');
        if (! $admin || $farmers->isEmpty() || $kelompoks->isEmpty()) {
            return;
        }

        $buyers = $kelompoks->values();
        $sellers = $farmers->values();
        $lots = CoffeeLot::where('code', 'like', 'DEMO-LOT-%')->orderBy('id')->get()->values();
        if ($lots->count() < 20) {
            return;
        }

        $statuses = [
            'accepted','accepted','accepted','accepted','accepted','accepted','accepted','accepted', // 8
            'pending','pending','pending','pending','pending','pending', // 6
            'rejected','rejected', // 2
            'expired','expired', // 2
            'cancelled','cancelled', // 2
        ];

        for ($i = 0; $i < 20; $i++) {
            $n = $i + 1;
            $code = 'DEMO-OFR-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $lot = $lots[$i];
            $seller = $sellers[$i % $sellers->count()];
            // ensure lot belongs to seller for initial offer; if moved, use current owner as seller in demo
            $lotOwner = User::find($lot->owner_id);
            $sellerUser = $lotOwner ?: $seller;
            $buyer = $buyers[$i % $buyers->count()];
            $qty = min((float) $lot->remaining_kg, 50 + ($i % 5) * 10);
            $unit = 45000 + ($i % 6) * 2500;
            $status = $statuses[$i];
            $validUntil = in_array($status, ['expired'], true) ? now()->subDays(5)->toDateString() : now()->addDays(30)->toDateString();

            $offer = Offer::withTrashed()->updateOrCreate(
                ['code' => $code],
                [
                    'direction' => 'sale',
                    'offerer_id' => $sellerUser->id,
                    'receiver_id' => $buyer->id,
                    'lot_id' => $lot->id,
                    'commodity_id' => $lot->commodity_id,
                    'variety_id' => $lot->variety_id,
                    'grade_id' => $lot->grade_id,
                    'quantity_kg' => $qty,
                    'unit_price' => $unit,
                    'currency' => 'IDR',
                    'total_amount' => $qty * $unit,
                    'status' => $status,
                    'valid_until' => $validUntil,
                    'notes' => '[DEMO] Penawaran demo #' . $n,
                    'accepted_at' => $status === 'accepted' ? now()->subDays(20 - $i) : null,
                ]
            );
            if ($offer->trashed()) $offer->restore();

            if ($status === 'accepted') {
                $this->ensureAcceptedOfferTransaction($offer, $admin->id, $n);
            } else {
                // ensure no accidental tx link for non-accepted demo offers
                if ($offer->transaction_id && ! Transaction::whereKey($offer->transaction_id)->exists()) {
                    $offer->update(['transaction_id' => null]);
                }
            }
        }

        // A few additional downstream offers from kelompok to cooperative/exporter for richer flow
        $this->seedDownstreamOffers($admin->id, $kelompoks, $coops, $exporters);
    }

    private function ensureAcceptedOfferTransaction(Offer $offer, int $adminId, int $n): void
    {
        DB::transaction(function () use ($offer, $adminId, $n) {
            $offer = Offer::whereKey($offer->id)->lockForUpdate()->firstOrFail();
            $lot = CoffeeLot::whereKey($offer->lot_id)->lockForUpdate()->firstOrFail();
            $txCode = 'DEMO-TX-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);

            $sellerId = $offer->offerer_id;
            $buyerId = $offer->receiver_id;
            $qty = (float) $offer->quantity_kg;
            $unit = (float) $offer->unit_price;

            $tx = Transaction::withTrashed()->updateOrCreate(
                ['code' => $txCode],
                [
                    'type' => $offer->direction === 'purchase' ? 'purchase' : 'sale',
                    'seller_id' => $sellerId,
                    'buyer_id' => $buyerId,
                    'offer_id' => $offer->id,
                    'contract_id' => null,
                    'transacted_at' => $offer->accepted_at ?? now()->subDays(10),
                    'currency' => $offer->currency ?? 'IDR',
                    'total_amount' => $qty * $unit,
                    'status' => $n % 5 === 0 ? 'confirmed' : 'completed',
                    'notes' => '[DEMO] Transaksi dari penawaran ' . $offer->code,
                ]
            );
            if ($tx->trashed()) $tx->restore();

            TransactionItem::updateOrCreate(
                ['transaction_id' => $tx->id, 'lot_id' => $lot->id],
                ['quantity_kg' => $qty, 'unit_price' => $unit, 'subtotal' => $qty * $unit]
            );

            $offer->update(['transaction_id' => $tx->id, 'status' => 'accepted', 'accepted_at' => $offer->accepted_at ?? now()->subDays(10)]);

            // Apply ownership/stock movement idempotently for full-lot transfer
            $this->ensureLotTransfer($lot, $sellerId, $buyerId, $qty, 'demo_transaction', $tx->id, $adminId, '[DEMO] Serah terima lot dari offer ' . $offer->code);
        });
    }

    private function ensureLotTransfer(CoffeeLot $lot, int $fromOwnerId, int $toOwnerId, float $qty, string $refType, int $refId, int $adminId, string $notes): void
    {
        $lot = CoffeeLot::whereKey($lot->id)->lockForUpdate()->firstOrFail();
        $existing = StockMovement::where('lot_id', $lot->id)
            ->where('reference_type', $refType)
            ->where('reference_id', $refId)
            ->where('movement_type', 'transfer')
            ->exists();
        if ($existing) {
            return;
        }

        $fromStock = InventoryStock::where('lot_id', $lot->id)->first();
        if (! $fromStock) {
            $fromStock = InventoryStock::create([
                'owner_id' => $fromOwnerId,
                'lot_id' => $lot->id,
                'commodity_id' => $lot->commodity_id,
                'variety_id' => $lot->variety_id,
                'grade_id' => $lot->grade_id,
                'quantity_kg' => $lot->remaining_kg,
                'reserved_kg' => 0,
                'location' => $lot->location,
            ]);
        }

        $before = (float) $fromStock->quantity_kg;
        $transferQty = min($qty, (float) $lot->remaining_kg);
        $after = max(0, $before - $transferQty);

        StockMovement::create([
            'lot_id' => $lot->id,
            'movement_type' => 'transfer',
            'quantity_kg' => $transferQty,
            'before_qty' => $before,
            'after_qty' => $after,
            'from_owner_id' => $fromOwnerId,
            'to_owner_id' => $toOwnerId,
            'reference_type' => $refType,
            'reference_id' => $refId,
            'notes' => $notes,
            'created_by' => $adminId,
            'created_at' => now(),
        ]);

        // Full-lot demo transfer: move stock record to buyer and update lot owner
        $fromStock->update(['owner_id' => $toOwnerId, 'quantity_kg' => $lot->quantity_kg, 'reserved_kg' => 0]);
        $lot->update(['owner_id' => $toOwnerId, 'remaining_kg' => $lot->quantity_kg, 'status' => 'sold']);
    }

    private function seedDownstreamOffers(int $adminId, $kelompoks, $coops, $exporters): void
    {
        $movableLots = CoffeeLot::where('code', 'like', 'DEMO-LOT-%')->whereIn('status', ['sold', 'available'])->orderBy('id')->take(6)->get();
        foreach ($movableLots as $i => $lot) {
            $n = 21 + $i;
            $seller = User::find($lot->owner_id);
            if (! $seller) continue;
            $sellerRole = $seller->role->slug ?? '';
            if (! in_array($sellerRole, ['kelompok', 'cooperative', 'exporter', 'farmer'], true)) continue;
            $buyer = ($i % 2 === 0 && $coops->count()) ? $coops[$i % $coops->count()] : ($exporters[$i % max(1, $exporters->count())] ?? null);
            if (! $buyer) continue;

            $code = 'DEMO-OFR-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $qty = min((float) $lot->quantity_kg, 40 + $i * 5);
            $unit = 55000 + $i * 1500;
            $status = $i < 2 ? 'accepted' : 'pending';
            $offer = Offer::withTrashed()->updateOrCreate(['code' => $code], [
                'direction' => 'sale',
                'offerer_id' => $seller->id,
                'receiver_id' => $buyer->id,
                'lot_id' => $lot->id,
                'commodity_id' => $lot->commodity_id,
                'variety_id' => $lot->variety_id,
                'grade_id' => $lot->grade_id,
                'quantity_kg' => $qty,
                'unit_price' => $unit,
                'currency' => 'IDR',
                'total_amount' => $qty * $unit,
                'status' => $status,
                'valid_until' => now()->addDays(20)->toDateString(),
                'notes' => '[DEMO] Penawaran hilir #' . $n,
                'accepted_at' => $status === 'accepted' ? now()->subDays(5) : null,
            ]);
            if ($offer->trashed()) $offer->restore();
            if ($status === 'accepted') {
                $this->ensureAcceptedOfferTransaction($offer, $adminId, $n);
            }
        }
    }
}
