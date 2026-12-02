<?php

namespace App\Services;

use App\Repositories\GlobalPriceRepository;

/**
 * Harga acuan global — DATA INDIKATIF, bukan harga transaksi.
 */
class GlobalPriceService extends BaseService
{
    public function __construct(GlobalPriceRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function create(array $data)
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();
        $data['fetched_at'] = $data['fetched_at'] ?? now();

        return parent::create($data);
    }
}
