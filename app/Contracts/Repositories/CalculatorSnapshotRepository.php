<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface CalculatorSnapshotRepository extends Repository
{
    public function forScenario(int $scenarioId): Collection;

    public function nextVersion(int $scenarioId): int;
}
