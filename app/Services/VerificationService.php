<?php

namespace App\Services;

use App\Models\CollectorAssignment;
use App\Models\CollectorReport;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use App\Models\User;
use App\Notifications\SimpleDbNotification;
use Illuminate\Support\Facades\DB;

/**
 * W1 — Verifikasi lahan oleh collector.
 * Semua transisi status dalam DB transaction + audit log.
 */
class VerificationService
{
    public const ALLOWED_ACTIONS = ['approve', 'reject', 'request_revision'];

    public function __construct(
        protected \App\Repositories\LandVerificationRepository $repository
    ) {}

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Collector mengisi hasil survei: laporan + verifikasi + transisi status lahan.
     *
     * @return array{verification: LandVerification, report: CollectorReport}
     */
    public function verify(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $land = FarmerLand::findOrFail($data['land_id']);
            $user = auth()->user();

            $assignment = CollectorAssignment::where('land_id', $land->id)
                ->where('collector_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->first();

            abort_if(! $assignment && $user->role->slug !== 'super-admin', 403, 'Lahan ini tidak ditugaskan kepada Anda.');
            abort_unless($land->status === 'submitted', 403, 'Lahan tidak dalam status diajukan.');

            $action = $data['action'];
            $newStatus = match ($action) {
                'approve' => 'verified',
                'reject' => 'rejected',
                'request_revision' => 'revision',
            };

            // 1. Laporan survei (append-only)
            $report = CollectorReport::create([
                'assignment_id' => $assignment?->id,
                'land_id' => $land->id,
                'collector_id' => $user->id,
                'report' => $data['report'],
                'checked_area' => $data['checked_area'],
                'coffee_type_observed' => $data['coffee_type_observed'] ?? null,
                'plant_condition' => $data['plant_condition'] ?? null,
                'photos' => $data['photos'] ?? null,
                'recommendation' => $action === 'request_revision' ? 'revision' : $action,
                'created_at' => now(),
            ]);

            // 2. Histori verifikasi (append-only)
            $verification = LandVerification::create([
                'land_id' => $land->id,
                'collector_id' => $user->id,
                'assignment_id' => $assignment?->id,
                'action' => $action,
                'notes' => $data['notes'] ?? null,
                'verified_area' => $data['verified_area'] ?? null,
                'condition_report' => $data['condition_report'] ?? null,
                'findings' => $data['findings'] ?? null,
                'photos' => $data['photos'] ?? null,
                'verified_at' => now(),
            ]);

            // 3. Transisi status lahan
            $land->update(['status' => $newStatus]);

            // 4. Penugasan selesai
            if ($assignment) {
                $assignment->update(['status' => 'completed', 'completed_at' => now()]);
            }

            $land->logCustomActivity(
                'verified',
                "Lahan '{$land->name}' " . match ($action) {
                    'approve' => 'diverifikasi',
                    'reject' => 'ditolak',
                    'request_revision' => 'diminta revisi',
                } . " oleh collector"
            );

            $farmer = User::find($land->farmer_id);
            if ($farmer) {
                $farmer->notify(new SimpleDbNotification('Status lahan diperbarui', "Lahan '{$land->name}' berstatus {$newStatus}.", ['land_id' => $land->id, 'status' => $newStatus]));
            }

            return ['verification' => $verification, 'report' => $report];
        });
    }
}
