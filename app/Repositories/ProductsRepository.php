<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductsRepository as ProductsRepositoryContract;
use App\Models\Products;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductsRepository extends BaseRepository implements ProductsRepositoryContract
{
    public function __construct(Products $model)
    {
        $this->model = $model;
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'id';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('sku', 'like', '%' . $search . '%')
                        ->orWhere('category', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }

    public function published(array $filters): LengthAwarePaginator
    {
        $perPage = max(1, min(24, (int) ($filters['per_page'] ?? 12)));
        $search = trim((string) ($filters['search'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));
        $sort = (string) ($filters['sort'] ?? 'featured');

        $query = $this->model->newQuery()->active()->with($this->chainRelations());

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('origin', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            'name' => $query->orderBy('name'),
            'latest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function featured(int $limit = 4): Collection
    {
        return $this->model->newQuery()
            ->active()
            ->with($this->chainRelations())
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function activeCategories(): array
    {
        return $this->model->newQuery()
            ->active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();
    }

    public function findActiveBySlug(string $slug)
    {
        return $this->model->newQuery()
            ->active()
            ->with(array_merge($this->chainRelations(), [
                'processing.sourceLot.originLand',
                'cooperativeIntake.lot.originLand',
            ]))
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * Relasi rantai pasok: lahan -> petani -> kelompok -> prosesor -> koperasi.
     */
    private function chainRelations(): array
    {
        return [
            'lot.owner.farmerProfile.group',
            'lot.originLand.farmer.farmerProfile.group',
            'processing.sourceLot.owner.farmerProfile.group',
            'processing.sourceLot.originLand.farmer.farmerProfile.group',
            'processing.processor',
            'processing.cooperative',
            'processing.qcGrade',
            'cooperativeIntake.cooperative',
        ];
    }
}
