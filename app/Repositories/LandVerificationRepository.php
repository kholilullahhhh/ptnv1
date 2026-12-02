<?php

namespace App\Repositories;

use App\Contracts\Repositories\LandVerificationRepository as LandVerificationRepositoryContract;
use App\Models\LandVerification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LandVerificationRepository extends BaseRepository implements LandVerificationRepositoryContract
{
    public function __construct(LandVerification $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'verified_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['land.farmer', 'collector'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('action', 'like', '%' . $search . '%')
                        ->orWhere('notes', 'like', '%' . $search . '%')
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
        } elseif ($slug === 'farmer') {
            $query->whereHas('land', fn ($q) => $q->where('farmer_id', $user->id));
        }

        return $query->paginate($perPage);
    }
}
