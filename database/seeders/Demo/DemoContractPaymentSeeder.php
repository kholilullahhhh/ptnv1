<?php

namespace Database\Seeders\Demo;

use App\Models\Contract;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class DemoContractPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        $coops = DemoUserSeeder::usersByRole('cooperative');
        $exporters = DemoUserSeeder::usersByRole('exporter');
        $kelompoks = DemoUserSeeder::usersByRole('kelompok');
        $txs = Transaction::where('code', 'like', 'DEMO-TX-%')->orderBy('id')->get();
        if (! $admin || $txs->isEmpty() || $exporters->isEmpty()) {
            return;
        }

        $contractDefs = [
            ['status' => 'draft', 'buyer' => 'exporter', 'seller' => 'cooperative'],
            ['status' => 'active', 'buyer' => 'exporter', 'seller' => 'cooperative'],
            ['status' => 'partially_fulfilled', 'buyer' => 'exporter', 'seller' => 'cooperative'],
            ['status' => 'fulfilled', 'buyer' => 'exporter', 'seller' => 'kelompok'],
            ['status' => 'cancelled', 'buyer' => 'exporter', 'seller' => 'kelompok'],
            ['status' => 'expired', 'buyer' => 'exporter', 'seller' => 'cooperative'],
        ];

        $createdContracts = [];
        foreach ($contractDefs as $i => $def) {
            $n = $i + 1;
            $code = 'DEMO-CTR-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $buyer = $exporters[$i % $exporters->count()];
            $sellerPool = $def['seller'] === 'cooperative' ? $coops : $kelompoks;
            $seller = $sellerPool[$i % max(1, $sellerPool->count())];
            $tx = $txs[$i % $txs->count()];
            $qty = 500 + ($i * 100);
            $unit = 65000 + ($i * 2000);

            $contract = Contract::withTrashed()->updateOrCreate(
                ['code' => $code],
                [
                    'rfq_id' => null,
                    'rfq_offer_id' => null,
                    'buyer_id' => $buyer->id,
                    'seller_id' => $seller->id,
                    'commodity_id' => $tx->items->first()->lot->commodity_id ?? $tx->offer->commodity_id ?? 1,
                    'grade_id' => $tx->items->first()->lot->grade_id ?? null,
                    'quantity_kg' => $qty,
                    'unit_price' => $unit,
                    'currency' => 'USD',
                    'total_value' => $qty * $unit,
                    'start_date' => now()->subDays(60)->toDateString(),
                    'end_date' => $def['status'] === 'expired' ? now()->subDays(1)->toDateString() : now()->addDays(90)->toDateString(),
                    'fulfilled_quantity_kg' => match ($def['status']) {
                        'fulfilled' => $qty,
                        'partially_fulfilled' => $qty * 0.4,
                        default => 0,
                    },
                    'payment_terms' => ['demo' => true, 'term' => '30% DP, 70% sebelum pengiriman'],
                    'status' => $def['status'],
                ]
            );
            if ($contract->trashed()) $contract->restore();
            $createdContracts[] = $contract;

            // link first related tx to contract if same parties not required by schema, but keep plausible
            $tx->update(['contract_id' => $contract->id]);
        }

        // Payments: create >=8 payments with valid statuses
        $payDefs = [
            ['status' => 'confirmed', 'method' => 'transfer'],
            ['status' => 'confirmed', 'method' => 'transfer'],
            ['status' => 'confirmed', 'method' => 'cash'],
            ['status' => 'pending', 'method' => 'transfer'],
            ['status' => 'pending', 'method' => 'transfer'],
            ['status' => 'rejected', 'method' => 'other'],
            ['status' => 'confirmed', 'method' => 'transfer'],
            ['status' => 'pending', 'method' => 'cash'],
        ];

        foreach ($payDefs as $i => $pd) {
            $n = $i + 1;
            $code = 'DEMO-PAY-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $contract = $createdContracts[$i % count($createdContracts)];
            $tx = $txs[$i % $txs->count()];
            $amount = 10000000 + ($i * 2500000);

            Payment::updateOrCreate(
                ['code' => $code],
                [
                    'contract_id' => $contract->id,
                    'transaction_id' => $tx->id,
                    'payer_id' => $contract->buyer_id,
                    'payee_id' => $contract->seller_id,
                    'amount' => $amount,
                    'currency' => 'IDR',
                    'method' => $pd['method'],
                    'paid_at' => now()->subDays(15 - $i),
                    'status' => $pd['status'],
                    'reference' => 'DEMO-REF-' . $n,
                    'notes' => '[DEMO] Pembayaran demo status ' . $pd['status'],
                    'confirmed_at' => $pd['status'] === 'confirmed' ? now()->subDays(14 - $i) : null,
                ]
            );
        }
    }
}
