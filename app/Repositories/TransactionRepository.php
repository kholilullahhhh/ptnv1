<?php

namespace App\Repositories;

use App\Contracts\Repositories\TransactionRepository as Contract;
use App\Models\Transaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TransactionRepository extends BaseRepository implements Contract
{
    public function __construct(Transaction $model) { parent::__construct($model); }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'transacted_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['seller', 'buyer', 'offer', 'items.lot'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', '%' . $search . '%')
                        ->orWhere('type', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhereHas('seller', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('buyer', function ($query) use ($search) {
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
