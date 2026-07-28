<?php

namespace App\Repositories\Eloquent;

use App\Models\Specification;
use App\Repositories\Interfaces\SpecificationRepositoryInterface;

class SpecificationRepository extends BaseRepository implements SpecificationRepositoryInterface
{
    public function __construct(Specification $specification)
    {
        $this->model = $specification;
    }

    public function getAll()
    {
        return $this->model->orderBy('name')->get();
    }
}
