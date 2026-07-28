<?php

namespace App\Services\Interfaces;

use Illuminate\Http\Request;

interface AdminServiceInterface extends BaseServiceInterface
{
    public function getAllAdmin(Request $request, int $perPage = 10);
}
