<?php

namespace App\Repositories;

use App\Contracts\Repositories\ContractRepository as Contract;
use App\Models\Contract as Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContractRepository extends BaseRepository implements Contract
{
    public function __construct(Model $model) { parent::__construct($model); }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'created_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['buyer', 'seller', 'commodity', 'grade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhereHas('buyer', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('seller', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('commodity', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $query->where(fn ($qq) => $qq->where('seller_id', $user->id)->orWhere('buyer_id', $user->id));
        }

        return $query->paginate($perPage);
    }
}
