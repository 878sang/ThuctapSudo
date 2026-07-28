<?php

namespace App\Services;

use App\Repositories\Interfaces\AdminRepositoryInterface;
use App\Services\Interfaces\AdminServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Override;

/**
 * @property AdminRepositoryInterface $repository
 */
class AdminService extends BaseService implements AdminServiceInterface
{
    public function __construct(AdminRepositoryInterface $adminRepository)
    {
        parent::__construct($adminRepository);
    }

    public function getAllAdmin(Request $request, int $perPage = 10)
    {
        return $this->repository->getAllAdmin($request, $perPage);
    }

    #[Override]
    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return parent::create($data);
    }

    #[Override]
    public function update(array $data, int $id)
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return parent::update($data, $id);
    }
}
