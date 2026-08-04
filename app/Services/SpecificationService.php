<?php

namespace App\Services;

use App\Repositories\Interfaces\SpecificationRepositoryInterface;
use App\Services\Interfaces\SpecificationServiceInterface;

/**
 * @property SpecificationRepositoryInterface $repository
 */
class SpecificationService extends BaseService implements SpecificationServiceInterface
{
    public function __construct(SpecificationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }
}
