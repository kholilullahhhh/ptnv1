<?php

namespace App\Services;

use App\Models\CoffeeLot;
use App\Models\InventoryStock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya pintu perubahan stok (business rule: stok hanya lewat stock_movements).
 */
class StockService
{
    public function ensureStockForLot(CoffeeLot $lot, int $ownerId): InventoryStock
    {
        return InventoryStock::firstOrCreate(
            ['lot_id' => $lot->id],
            [
                'owner_id' => $ownerId,
                'commodity_id' => $lot->commodity_id,
                'variety_id' => $lot->variety_id,
                'grade_id' => $lot->grade_id,
                'quantity_kg' => $lot->remaining_kg,
                'reserved_kg' => 0,
                'location' => $lot->location,
            ]
        );
    }

    /**
     * Transfer kepemilikan lot secara sah (handover/accept offer).
     * Harus dipanggil di dalam DB::transaction.
     */
    public function transferLot(CoffeeLot $lot, int $fromOwnerId, int $toOwnerId, float $quantityKg, string $referenceType, int $referenceId, ?string $notes = null): void
    {
        $lot = CoffeeLot::whereKey($lot->id)->lockForUpdate()->firstOrFail();
        abort_unless($lot->owner_id === $fromOwnerId, 403, 'Lot bukan milik penjual.');
        abort_unless((float) $lot->remaining_kg >= $quantityKg, 422, 'Stok lot tidak mencukupi.');
        abort_unless(in_array($lot->status, ['available', 'reserved'], true), 422, 'Lot tidak tersedia untuk dipindahkan.');

        $fromStock = $this->ensureStockForLot($lot, $fromOwnerId);
        $fromStock = InventoryStock::whereKey($fromStock->id)->lockForUpdate()->firstOrFail();
        $beforeOut = (float) $fromStock->quantity_kg;
        $afterOut = $beforeOut - $quantityKg;
        abort_if($afterOut < 0, 422, 'Stok inventori tidak mencukupi.');

        StockMovement::create([
            'lot_id' => $lot->id,
            'movement_type' => 'transfer',
            'quantity_kg' => $quantityKg,
            'before_qty' => $beforeOut,
            'after_qty' => $afterOut,
            'from_owner_id' => $fromOwnerId,
            'to_owner_id' => $toOwnerId,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => auth()->id(),
            'created_at' => now(),
        ]);

        $fromStock->update(['quantity_kg' => $afterOut, 'reserved_kg' => max(0, (float) $fromStock->reserved_kg - $quantityKg)]);

        // Buat/ambil stok penerima (lot yang sama pindah kepemilikan; untuk Phase 5 sederhana)
        $toStock = InventoryStock::firstOrNew(['lot_id' => $lot->id]);
        $beforeIn = $toStock->exists ? (float) $toStock->quantity_kg : 0.0;
        if (! $toStock->exists) {
            $toStock->fill([
                'owner_id' => $toOwnerId,
                'commodity_id' => $lot->commodity_id,
                'variety_id' => $lot->variety_id,
                'grade_id' => $lot->grade_id,
                'quantity_kg' => 0,
                'reserved_kg' => 0,
                'location' => $lot->location,
            ]);
        }

        // Jika lot unique-per-owner row, kita pindahkan baris stok ke pemilik baru
        $toStock->owner_id = $toOwnerId;
        $toStock->quantity_kg = $quantityKg; // lot penuh pindah di Phase 5 sederhana
        $toStock->reserved_kg = 0;
        $toStock->save();

        StockMovement::create([
            'lot_id' => $lot->id,
            'movement_type' => 'in',
            'quantity_kg' => $quantityKg,
            'before_qty' => $beforeIn,
            'after_qty' => (float) $toStock->quantity_kg,
            'from_owner_id' => $fromOwnerId,
            'to_owner_id' => $toOwnerId,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => auth()->id(),
            'created_at' => now(),
        ]);

        $remaining = (float) $lot->remaining_kg - $quantityKg;
        $lot->update([
            'owner_id' => $toOwnerId,
            'remaining_kg' => $remaining,
            'status' => $remaining <= 0 ? 'sold' : 'available',
        ]);
    }
}
