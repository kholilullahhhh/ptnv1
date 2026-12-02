<?php

namespace App\Repositories;

use App\Contracts\Repositories\CollectorAssignmentRepository as CollectorAssignmentRepositoryContract;
use App\Models\CollectorAssignment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CollectorAssignmentRepository extends BaseRepository implements CollectorAssignmentRepositoryContract
{
    public function __construct(CollectorAssignment $model)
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
            ->with(['land.farmer', 'collector', 'assigner'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('status', 'like', '%' . $search . '%')
                        ->orWhereHas('land', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%')
                                ->orWhere('land_code', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('collector', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if ($slug === 'collector') {
            $query->where('collector_id', $user->id);
        }

        return $query->paginate($perPage);
    }
}
