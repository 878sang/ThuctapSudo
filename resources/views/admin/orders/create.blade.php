@extends('admin.Layout.main')
@section('title', 'Tạo Đơn Hàng Mới')
@section('content')

<div class="max-w-5xl mx-auto" x-data='{
    isVat: {{ old("is_vat") ? "true" : "false" }},
    shippingFee: {{ (float) old("shipping_fee", 0) }},
    discountAmount: {{ (float) old("discount_amount", 0) }},
    selectedCouponCode: "{{ old("coupon_code", "") }}",
    products: {{ json_encode($products) }},
    users: {{ json_encode($users) }},
    coupons: {{ json_encode($coupons) }},
    selectedUserId: "{{ old("user_id", "") }}",
    customerName: "{{ old("customer_name", "") }}",
    customerPhone: "{{ old("customer_phone", "") }}",
    customerAddress: "{{ old("customer_address", "") }}",
    items: {{ json_encode(old("items", [["product_id" => "", "quantity" => 1]])) }},
    stockErrorMessage: "",
    onUserSelect() {
        if (!this.selectedUserId) return;
        const u = this.users.find(user => user.id == this.selectedUserId);
        if (u) {
            this.customerName = u.name || "";
            this.customerPhone = u.phone || "";
            this.customerAddress = u.address || "";
        }
    },
    getProduct(productId) {
        if (!productId) return null;
        return this.products.find(item => item.id == productId) || null;
    },
    getPrice(productId) {
        const p = this.getProduct(productId);
        return p ? parseFloat(p.final_price || p.sale_price || p.price || 0) : 0;
    },
    getStock(productId) {
        const p = this.getProduct(productId);
        return p ? parseInt(p.stock || 0) : 0;
    },
    isProductSelected(productId, currentIndex) {
        if (!productId) return false;
        return this.items.some((i, idx) => idx !== currentIndex && i.product_id == productId);
    },
    validateQuantity(item) {
        if (!item.product_id) return;
        const maxStock = this.getStock(item.product_id);
        let val = parseInt(item.quantity);
        if (isNaN(val) || val < 1) {
            item.quantity = 1;
        } else if (maxStock > 0 && val > maxStock) {
            item.quantity = maxStock;
            const p = this.products.find(prod => prod.id == item.product_id);
            const pName = p ? p.name : "Sản phẩm";
            this.stockErrorMessage = `Số lượng chọn cho "${pName}" vượt quá tồn kho! Đã tự động điều chỉnh về tối đa (${maxStock}).`;
            setTimeout(() => { this.stockErrorMessage = ""; }, 4500);
        }
    },
    subtotal() {
        return this.items.reduce((sum, i) => sum + (this.getPrice(i.product_id) * (i.quantity || 1)), 0);
    },
    onCouponChange() {
        if (!this.selectedCouponCode) return;
        const c = this.coupons.find(coupon => coupon.code === this.selectedCouponCode);
        if (!c) return;

        const sub = this.subtotal();
        if (c.min_order_amount && sub < parseFloat(c.min_order_amount)) {
            alert(`Đơn hàng chưa đạt giá trị tối thiểu ${this.formatVND(c.min_order_amount)} để sử dụng mã "${c.code}"`);
            this.selectedCouponCode = "";
            return;
        }

        let disc = 0;
        if (c.type === "percent") {
            disc = (sub * parseFloat(c.value)) / 100;
            if (c.max_discount_amount && disc > parseFloat(c.max_discount_amount)) {
                disc = parseFloat(c.max_discount_amount);
            }
        } else {
            disc = parseFloat(c.value);
        }

        this.discountAmount = Math.min(disc, sub);
    },
    grandTotal() {
        const sub = this.subtotal();
        const ship = parseFloat(this.shippingFee) || 0;
        const disc = parseFloat(this.discountAmount) || 0;
        return Math.max(0, sub + ship - disc);
    },
    formatVND(val) {
        return new Intl.NumberFormat("vi-VN").format(val || 0) + "đ";
    }
}'>
    <x-breadcrumb :items="[
        ['label' => 'Đơn hàng', 'url' => route('admin.orders.index')],
        ['label' => 'Tạo đơn hàng mới']
    ]" />

    <!-- Cảnh báo lỗi tồn kho -->
    <div x-show="stockErrorMessage" x-transition class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm font-semibold flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-text="stockErrorMessage"></span>
        </div>
        <button type="button" @click="stockErrorMessage = ''" class="text-rose-400 hover:text-rose-600">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Tạo Đơn Hàng Mới</h1>
            <p class="text-slate-500 text-sm mt-1">Tạo đơn hàng thủ công cho khách hàng</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors">
            Hủy / Quay lại
        </a>
    </div>

    <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Thông tin khách hàng & VAT -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Thông tin người nhận -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Thông tin khách nhận hàng
                    </h2>

                    <!-- Chọn khách hàng có sẵn -->
                    <div>
                        <label for="user_id" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            Chọn tài khoản khách hàng (Tùy chọn)
                        </label>
                        <select name="user_id" id="user_id" x-model="selectedUserId" @change="onUserSelect()" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">-- Khách vãng lai / Nhập thông tin thủ công --</option>
                            <template x-for="u in users" :key="u.id">
                                <option :value="u.id" x-text="`${u.name} ${u.phone ? ' - ' + u.phone : ''} (${u.email})`"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên người nhận <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" x-model="customerName" required placeholder="Nguyễn Văn A" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_name') border-rose-500 @enderror">
                            @error('customer_name')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Số điện thoại <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_phone" id="customer_phone" x-model="customerPhone" required placeholder="0901234567" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_phone') border-rose-500 @enderror">
                            @error('customer_phone')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="customer_address" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ giao hàng <span class="text-rose-500">*</span></label>
                        <textarea name="customer_address" id="customer_address" x-model="customerAddress" rows="2" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành..." class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 resize-none @error('customer_address') border-rose-500 @enderror"></textarea>
                        @error('customer_address')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Sản phẩm chọn mua
                        </h2>
                        <button type="button" @click="items.push({ product_id: '', quantity: 1 })" class="px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1">
                            + Thêm sản phẩm
                        </button>
                    </div>

                    @error('items')
                        <p class="text-rose-500 text-xs">{{ $message }}</p>
                    @enderror

                    <div class="space-y-3">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-4 bg-slate-50/80 hover:bg-slate-50 border border-slate-200/80 rounded-2xl transition-all shadow-xs flex flex-col md:flex-row items-start md:items-center gap-4">
                                <!-- Thumbnail sản phẩm -->
                                <div class="w-16 h-16 rounded-xl border border-slate-200 bg-white shrink-0 overflow-hidden flex items-center justify-center shadow-xs">
                                    <template x-if="item.product_id && getProduct(item.product_id)?.thumbnail">
                                        <img :src="'/storage/images/' + getProduct(item.product_id).thumbnail" :alt="getProduct(item.product_id)?.name" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!item.product_id || !getProduct(item.product_id)?.thumbnail">
                                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    </template>
                                </div>

                                <!-- Chọn sản phẩm -->
                                <div class="flex-1 space-y-1 min-w-0 w-full">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sản phẩm</label>
                                    <select :name="`items[${index}][product_id]`" x-model="item.product_id" @change="validateQuantity(item)" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                                        <option value="">-- Chọn sản phẩm --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}"
                                                :disabled="({{ $p->stock }} <= 0 && item.product_id != {{ $p->id }}) || isProductSelected({{ $p->id }}, index)">
                                                {{ $p->name }} - {{ number_format($p->final_price ?? $p->sale_price ?? $p->price, 0, ',', '.') }}đ {{ $p->stock <= 0 ? '(Hết hàng)' : '(Tồn: ' . $p->stock . ')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Số lượng -->
                                <div class="w-full md:w-28">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Số lượng</label>
                                    <input type="number" :name="`items[${index}][quantity]`" x-model.number="item.quantity" @input="validateQuantity(item)" @change="validateQuantity(item)" min="1" :max="getStock(item.product_id)" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="SL" required>
                                </div>

                                <!-- Thành tiền -->
                                <div class="w-full md:w-36 text-right md:self-center">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Thành tiền</label>
                                    <span class="text-base font-extrabold text-indigo-600 block" x-text="formatVND(getPrice(item.product_id) * item.quantity)"></span>
                                </div>

                                <!-- Nút xóa dòng -->
                                <div class="flex items-center justify-end md:self-center">
                                    <button type="button" @click="items.length > 1 && items.splice(index, 1)" class="p-2.5 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 border border-transparent hover:border-rose-100 transition-all cursor-pointer" x-show="items.length > 1" title="Xóa dòng sản phẩm">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Hóa đơn VAT (Tùy chọn) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_vat" value="1" x-model="isVat" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-slate-300">
                        <span class="font-semibold text-slate-800 text-sm">Yêu cầu xuất hóa đơn VAT</span>
                    </label>

                    <div x-show="isVat" x-transition class="space-y-4 pt-3 border-t border-slate-100">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên công ty</label>
                                <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="Công ty TNHH..." class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Mã số thuế</label>
                                <input type="text" name="tax_code" value="{{ old('tax_code') }}" placeholder="0101234567" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Email nhận hóa đơn</label>
                                <input type="email" name="company_email" value="{{ old('company_email') }}" placeholder="ketoan@company.com" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ công ty</label>
                                <input type="text" name="company_address" value="{{ old('company_address') }}" placeholder="Số 102..." class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Phương thức thanh toán & Tổng cộng -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Thanh toán & Trạng thái</h2>

                    <div>
                        <label for="payment_method" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phương thức thanh toán <span class="text-rose-500">*</span></label>
                        <select name="payment_method" id="payment_method" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>COD (Thanh toán khi nhận hàng)</option>
                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                            <option value="vnpay" {{ old('payment_method') === 'vnpay' ? 'selected' : '' }}>VNPAY</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Trạng thái ban đầu</label>
                        <select name="status" id="status" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="pending">1. Tạo đơn hàng (Pending)</option>
                            <option value="processing">2. Đóng gói (Processing)</option>
                            <option value="shipped">3. Vận chuyển (Shipped)</option>
                            <option value="delivered">4. Giao hàng (Delivered)</option>
                            <option value="paid">5. Thanh toán (Paid)</option>
                            <option value="completed">6. Hoàn tất (Completed)</option>
                        </select>
                    </div>

                    <div>
                        <label for="shipping_fee" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phí vận chuyển (VNĐ)</label>
                        <input type="number" step="any" min="0" name="shipping_fee" id="shipping_fee" x-model.number="shippingFee" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="0">
                        @error('shipping_fee')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="coupon_code" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Chọn mã giảm giá (Voucher)</label>
                        <select name="coupon_code" id="coupon_code" x-model="selectedCouponCode" @change="onCouponChange()" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">-- Không sử dụng / Nhập số tiền thủ công --</option>
                            <template x-for="c in coupons" :key="c.id">
                                <option :value="c.code" x-text="`${c.code} - ${c.name} (${c.type === 'percent' ? 'Giảm ' + c.value + '%' : 'Giảm ' + formatVND(c.value)})`"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="discount_amount" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Giảm giá / Voucher (VNĐ)</label>
                        <input type="number" step="any" min="0" name="discount_amount" id="discount_amount" x-model.number="discountAmount" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="0">
                        @error('discount_amount')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <div class="flex justify-between text-xs text-slate-500">
                            <span>Tạm tính (Sản phẩm):</span>
                            <span class="font-semibold text-slate-700" x-text="formatVND(subtotal())"></span>
                        </div>
                        <div class="flex justify-between text-xs text-slate-500">
                            <span>Phí vận chuyển:</span>
                            <span class="font-semibold text-slate-700" x-text="formatVND(shippingFee || 0)"></span>
                        </div>
                        <div class="flex justify-between text-xs text-rose-500">
                            <span>Giảm giá / Voucher:</span>
                            <span class="font-semibold" x-text="'-' + formatVND(discountAmount || 0)"></span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t border-slate-100">
                            <span>Tổng thanh toán:</span>
                            <span class="text-indigo-600 text-lg" x-text="formatVND(grandTotal())"></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-indigo-100 mt-4">
                        Tạo đơn hàng ngay
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
