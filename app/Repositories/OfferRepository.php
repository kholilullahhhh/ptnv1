<?php

namespace App\Repositories;

use App\Contracts\Repositories\OfferRepository as Contract;
use App\Models\Offer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OfferRepository extends BaseRepository implements Contract
{
    public function __construct(Offer $model) { parent::__construct($model); }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'created_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['offerer', 'receiver', 'lot', 'commodity'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhereHas('offerer', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('receiver', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('lot', function ($query) use ($search) {
                            $query->where('code', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $query->where(fn ($qq) => $qq->where('offerer_id', $user->id)->orWhere('receiver_id', $user->id));
        }

        return $query->paginate($perPage);
    }
}
