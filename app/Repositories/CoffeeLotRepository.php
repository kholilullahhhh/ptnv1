<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeLotRepository as CoffeeLotRepositoryContract;
use App\Models\CoffeeLot;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeLotRepository extends BaseRepository implements CoffeeLotRepositoryContract
{
    public function __construct(CoffeeLot $model)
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
            ->with(['owner', 'commodity', 'variety', 'grade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', '%' . $search . '%')
                        ->orWhereHas('owner', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('commodity', function ($query) use ($search) {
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

        // Admin dan Koperasi (tugas gudang) melihat seluruh lot; role lain hanya miliknya.
        if (! in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            $query->where('owner_id', $user->id);
        }

        return $query->paginate($perPage);
    }
}
