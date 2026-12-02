<?php

namespace App\Services;

use App\Repositories\OrganizationRepository;

class OrganizationService extends BaseService
{
    public function __construct(OrganizationRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }
}
