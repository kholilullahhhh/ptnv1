<?php

namespace App\Repositories;

use App\Contracts\Repositories\PaymentRepository as Contract;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentRepository extends BaseRepository implements Contract
{
    public function __construct(Payment $model) { parent::__construct($model); }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'paid_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['payer', 'payee', 'contract', 'transaction'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', '%' . $search . '%')
                        ->orWhere('method', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhereHas('payer', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('payee', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $query->where(fn ($qq) => $qq->where('payer_id', $user->id)->orWhere('payee_id', $user->id));
        }

        return $query->paginate($perPage);
    }
}
