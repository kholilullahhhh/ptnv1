<?php

namespace Database\Seeders\Demo;

use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\Products;
use App\Models\WarehouseIntake;
use App\Services\ProcessingService;
use Illuminate\Database\Seeder;

/**
 * Rantai olah demo: lot kelompok/petani -> Prosesor (Fine Robusta / Robusta 6.1)
 * -> QC -> serah terima ke gudang Koperasi -> tautan ke katalog produk.
 *
 * Idempoten: lot yang sudah punya proses dilewati.
 */
class DemoProcessingSeeder extends Seeder
{
    public function run(): void
    {
        $processors = DemoUserSeeder::usersByRole('prosesor');
        $cooperatives = DemoUserSeeder::usersByRole('cooperative');

        if ($processors->isEmpty() || $cooperatives->isEmpty()) {
            return;
        }

        /** @var ProcessingService $service */
        $service = app(ProcessingService::class);

        $lots = CoffeeLot::where('code', 'like', 'DEMO-LOT-%')
            ->whereIn('status', ['available', 'reserved'])
            ->where('remaining_kg', '>', 0)
            ->orderBy('id')
            ->take(8)
            ->get();

        $processTypes = array_keys(CoffeeProcessing::PROCESS_TYPES);
        $previousUser = auth()->user();

        foreach ($lots as $i => $lot) {
            if (CoffeeProcessing::where('source_lot_id', $lot->id)->exists()) {
                continue;
            }

            $processor = $processors[$i % $processors->count()];
            $cooperative = $cooperatives[$i % $cooperatives->count()];

            auth()->login($processor);

            $input = round(max(10.0, (float) $lot->remaining_kg * 0.6), 2);
            $method = in_array($lot->processing_method, CoffeeProcessing::METHODS, true)
                ? $lot->processing_method
                : 'washed';

            try {
                $processing = $service->create([
                    'source_lot_id' => $lot->id,
                    'process_type' => $processTypes[$i % count($processTypes)],
                    'method' => $method,
                    'input_kg' => $input,
                    'location' => 'Gudang Prosesor ' . str_pad((string) (($i % $processors->count()) + 1), 2, '0', STR_PAD_LEFT),
                    'notes' => '[DEMO] Pengolahan kopi Robusta untuk rantai pasok.',
                ]);

                $service->qc($processing->id, [
                    'qc_score' => 84 + ($i % 3),
                    'moisture_content' => 11.5 + ($i % 4) * 0.2,
                    'defect_count' => $i % 4,
                    'cup_notes' => '[DEMO] Body tebal, cokelat, rempah.',
                    'qc_notes' => '[DEMO] Hasil olahan lolos QC.',
                ]);

                $service->handover($processing->id, [
                    'cooperative_id' => $cooperative->id,
                ]);
            } catch (\Throwable $e) {
                // Jangan hentikan seluruh seeding demo bila satu lot tidak valid.
                continue;
            }
        }

        $this->linkProductsToChain();

        if ($previousUser) {
            auth()->login($previousUser);
        } else {
            auth()->logout();
        }
    }

    /**
     * Tautkan produk katalog ke hasil olahan yang sudah masuk gudang Koperasi
     * agar katalog menampilkan asal-usul rantai pasok yang utuh.
     */
    private function linkProductsToChain(): void
    {
        $intakes = WarehouseIntake::with(['processing.outputLot.originLand'])
            ->where('status', 'received')
            ->whereNotNull('processing_id')
            ->orderBy('id')
            ->get();

        if ($intakes->isEmpty()) {
            return;
        }

        $products = Products::orderBy('sort_order')->orderBy('id')->get();

        foreach ($products as $i => $product) {
            $intake = $intakes[$i % $intakes->count()];
            $processing = $intake->processing;
            $outputLot = $processing?->outputLot;

            if (! $processing || ! $outputLot) {
                continue;
            }

            $unitWeight = $product->unitWeightKg();
            $units = (int) floor((float) $intake->quantity_kg / max(0.001, $unitWeight));

            $origin = $outputLot->originLand->district
                ?? $outputLot->originLand->village
                ?? $outputLot->location;

            $product->update([
                'lot_id' => $outputLot->id,
                'processing_id' => $processing->id,
                'origin' => $origin ?: $product->origin,
                'quantity' => max(1, $units),
            ]);

            WarehouseIntake::whereKey($intake->id)->update(['product_id' => $product->id]);
        }
    }
}
