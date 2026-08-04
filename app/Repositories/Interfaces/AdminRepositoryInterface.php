<?php

namespace App\Repositories\Interfaces;

use Illuminate\Http\Request;

interface AdminRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllAdmin(Request $request, int $perPage = 10);
}
