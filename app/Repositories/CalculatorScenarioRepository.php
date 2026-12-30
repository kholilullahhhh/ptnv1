<?php

namespace App\Repositories;

use App\Contracts\Repositories\CalculatorScenarioRepository as CalculatorScenarioRepositoryContract;
use App\Models\CalculatorScenario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CalculatorScenarioRepository extends BaseRepository implements CalculatorScenarioRepositoryContract
{
    public function __construct(CalculatorScenario $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request, ?int $ownerId = null, bool $viewAll = false): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(10, min(100, $perPage));

        return $this->model
            ->with(['creator', 'result', 'commodity', 'variety', 'grade', 'lot'])
            ->withCount('snapshots')
            ->when(! $viewAll && $ownerId !== null, fn ($q) => $q->where('created_by', $ownerId))
            ->when($request['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($request['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($request['module'] ?? null, fn ($q, $module) => $q->where('module', $module))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function latestForUser(?int $ownerId, bool $viewAll = false, int $limit = 10)
    {
        return $this->model
            ->with(['creator', 'result'])
            ->when(! $viewAll && $ownerId !== null, fn ($q) => $q->where('created_by', $ownerId))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
