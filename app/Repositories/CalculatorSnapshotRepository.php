<?php

namespace App\Repositories;

use App\Contracts\Repositories\CalculatorSnapshotRepository as CalculatorSnapshotRepositoryContract;
use App\Models\CalculatorResultSnapshot;
use Illuminate\Database\Eloquent\Collection;

class CalculatorSnapshotRepository extends BaseRepository implements CalculatorSnapshotRepositoryContract
{
    public function __construct(CalculatorResultSnapshot $model)
    {
        parent::__construct($model);
    }

    public function forScenario(int $scenarioId): Collection
    {
        return $this->model
            ->with(['saver'])
            ->where('scenario_id', $scenarioId)
            ->orderByDesc('version')
            ->get();
    }

    public function nextVersion(int $scenarioId): int
    {
        return ((int) $this->model->where('scenario_id', $scenarioId)->max('version')) + 1;
    }
}
