<?php

namespace App\Services;

use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\CoffeeQualityInspection;
use App\Models\InventoryStock;
use App\Models\LotLineage;
use App\Models\Organization;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\WarehouseIntake;
use App\Repositories\CoffeeProcessingRepository;
use Illuminate\Support\Facades\DB;

/**
 * Alur pengolahan kopi oleh aktor Prosesor: Fine Robusta dan Robusta 6.1,
 * pencatatan QC, penyimpanan hasil olahan, hingga serah terima ke gudang Koperasi.
 */
class ProcessingService extends BaseService
{
    public function __construct(
        CoffeeProcessingRepository $repository,
        protected InspectionService $inspectionService
    ) {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function authorizeView(CoffeeProcessing $processing): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            return;
        }

        if ((int) $processing->processor_id !== (int) $user->id) {
            abort(403, 'Anda hanya dapat melihat proses milik Anda sendiri.');
        }
    }

    /**
     * Catat proses pengolahan: konsumsi lot sumber (kelompok), hasilkan lot
     * olahan milik prosesor, simpan stok hasil olahan di gudang prosesor.
     */
    public function create(array $data): CoffeeProcessing
    {
        $user = auth()->user();
        $isAdmin = in_array($user->role->slug ?? '', ['super-admin', 'admin'], true);

        $processorId = $isAdmin && ! empty($data['processor_id'])
            ? (int) $data['processor_id']
            : (int) $user->id;

        $inputKg = round((float) $data['input_kg'], 2);
        abort_if($inputKg <= 0, 422, 'Jumlah input harus lebih dari 0 kg.');

        $processType = (string) $data['process_type'];
        abort_unless(array_key_exists($processType, CoffeeProcessing::PROCESS_TYPES), 422, 'Jenis proses tidak valid.');

        $method = (string) ($data['method'] ?? 'washed');
        abort_unless(in_array($method, CoffeeProcessing::METHODS, true), 422, 'Metode proses tidak valid.');

        return DB::transaction(function () use ($data, $processorId, $inputKg, $processType, $method) {
            $source = CoffeeLot::query()->whereKey($data['source_lot_id'])->lockForUpdate()->firstOrFail();

            abort_unless(
                in_array($source->status, ['available', 'reserved'], true),
                422,
                'Lot sumber tidak tersedia untuk diproses.'
            );
            abort_if(
                (float) $source->remaining_kg + 0.0001 < $inputKg,
                422,
                'Sisa lot sumber tidak mencukupi untuk jumlah input.'
            );

            $outputKg = isset($data['output_kg']) && $data['output_kg'] !== null && $data['output_kg'] !== ''
                ? round((float) $data['output_kg'], 2)
                : round($inputKg * 0.85, 2);
            abort_if($outputKg <= 0, 422, 'Jumlah output harus lebih dari 0 kg.');

            $yield = $inputKg > 0 ? round(($outputKg / $inputKg) * 100, 2) : null;
            $location = filled($data['location'] ?? null) ? $data['location'] : 'Gudang Prosesor';

            // 1. Kurangi lot + stok sumber (process_out).
            $sourceStock = InventoryStock::firstOrCreate(
                ['lot_id' => $source->id],
                [
                    'owner_id' => $source->owner_id,
                    'commodity_id' => $source->commodity_id,
                    'variety_id' => $source->variety_id,
                    'grade_id' => $source->grade_id,
                    'quantity_kg' => $source->remaining_kg,
                    'reserved_kg' => 0,
                    'location' => $source->location,
                ]
            );
            $sourceStock = InventoryStock::query()->whereKey($sourceStock->id)->lockForUpdate()->firstOrFail();

            $beforeOut = (float) $sourceStock->quantity_kg;
            $afterOut = max(0, $beforeOut - $inputKg);
            $sourceStock->update([
                'quantity_kg' => $afterOut,
                'reserved_kg' => max(0, (float) $sourceStock->reserved_kg - $inputKg),
            ]);

            $sourceRemaining = max(0, (float) $source->remaining_kg - $inputKg);
            $source->update([
                'remaining_kg' => $sourceRemaining,
                'status' => $sourceRemaining <= 0 ? 'consumed' : $source->status,
            ]);

            // 2. Buat lot hasil olahan milik prosesor.
            $output = CoffeeLot::create([
                'code' => $this->generateOutputLotCode(),
                'harvest_id' => $source->harvest_id,
                'owner_id' => $processorId,
                'variety_id' => $source->variety_id,
                'grade_id' => $source->grade_id,
                'commodity_id' => $source->commodity_id,
                'quantity_kg' => $outputKg,
                'remaining_kg' => $outputKg,
                'processing_method' => $method,
                'status' => 'available',
                'origin_land_id' => $source->origin_land_id,
                'location' => $location,
            ]);

            LotLineage::create([
                'source_lot_id' => $source->id,
                'target_lot_id' => $output->id,
                'quantity_kg' => $inputKg,
            ]);

            // 3. Catat proses.
            $processing = CoffeeProcessing::create([
                'code' => $this->generateCode(),
                'processor_id' => $processorId,
                'source_lot_id' => $source->id,
                'output_lot_id' => $output->id,
                'process_type' => $processType,
                'method' => $method,
                'input_kg' => $inputKg,
                'output_kg' => $outputKg,
                'yield_percent' => $yield,
                'status' => 'processed',
                'location' => $location,
                'started_at' => $data['started_at'] ?? now(),
                'completed_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            // 4. Pergerakan stok keluar dari lot sumber dan masuk ke stok hasil olahan.
            StockMovement::create([
                'lot_id' => $source->id,
                'movement_type' => 'process_out',
                'quantity_kg' => $inputKg,
                'before_qty' => $beforeOut,
                'after_qty' => $afterOut,
                'from_owner_id' => $source->owner_id,
                'to_owner_id' => $processorId,
                'reference_type' => 'coffee_processing',
                'reference_id' => $processing->id,
                'notes' => 'Bahan olahan ' . $processing->code . ' (' . $processing->process_type_label . ')',
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);

            InventoryStock::create([
                'owner_id' => $processorId,
                'lot_id' => $output->id,
                'commodity_id' => $output->commodity_id,
                'variety_id' => $output->variety_id,
                'grade_id' => $output->grade_id,
                'quantity_kg' => $outputKg,
                'reserved_kg' => 0,
                'location' => $location,
            ]);

            StockMovement::create([
                'lot_id' => $output->id,
                'movement_type' => 'process_in',
                'quantity_kg' => $outputKg,
                'before_qty' => 0,
                'after_qty' => $outputKg,
                'from_owner_id' => $source->owner_id,
                'to_owner_id' => $processorId,
                'reference_type' => 'coffee_processing',
                'reference_id' => $processing->id,
                'notes' => 'Hasil olahan ' . $processing->code . ' disimpan di ' . $location,
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);

            return $processing->load(['processor', 'sourceLot', 'outputLot', 'qcGrade']);
        });
    }

    /**
     * QC hasil olahan prosesor: tentukan grade, catat inspeksi, dan status QC.
     */
    public function qc(int $id, array $data): CoffeeProcessing
    {
        $processing = $this->repository->find($id);
        $this->authorizeManage($processing);

        abort_if($processing->status === 'in_warehouse', 403, 'Proses sudah berada di gudang koperasi.');
        abort_unless($processing->output_lot_id, 422, 'Lot hasil olahan belum tersedia.');

        $score = round((float) $data['qc_score'], 2);
        abort_if($score < 0 || $score > 100, 422, 'Skor QC harus antara 0 dan 100.');

        return DB::transaction(function () use ($processing, $data, $score) {
            $output = CoffeeLot::query()->whereKey($processing->output_lot_id)->firstOrFail();
            $grade = $this->inspectionService->matchGrade((int) $output->commodity_id, $score);
            $passed = $grade !== null;

            $inspection = CoffeeQualityInspection::create([
                'lot_id' => $output->id,
                'inspector_id' => auth()->id(),
                'inspected_at' => now(),
                'total_score' => $score,
                'grade_id' => $grade?->id,
                'moisture_content' => $data['moisture_content'] ?? null,
                'defect_count' => $data['defect_count'] ?? 0,
                'cup_notes' => $data['cup_notes'] ?? $processing->process_type_label,
                'details' => $data['details'] ?? null,
                'status' => $passed ? 'passed' : 'failed',
                'notes' => $data['qc_notes'] ?? $data['notes'] ?? null,
            ]);

            if ($grade) {
                $output->update(['grade_id' => $grade->id]);
            }

            $processing->update([
                'status' => $passed ? 'qc_passed' : 'qc_failed',
                'qc_score' => $score,
                'qc_grade_id' => $grade?->id,
                'qc_notes' => $data['qc_notes'] ?? $data['notes'] ?? null,
                'qc_completed_at' => now(),
            ]);

            $processing->update([
                'qc_notes' => trim((string) ($processing->qc_notes ?? '') . ($inspection->status === 'passed'
                    ? " Lolos QC grade " . ($grade->code ?? '-') . "."
                    : ' Belum memenuhi grade.')) ?: null,
            ]);

            return $processing->refresh()->load(['processor', 'sourceLot', 'outputLot', 'qcGrade']);
        });
    }

    /**
     * Serah terima lot hasil olahan dari prosesor ke gudang Koperasi.
     */
    public function handover(int $id, array $data = []): CoffeeProcessing
    {
        $processing = $this->repository->find($id);
        $this->authorizeManage($processing, allowCooperative: true);

        abort_unless($processing->status === 'qc_passed', 422, 'Hanya hasil olahan yang lolos QC yang dapat diserahkan ke Koperasi.');
        abort_unless($processing->output_lot_id, 422, 'Lot hasil olahan belum tersedia.');

        return DB::transaction(function () use ($processing, $data) {
            $processing = CoffeeProcessing::query()->whereKey($processing->id)->lockForUpdate()->firstOrFail();
            abort_if($processing->handed_over_at !== null, 422, 'Hasil olahan sudah diserahkan ke Koperasi.');

            $output = CoffeeLot::query()->whereKey($processing->output_lot_id)->lockForUpdate()->firstOrFail();

            $cooperativeId = ! empty($data['cooperative_id']) ? (int) $data['cooperative_id'] : null;
            $cooperative = $cooperativeId ? User::find($cooperativeId) : null;
            if (! $cooperative) {
                $cooperativeRoleId = Role::where('slug', 'cooperative')->value('id');
                $cooperative = $cooperativeRoleId
                    ? User::where('role_id', $cooperativeRoleId)->orderBy('id')->first()
                    : null;
            }
            abort_unless($cooperative && ($cooperative->role->slug ?? '') === 'cooperative', 422, 'Akun Koperasi penerima belum tersedia.');

            $org = Organization::where('user_id', $cooperative->id)->first();
            $location = filled($data['location'] ?? null)
                ? $data['location']
                : trim(($org->name ?? $cooperative->name) . ' - Gudang Koperasi');

            $qty = (float) $output->remaining_kg;

            // Pindahkan kepemilikan lot dan stok ke Koperasi.
            $output->update([
                'owner_id' => $cooperative->id,
                'location' => $location,
                'status' => 'available',
            ]);

            $stock = InventoryStock::firstOrCreate(
                ['lot_id' => $output->id],
                [
                    'owner_id' => $processing->processor_id,
                    'commodity_id' => $output->commodity_id,
                    'variety_id' => $output->variety_id,
                    'grade_id' => $output->grade_id,
                    'quantity_kg' => $qty,
                    'reserved_kg' => 0,
                    'location' => $output->location,
                ]
            );
            $before = (float) $stock->quantity_kg;
            $stock->update([
                'owner_id' => $cooperative->id,
                'quantity_kg' => max($before, $qty),
                'location' => $location,
            ]);

            StockMovement::create([
                'lot_id' => $output->id,
                'movement_type' => 'transfer',
                'quantity_kg' => $qty,
                'before_qty' => $before,
                'after_qty' => max($before, $qty),
                'from_owner_id' => $processing->processor_id,
                'to_owner_id' => $cooperative->id,
                'reference_type' => 'coffee_processing',
                'reference_id' => $processing->id,
                'notes' => 'Serah terima hasil olahan ' . $processing->code . ' ke gudang Koperasi',
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);

            $intake = WarehouseIntake::updateOrCreate(
                ['processing_id' => $processing->id],
                [
                    'code' => $this->generateIntakeCode(),
                    'lot_id' => $output->id,
                    'cooperative_id' => $cooperative->id,
                    'product_id' => null,
                    'quantity_kg' => $qty,
                    'location' => $location,
                    'status' => 'received',
                    'received_at' => now(),
                    'notes' => 'Penerimaan gudang koperasi dari prosesor ' . ($processing->processor->name ?? '-'),
                ]
            );

            $processing->update([
                'status' => 'in_warehouse',
                'cooperative_id' => $cooperative->id,
                'handed_over_at' => now(),
                'location' => $location,
            ]);

            return $processing->refresh()->load(['processor', 'sourceLot', 'outputLot', 'qcGrade', 'cooperative', 'intake']);
        });
    }

    public function generateCode(): string
    {
        $prefix = 'PRC-' . now()->format('Ymd') . '-';
        $count = CoffeeProcessing::withTrashed()->where('code', 'like', $prefix . '%')->count();

        return $prefix . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }

    protected function generateOutputLotCode(): string
    {
        $prefix = 'LOT-PRC-' . now()->format('Ymd') . '-';

        do {
            $count = CoffeeLot::withTrashed()->where('code', 'like', $prefix . '%')->count();
            $code = $prefix . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
        } while (CoffeeLot::withTrashed()->where('code', $code)->exists());

        return $code;
    }

    protected function generateIntakeCode(): string
    {
        $prefix = 'INT-' . now()->format('Ymd') . '-';
        $count = WarehouseIntake::where('code', 'like', $prefix . '%')->count();

        return $prefix . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }

    protected function authorizeManage(CoffeeProcessing $processing, bool $allowCooperative = false): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($allowCooperative && $slug === 'cooperative') {
            return;
        }

        if ((int) $processing->processor_id !== (int) $user->id) {
            abort(403, 'Anda hanya dapat mengelola proses milik Anda sendiri.');
        }
    }
}
