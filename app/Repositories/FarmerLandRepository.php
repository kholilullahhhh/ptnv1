<?php

namespace App\Repositories;

use App\Contracts\Repositories\FarmerLandRepository as FarmerLandRepositoryContract;
use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FarmerLandRepository extends BaseRepository implements FarmerLandRepositoryContract
{
    public function __construct(FarmerLand $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'created_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['farmer', 'variety', 'assignments'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('land_code', 'like', '%' . $search . '%')
                        ->orWhere('address', 'like', '%' . $search . '%')
                        ->orWhereHas('farmer', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('variety', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if ($slug === 'farmer') {
            $query->where('farmer_id', $user->id);
        } elseif ($slug === 'collector') {
            // Tugas sendiri + antrean terbuka (submitted/revision yang belum
            // dipegang collector lain) supaya collector bisa mengambil tugas.
            $assignedIds = CollectorAssignment::where('collector_id', $user->id)->pluck('land_id');

            $query->where(function ($query) use ($assignedIds) {
                $query->whereIn('id', $assignedIds)
                    ->orWhere(function ($query) {
                        $query->whereIn('status', ['submitted', 'revision'])
                            ->whereDoesntHave('assignments', function ($query) {
                                $query->whereIn('status', ['assigned', 'in_progress']);
                            });
                    });
            });
        } elseif (in_array($slug, ['kelompok', 'cooperative'], true)) {
            $query->where('status', 'verified');
        }

        return $query->paginate($perPage);
    }
}
