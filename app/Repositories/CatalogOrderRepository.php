<?php

namespace App\Repositories;

use App\Contracts\Repositories\CatalogOrderRepository as CatalogOrderRepositoryContract;
use App\Models\CatalogOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CatalogOrderRepository extends BaseRepository implements CatalogOrderRepositoryContract
{
    public function __construct(CatalogOrder $model)
    {
        $this->model = $model;
    }

    public function paginated(array $filters): LengthAwarePaginator
    {
        $perPage = max(10, (int) ($filters['per_page'] ?? 15));
        $search = trim((string) ($filters['search'] ?? ''));
        $status = trim((string) ($filters['status'] ?? ''));
        $paymentStatus = trim((string) ($filters['payment_status'] ?? ''));

        return $this->model->newQuery()
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('code', 'like', '%' . $search . '%')
                        ->orWhere('customer_name', 'like', '%' . $search . '%')
                        ->orWhere('customer_email', 'like', '%' . $search . '%')
                        ->orWhere('customer_phone', 'like', '%' . $search . '%');
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($paymentStatus !== '', fn ($query) => $query->where('payment_status', $paymentStatus))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findByCode(string $code): ?CatalogOrder
    {
        return $this->model->newQuery()
            ->with('items')
            ->where('code', $code)
            ->first();
    }

    public function stats(): array
    {
        return [
            'total' => $this->model->newQuery()->count(),
            'pending' => $this->model->newQuery()->where('payment_status', 'pending')->count(),
            'paid' => $this->model->newQuery()->where('payment_status', 'paid')->count(),
            'revenue' => (int) $this->model->newQuery()->where('payment_status', 'paid')->sum('total'),
        ];
    }
}
