<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Interfaces\OrderServiceInterface;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\StoreOrderAdminRequest;
use App\Http\Requests\UpdateOrderAdminRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderServiceInterface $orderService;

    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $orders = $this->orderService->getPaginatedOrdersAdmin($request, 10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $data = $this->orderService->getCreateOrderFormData();
        return view('admin.orders.create', $data);
    }

    public function store(StoreOrderAdminRequest $request)
    {
        try {
            $data = $request->validated();
            $data['is_vat'] = $request->has('is_vat') ? 1 : 0;
            $order = $this->orderService->createOrderAdmin($data);
            return redirect()->route('admin.orders.show', $order->id)->with('success', 'Tạo đơn hàng mới thành công.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $order = $this->orderService->with(['items.product', 'user', 'histories.user', 'histories.admin'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(int $id)
    {
        $data = $this->orderService->getEditOrderFormData($id);
        return view('admin.orders.edit', $data);
    }

    public function update(UpdateOrderAdminRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            $data['is_vat'] = $request->has('is_vat') ? 1 : 0;
            $this->orderService->updateOrderAdmin($id, $data);
            return redirect()->route('admin.orders.show', $id)->with('success', 'Cập nhật thông tin và giá tiền đơn hàng thành công.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id)
    {
        try {
            $this->orderService->updateOrderStatus($id, $request->status, $request->note);
            return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->orderService->delete($id);
            return redirect()->route('admin.orders.index')->with('success', 'Xóa tạm thời đơn hàng thành công.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không thể xóa đơn hàng: ' . $e->getMessage());
        }
    }

    public function restore(int $id)
    {
        try {
            $this->orderService->restoreOrder($id);
            return redirect()->back()->with('success', 'Khôi phục đơn hàng thành công.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không thể khôi phục đơn hàng: ' . $e->getMessage());
        }
    }

    public function forceDelete(int $id)
    {
        try {
            $this->orderService->forceDeleteOrder($id);
            return redirect()->back()->with('success', 'Đã xóa vĩnh viễn đơn hàng khỏi hệ thống.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không thể xóa vĩnh viễn đơn hàng: ' . $e->getMessage());
        }
    }
}
