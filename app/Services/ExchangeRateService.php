<?php

namespace App\Services;

use App\Repositories\ExchangeRateRepository;

class ExchangeRateService extends BaseService
{
    public function __construct(ExchangeRateRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Kurs terbaru untuk suatu mata uang (untuk kalkulasi harga).
     */
    public function latestFor(string $currency, ?string $date = null): ?\App\Models\ExchangeRate
    {
        $query = \App\Models\ExchangeRate::where('currency', $currency);

        if ($date) {
            $query->where('rate_date', '<=', $date);
        }

        return $query->orderByDesc('rate_date')->first();
    }
}
