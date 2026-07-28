<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminAccountRequest;
use App\Http\Requests\UpdateAdminAccountRequest;
use App\Services\Interfaces\AdminServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccountController extends Controller
{
    protected AdminServiceInterface $adminService;

    public function __construct(AdminServiceInterface $adminService)
    {
        $this->adminService = $adminService;
    }

    public function index(Request $request)
    {
        $admins = $this->adminService->getAllAdmin($request, 10);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(StoreAdminAccountRequest $request)
    {
        $data = $request->validated();
        $this->adminService->create($data);

        return redirect()->route('admin.admins.index')->with('success', 'Thêm tài khoản quản trị mới thành công.');
    }

    public function edit(int $id)
    {
        $admin = $this->adminService->findOrFail($id);
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(UpdateAdminAccountRequest $request, int $id)
    {
        $data = $request->validated();
        $this->adminService->update($data, $id);

        return redirect()->route('admin.admins.index')->with('success', 'Cập nhật tài khoản quản trị thành công.');
    }

    public function destroy(int $id)
    {
        /** @var \App\Models\Admin|null $currentAdmin */
        $currentAdmin = Auth::guard('admin')->user();

        if ($currentAdmin && $currentAdmin->id === $id) {
            return redirect()->route('admin.admins.index')->with('error', 'Bạn không thể tự xóa tài khoản của chính mình!');
        }

        $this->adminService->delete($id);

        return redirect()->route('admin.admins.index')->with('success', 'Xóa tài khoản thành công.');
    }
}
