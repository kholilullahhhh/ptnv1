<?php

namespace App\Services;

use App\Models\CollectorAssignment;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SimpleDbNotification;
use App\Repositories\CollectorAssignmentRepository;
use Illuminate\Support\Facades\DB;

class AssignmentService extends BaseService
{
    public function __construct(CollectorAssignmentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Admin menugaskan collector ke lahan yang sudah diajukan (W1).
     */
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $assignment = CollectorAssignment::create([
                'land_id' => $data['land_id'],
                'collector_id' => $data['collector_id'],
                'assigned_by' => auth()->id(),
                'status' => 'assigned',
                'assigned_at' => now(),
            ]);

            $assignment->logCustomActivity(
                'assigned',
                "Collector ditugaskan ke lahan '{$assignment->land->name}'"
            );

            $collector = User::find($assignment->collector_id);
            if ($collector) {
                $collector->notify(new SimpleDbNotification('Penugasan baru', "Anda ditugaskan untuk survei lahan '{$assignment->land->name}'.", ['assignment_id' => $assignment->id]));
            }

            return $assignment;
        });
    }

    /**
     * Collector memulai penugasan (assigned → in_progress).
     */
    public function start(int $id): CollectorAssignment
    {
        $assignment = CollectorAssignment::findOrFail($id);

        abort_if($assignment->collector_id !== auth()->id(), 403, 'Ini bukan penugasan Anda.');
        abort_unless($assignment->status === 'assigned', 403, 'Penugasan tidak dalam status assigned.');

        DB::transaction(function () use ($assignment) {
            $assignment->update(['status' => 'in_progress']);
            $assignment->logCustomActivity('started', 'Penugasan survei dimulai');
        });

        return $assignment->refresh();
    }

    /**
     * Batalkan penugasan (oleh admin).
     */
    public function cancel(int $id): CollectorAssignment
    {
        $assignment = CollectorAssignment::findOrFail($id);

        abort_unless(in_array($assignment->status, ['assigned', 'in_progress'], true), 403, 'Penugasan sudah selesai.');

        DB::transaction(function () use ($assignment) {
            $assignment->update(['status' => 'cancelled', 'completed_at' => now()]);
            $assignment->logCustomActivity('cancelled', 'Penugasan dibatalkan');
        });

        return $assignment->refresh();
    }

    /**
     * User dengan role collector.
     */
    public function collectors()
    {
        $role = Role::where('slug', 'collector')->first();

        if (! $role) {
            return collect();
        }

        return User::where('role_id', $role->id)->orderBy('name')->get();
    }

    /**
     * Lahan yang layak ditugaskan (submitted, belum punya penugasan aktif).
     */
    public function assignableLands()
    {
        $activeLandIds = CollectorAssignment::whereIn('status', ['assigned', 'in_progress'])->pluck('land_id');

        return \App\Models\FarmerLand::where('status', 'submitted')
            ->whereNotIn('id', $activeLandIds)
            ->with('farmer')
            ->get();
    }
}
