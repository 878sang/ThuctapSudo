<?php

namespace App\Services;

use App\Services\Interfaces\OrderServiceInterface;
use App\Services\Interfaces\CartServiceInterface;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Services\Interfaces\UserAddressServiceInterface;
use Carbon\Carbon;
use Override;
use App\Services\Interfaces\CouponServiceInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\Order;

/**
 * @property OrderRepositoryInterface $repository
 */
class OrderService extends BaseService implements OrderServiceInterface
{
    protected CartServiceInterface $cartService;
    protected UserAddressServiceInterface $userAddressService;
    protected CouponServiceInterface $couponService;
    protected ProductRepositoryInterface $productRepository;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        OrderRepositoryInterface $repository,
        CartServiceInterface $cartService,
        UserAddressServiceInterface $userAddressService,
        CouponServiceInterface $couponService,
        ProductRepositoryInterface $productRepository,
        UserRepositoryInterface $userRepository
    ) {
        parent::__construct($repository);
        $this->cartService = $cartService;
        $this->userAddressService = $userAddressService;
        $this->couponService = $couponService;
        $this->productRepository = $productRepository;
        $this->userRepository = $userRepository;
    }
    #[Override]
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $cartItems = $this->cartService->getCart();
            if (empty($cartItems)) {
                throw new \Exception('Giỏ hàng của bạn đang trống!');
            }

            if ($data['address_method'] === 'account') {
                $user = Auth::user();
                if (!$user) {
                    throw new \Exception('Vui lòng đăng nhập để sử dụng địa chỉ từ tài khoản.');
                }

                $address = $this->userAddressService->getDefaultAddressForUser(Auth::id());
                $customerName = $address->name;
                $customerPhone = $address->phone;
                $customerAddress = implode(', ', array_filter([
                    $address->address_detail,
                    $address->ward,
                    $address->district,
                    $address->city_province
                ]));
            } else {
                $customerName = $data['customer_name'];
                $customerPhone = $data['customer_phone'];
                $customerAddress = implode(', ', array_filter([
                    $data['street'] ?? null,
                    $data['ward'] ?? null,
                    $data['district'] ?? null,
                    $data['province'] ?? null
                ]));
            }

            $totalPrice = $this->cartService->getTotalPrice();
            $appliedCoupon = $this->couponService->getAppliedCoupon($totalPrice);
            $discountAmount = 0;
            $couponCode = null;
            if ($appliedCoupon && isset($appliedCoupon['discount_amount'])) {
                $couponCode = $appliedCoupon['code'];
                $discountAmount = $appliedCoupon['discount_amount'];
            }
            $finalTotalPrice = max(0, $totalPrice - $discountAmount);
            $dataOrder = [
                'user_id'          => Auth::id(),
                'customer_name'    => $customerName,
                'customer_phone'   => $customerPhone,
                'customer_address' => $customerAddress,
                'total_price'      => $finalTotalPrice,
                'coupon_code'      => $couponCode,
                'discount_amount'  => $discountAmount,
                'shipping_fee'     => 0,
                'payment_method'   => $data['payment_method'] ?? 'cod',
                'status'           => 'pending',
                'is_vat'           => $data['is_vat'] ?? 0,
                'company_name'     => $data['company_name'] ?? null,
                'company_email'    => $data['company_email'] ?? null,
                'tax_code'         => $data['tax_code'] ?? null,
                'company_address'  => $data['company_address'] ?? null,
            ];

            $order = $this->repository->createOrderWithItems($dataOrder, $cartItems);
            if ($appliedCoupon && isset($appliedCoupon['coupon_id'])) {
                $coupon = $this->couponService->find($appliedCoupon['coupon_id']);
                if ($coupon) {
                    $this->couponService->recordUsage($coupon, Auth::id(), $order->id);
                }
                $this->couponService->removeCoupon();
            }
            $this->cartService->clear();

            $this->repository->addHistory($order->id, [
                'user_id'     => Auth::id(),
                'admin_id'    => null,
                'from_status' => null,
                'to_status'   => 'pending',
                'note'        => 'Đơn hàng được tạo thành công.',
            ]);

            return $order;
        });
    }

    public function cancelOrder(int $userId, int $orderId): bool
    {
        $order = $this->repository->findUserOrder($userId, $orderId);

        if (!$order) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Không tìm thấy đơn hàng của bạn.');
        }

        if ($order->status !== 'pending') {
            throw new \Exception('Chỉ có thể hủy đơn hàng đang chờ xử lý.');
        }


        return $this->updateOrderStatus($orderId, 'cancelled', 'Khách hàng tự hủy đơn hàng.');
    }

    /**
     * Lấy danh sách đơn hàng của user.
     */
    public function getOrdersByUser(int $userId, ?string $status = null)
    {
        return $this->repository->getOrdersByUserId($userId, $status);
    }

    /**
     * Lấy danh sách đơn hàng đã phân trang và lọc từ Backend.
     */
    public function getPaginatedOrdersByUser(int $userId, array $filters = [], int $perPage = 10)
    {
        return $this->repository->getPaginatedOrdersByUserId($userId, $filters, $perPage);
    }

    /**
     * Tính toán các số liệu thống kê tổng quan cho trang dashboard.
     */
    public function getOverviewStats(int $userId): array
    {
        $now       = Carbon::now();
        $allOrders = $this->repository->getOrdersByUserId($userId);

        $delivered = $allOrders->where('status', 'delivered');

        return [
            'totalRevenue'   => $delivered->sum('total_price'),
            'monthRevenue'   => $delivered
                ->filter(fn($o) => Carbon::parse($o->created_at)->isSameMonth($now))
                ->sum('total_price'),
            'totalDelivered' => $delivered->count(),
            'monthDelivered' => $delivered
                ->filter(fn($o) => Carbon::parse($o->created_at)->isSameMonth($now))
                ->count(),
            'totalOrders'    => $allOrders->count(),
            'monthOrders'    => $allOrders
                ->filter(fn($o) => Carbon::parse($o->created_at)->isSameMonth($now))
                ->count(),
        ];
    }

    public function getPaginatedOrdersAdmin(Request $request, int $perPage = 10)
    {
        return $this->repository->getPaginatedOrdersAdmin($request, $perPage);
    }

    public function updateOrderStatus(int $orderId, string $status, ?string $note = null): bool
    {
        return DB::transaction(function () use ($orderId, $status, $note) {
            $order = $this->repository->findOrFail($orderId);
            $oldStatus = $order->status;

            if ($oldStatus !== $status && !$order->canTransitionTo($status)) {
                throw new \InvalidArgumentException('Không thể chuyển về trạng thái trước đó hoặc đơn hàng đã kết thúc.');
            }

            if ($status === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $this->productRepository->incrementStock($item->product_id, $item->quantity);
                    }
                }
            }

            if ($oldStatus === 'cancelled' && $status !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = $this->productRepository->find($item->product_id);
                        if ($product && $product->stock < $item->quantity) {
                            throw new \InvalidArgumentException("Không thể khôi phục đơn hàng vì sản phẩm \"{$product->name}\" không đủ tồn kho trong kho (Còn tồn: {$product->stock}, Đơn yêu cầu: {$item->quantity}).");
                        }
                        $this->productRepository->decrementStock($item->product_id, $item->quantity);
                    }
                }
            }

            $this->repository->addHistory($orderId, [
                'user_id'     => Auth::guard('admin')->check() ? null : Auth::id(),
                'admin_id'    => Auth::guard('admin')->check() ? Auth::guard('admin')->id() : null,
                'from_status' => $oldStatus,
                'to_status'   => $status,
                'note'        => $note ?? ($status === 'cancelled' ? 'Hệ thống đã hủy đơn hàng.' : 'Cập nhật trạng thái đơn hàng.'),
            ]);

            return $this->repository->updateStatus($orderId, $status);
        });
    }

    public function createOrderAdmin(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $items = $data['items'] ?? [];
            unset($data['items']);

            if (empty($items)) {
                throw new \InvalidArgumentException('Đơn hàng phải chọn ít nhất một sản phẩm.');
            }

            // Gom nhóm các sản phẩm bị chọn trùng ở nhiều dòng
            $totalPrice = 0;
            $itemsData = [];

            foreach ($items as $item) {
                if (empty($item['product_id'])) continue;
                $pid = (int) $item['product_id'];
                $quantity = (int) ($item['quantity'] ?? 1);
                if ($quantity <= 0) continue;

                $product = $this->productRepository->findOrFail($pid);

                // Kiểm tra trạng thái hoạt động của sản phẩm
                if (isset($product->status) && $product->status !== 'active') {
                    throw new \InvalidArgumentException("Sản phẩm \"{$product->name}\" hiện đang tạm ngưng hoặc chưa xuất bản.");
                }

                // Kiểm tra số lượng tồn kho
                if ($product->stock < $quantity) {
                    throw new \InvalidArgumentException("Sản phẩm \"{$product->name}\" không đủ tồn kho (Còn tồn: {$product->stock}, Đã chọn: {$quantity}).");
                }

                $price = isset($item['price']) && is_numeric($item['price'])
                    ? (float) $item['price']
                    : (float) ($product->final_price ?? $product->sale_price ?? $product->price ?? 0);

                $totalPrice += $price * $quantity;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'price'      => $price,
                ];

                // Trừ tồn kho sản phẩm
                $this->productRepository->decrementStock($product->id, $quantity);
            }

            if (empty($itemsData)) {
                throw new \InvalidArgumentException('Vui lòng chọn sản phẩm hợp lệ cho đơn hàng.');
            }

            $shippingFee = (float) ($data['shipping_fee'] ?? 0);
            $discountAmount = (float) ($data['discount_amount'] ?? 0);

            $data['shipping_fee'] = $shippingFee;
            $data['discount_amount'] = $discountAmount;
            $data['coupon_code'] = !empty($data['coupon_code']) ? strtoupper(trim($data['coupon_code'])) : null;
            $data['total_price'] = max(0, $totalPrice + $shippingFee - $discountAmount);
            $data['status'] = $data['status'] ?? 'pending';

            if (empty($data['is_vat'])) {
                $data['is_vat'] = 0;
                $data['company_name'] = null;
                $data['tax_code'] = null;
                $data['company_email'] = null;
                $data['company_address'] = null;
            } else {
                $data['is_vat'] = 1;
            }

            $order = $this->repository->createOrderAdmin($data, $itemsData);

            // Ghi lịch sử tạo đơn
            $this->repository->addHistory($order->id, [
                'user_id'     => null,
                'admin_id'    => Auth::guard('admin')->id(),
                'from_status' => null,
                'to_status'   => $order->status,
                'note'        => 'Admin tạo đơn hàng mới thủ công.',
            ]);

            return $order;
        });
    }

    public function delete(int $id, array $options = [])
    {
        return DB::transaction(function () use ($id, $options) {
            $order = $this->repository->findOrFail($id);

            // Chỉ cho phép xóa đơn hàng bị hủy hoặc đơn chờ xử lý (đơn rác)
            if (!in_array($order->status, ['cancelled', 'pending'])) {
                $statusMap = [
                    'processing' => 'Đóng gói',
                    'shipping'   => 'Đang vận chuyển',
                    'shipped'    => 'Đang vận chuyển',
                    'delivered'  => 'Đã giao hàng',
                    'completed'  => 'Đã hoàn tất',
                ];
                $label = $statusMap[$order->status] ?? $order->status;
                throw new \InvalidArgumentException("Không thể xóa đơn hàng ở trạng thái \"{$label}\". Vui lòng Hủy đơn hàng trước khi xóa.");
            }

            // Nếu đơn hàng chưa bị hủy (trạng thái pending), hoàn trả số lượng tồn kho trước khi xóa
            if ($order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $this->productRepository->incrementStock($item->product_id, $item->quantity);
                    }
                }
            }

            return parent::delete($id, $options);
        });
    }

    public function getCreateOrderFormData(): array
    {
        $products = $this->productRepository->getInStockProducts();
        $usersList = $this->userRepository->getUsersWithDefaultAddress('customer');

        $users = $usersList->map(function ($u) {
            $defaultAddr = $u->addresses->first();
            $addrText = '';
            if ($defaultAddr) {
                $addrText = implode(', ', array_filter([
                    $defaultAddr->address_detail,
                    $defaultAddr->ward,
                    $defaultAddr->district,
                    $defaultAddr->city_province
                ]));
            }
            return [
                'id'      => $u->id,
                'name'    => $defaultAddr->name ?? $u->name,
                'phone'   => $defaultAddr->phone ?? $u->phone ?? '',
                'email'   => $u->email,
                'address' => $addrText,
            ];
        });

        $coupons = $this->couponService->getActiveCoupons();

        return compact('products', 'users', 'coupons');
    }

    public function getEditOrderFormData(int $id): array
    {
        $order = $this->repository->with(['items.product', 'user'])->findOrFail($id);
        $products = $this->productRepository->getAll();
        $usersList = $this->userRepository->getUsersWithDefaultAddress('customer');

        $users = $usersList->map(function ($u) {
            $defaultAddr = $u->addresses->first();
            $addrText = '';
            if ($defaultAddr) {
                $addrText = implode(', ', array_filter([
                    $defaultAddr->address_detail,
                    $defaultAddr->ward,
                    $defaultAddr->district,
                    $defaultAddr->city_province
                ]));
            }
            return [
                'id'      => $u->id,
                'name'    => $defaultAddr->name ?? $u->name,
                'phone'   => $defaultAddr->phone ?? $u->phone ?? '',
                'email'   => $u->email,
                'address' => $addrText,
            ];
        });

        $initialItems = [];
        if (old('items')) {
            foreach (old('items') as $idx => $oldItem) {
                $initialItems[] = [
                    'uid' => 'item_' . $idx . '_' . rand(100, 999),
                    'product_id' => (string) ($oldItem['product_id'] ?? ''),
                    'price' => (float) ($oldItem['price'] ?? 0),
                    'quantity' => (int) ($oldItem['quantity'] ?? 1),
                ];
            }
        } else {
            foreach ($order->items as $idx => $item) {
                $initialItems[] = [
                    'uid' => 'item_' . $idx . '_' . $item->id,
                    'product_id' => (string) $item->product_id,
                    'price' => (float) $item->price,
                    'quantity' => (int) $item->quantity,
                ];
            }
        }

        $coupons = $this->couponService->getActiveCoupons();

        return compact('order', 'products', 'users', 'initialItems', 'coupons');
    }

    public function updateOrderAdmin(int $orderId, array $data): Order
    {
        return DB::transaction(function () use ($orderId, $data) {
            $order = $this->repository->with(['items'])->findOrFail($orderId);

            if (in_array($order->status, ['shipping', 'shipped', 'delivered', 'completed', 'cancelled'])) {
                $statusMap = [
                    'shipping'  => 'Đang vận chuyển',
                    'shipped'   => 'Đang vận chuyển',
                    'delivered' => 'Đã giao hàng',
                    'completed' => 'Đã hoàn tất',
                    'cancelled' => 'Đã hủy',
                ];
                $label = $statusMap[$order->status] ?? $order->status;
                throw new \InvalidArgumentException("Đơn hàng đang ở trạng thái \"{$label}\", không được phép chỉnh sửa.");
            }

            $itemsData = $data['items'] ?? [];
            unset($data['items']);

            if (empty($itemsData)) {
                throw new \InvalidArgumentException('Đơn hàng phải chọn ít nhất 1 sản phẩm.');
            }

            // Hoàn lại tồn kho sản phẩm cũ
            foreach ($order->items as $oldItem) {
                if ($oldItem->product_id) {
                    $this->productRepository->incrementStock($oldItem->product_id, $oldItem->quantity);
                }
            }

            // Tính toán sản phẩm mới và trừ tồn kho
            $totalSubtotal = 0;
            $newItems = [];
            foreach ($itemsData as $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) ($item['quantity'] ?? 1);
                $price = (float) ($item['price'] ?? 0);

                if ($qty <= 0) continue;

                $product = $this->productRepository->findOrFail($pid);

                if ($product->stock < $qty) {
                    throw new \InvalidArgumentException("Sản phẩm \"{$product->name}\" không đủ tồn kho (Còn tồn: {$product->stock}, Đã chọn: {$qty}).");
                }
                $this->productRepository->decrementStock($product->id, $qty);

                $newItems[] = [
                    'product_id' => $pid,
                    'quantity'   => $qty,
                    'price'      => $price,
                ];

                $totalSubtotal += $price * $qty;
            }

            $shippingFee = (float) ($data['shipping_fee'] ?? 0);
            $discountAmount = (float) ($data['discount_amount'] ?? 0);

            $data['shipping_fee'] = $shippingFee;
            $data['discount_amount'] = $discountAmount;
            $data['total_price'] = max(0, $totalSubtotal + $shippingFee - $discountAmount);

            if (empty($data['is_vat'])) {
                $data['is_vat'] = 0;
                $data['company_name'] = null;
                $data['tax_code'] = null;
                $data['company_email'] = null;
                $data['company_address'] = null;
            } else {
                $data['is_vat'] = 1;
            }

            $updatedOrder = $this->repository->updateOrderAdmin($orderId, $data, $newItems);

            $this->repository->addHistory($updatedOrder->id, [
                'user_id'     => null,
                'admin_id'    => Auth::guard('admin')->id(),
                'from_status' => $updatedOrder->status,
                'to_status'   => $updatedOrder->status,
                'note'        => 'Admin cập nhật thông tin đơn hàng.',
            ]);

            return $updatedOrder;
        });
    }

    public function restoreOrder(int $id): bool
    {
        return $this->repository->restore($id);
    }

    public function forceDeleteOrder(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $order = $this->repository->with(['items'])->onlyTrashed($id);
            // Revert stock if order was not cancelled
            if ($order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $this->productRepository->incrementStock($item->product_id, $item->quantity);
                    }
                }
            }
            return (bool) $this->repository->forceDelete($id);
        });
    }
}
