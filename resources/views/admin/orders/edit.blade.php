@extends('admin.Layout.main')
@section('title', 'Chỉnh Sửa Đơn Hàng #' . $order->id)
@section('content')

<div class="max-w-5xl mx-auto" x-data='{
    isVat: {{ $order->is_vat ? "true" : "false" }},
    shippingFee: {{ (float) old("shipping_fee", $order->shipping_fee ?? 0) }},
    discountAmount: {{ (float) old("discount_amount", $order->discount_amount ?? 0) }},
    selectedCouponCode: "{{ old("coupon_code", $order->coupon_code ?? "") }}",
    items: {{ json_encode($initialItems) }},
    products: {{ json_encode($products) }},
    coupons: {{ json_encode($coupons) }},
    stockErrorMessage: "",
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
    addItem() {
        this.items.push({ uid: "item_" + Date.now() + "_" + Math.floor(Math.random() * 1000), product_id: "", price: 0, quantity: 1 });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        } else {
            alert("Đơn hàng phải giữ lại ít nhất một sản phẩm!");
        }
    },
    onProductChange(index) {
        const item = this.items[index];
        if (item.product_id) {
            item.price = this.getPrice(item.product_id);
        }
        this.validateQuantity(item);
    },
    subtotal() {
        return this.items.reduce((sum, item) => {
            const p = parseFloat(item.price) || 0;
            const q = parseInt(item.quantity) || 0;
            return sum + (p * q);
        }, 0);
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
        ['label' => 'Chi tiết #' . $order->id, 'url' => route('admin.orders.show', $order->id)],
        ['label' => 'Chỉnh sửa']
    ]" />

    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Chỉnh Sửa Đơn Hàng #{{ $order->id }}</h1>
            <p class="text-slate-500 text-sm mt-1">Chỉnh sửa thông tin giao hàng, danh sách sản phẩm, đơn giá và tổng thành tiền</p>
        </div>
        <a href="{{ route('admin.orders.show', $order->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors">
            Quay lại chi tiết
        </a>
    </div>

    @if ($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-sm space-y-1">
        <p class="font-bold">Vui lòng kiểm tra lại dữ liệu:</p>
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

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

    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Thông tin nhận hàng -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Thông tin giao hàng
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên người nhận <span class="text-rose-500">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_name') border-rose-500 @enderror">
                </div>

                <div>
                    <label for="customer_phone" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Số điện thoại <span class="text-rose-500">*</span></label>
                    <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_phone') border-rose-500 @enderror">
                </div>
            </div>

            <div>
                <label for="customer_address" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ nhận hàng <span class="text-rose-500">*</span></label>
                <textarea name="customer_address" id="customer_address" rows="3" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 resize-none @error('customer_address') border-rose-500 @enderror">{{ old('customer_address', $order->customer_address) }}</textarea>
            </div>

            <div>
                <label for="payment_method" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phương thức thanh toán <span class="text-rose-500">*</span></label>
                <select name="payment_method" id="payment_method" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <option value="cod" {{ old('payment_method', $order->payment_method) === 'cod' ? 'selected' : '' }}>COD (Thanh toán khi nhận hàng)</option>
                    <option value="bank_transfer" {{ old('payment_method', $order->payment_method) === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                    <option value="vnpay" {{ old('payment_method', $order->payment_method) === 'vnpay' ? 'selected' : '' }}>VNPAY</option>
                </select>
            </div>
        </div>

        <!-- Chỉnh sửa sản phẩm & đơn giá -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Sản phẩm & Đơn giá đơn hàng
                </h2>
                <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Thêm sản phẩm
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="item.uid">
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
                            <select :name="`items[${index}][product_id]`" x-model="item.product_id" @change="onProductChange(index)" required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}"
                                        :disabled="({{ $p->stock }} <= 0 && item.product_id != {{ $p->id }}) || isProductSelected({{ $p->id }}, index)">
                                        {{ $p->name }} - {{ number_format($p->final_price ?? $p->sale_price ?? $p->price, 0, ',', '.') }}đ {{ $p->stock <= 0 ? '(Hết hàng)' : '(Tồn: ' . $p->stock . ')' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Đơn giá (VNĐ) -->
                        <div class="w-full md:w-36">
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Đơn giá (VNĐ)</label>
                            <input type="number" step="any" min="0" :name="`items[${index}][price]`" x-model.number="item.price" required class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="0">
                        </div>

                        <!-- Số lượng -->
                        <div class="w-full md:w-28">
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Số lượng</label>
                            <input type="number" min="1" :max="getStock(item.product_id) || 9999" :name="`items[${index}][quantity]`" x-model.number="item.quantity" @input="validateQuantity(item)" @change="validateQuantity(item)" required class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-center font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                        </div>

                        <!-- Thành tiền -->
                        <div class="w-full md:w-36 text-right md:self-center">
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Thành tiền</label>
                            <span class="text-base font-extrabold text-indigo-600 block" x-text="formatVND((parseFloat(item.price) || 0) * (parseInt(item.quantity) || 0))"></span>
                        </div>

                        <!-- Nút xóa dòng -->
                        <div class="flex items-center justify-end md:self-center">
                            <button type="button" @click="removeItem(index)" class="p-2.5 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 border border-transparent hover:border-rose-100 transition-all cursor-pointer" title="Xóa dòng sản phẩm">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Tổng kết tiền đơn hàng -->
            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="shipping_fee" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phí vận chuyển (VNĐ)</label>
                    <input type="number" step="any" min="0" name="shipping_fee" id="shipping_fee" x-model.number="shippingFee" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <div>
                    <label for="coupon_code" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Chọn Mã Giảm Giá</label>
                    <select name="coupon_code" id="coupon_code" x-model="selectedCouponCode" @change="onCouponChange()" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                        <option value="">-- Không dùng --</option>
                        <template x-for="c in coupons" :key="c.id">
                            <option :value="c.code" x-text="`${c.code} (${c.type === 'percent' ? '-' + c.value + '%' : '-' + formatVND(c.value)})`"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="discount_amount" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Giảm giá / Voucher (VNĐ)</label>
                    <input type="number" step="any" min="0" name="discount_amount" id="discount_amount" x-model.number="discountAmount" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <div class="bg-indigo-50/60 border border-indigo-100 rounded-xl p-3 flex flex-col justify-center text-right">
                    <span class="text-xs font-semibold text-indigo-500 uppercase tracking-wider">Tổng thanh toán đơn hàng</span>
                    <span class="text-xl font-extrabold text-indigo-700" x-text="formatVND(grandTotal())"></span>
                </div>
            </div>
        </div>

        <!-- Thông tin xuất hóa đơn VAT -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_vat" value="1" x-model="isVat" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-slate-300">
                <span class="font-semibold text-slate-800 text-sm">Xuất hóa đơn VAT</span>
            </label>

            <div x-show="isVat" x-transition class="space-y-4 pt-3 border-t border-slate-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên công ty</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $order->company_name) }}" placeholder="Công ty TNHH..." class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Mã số thuế</label>
                        <input type="text" name="tax_code" value="{{ old('tax_code', $order->tax_code) }}" placeholder="0101234567" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Email nhận hóa đơn</label>
                        <input type="email" name="company_email" value="{{ old('company_email', $order->company_email) }}" placeholder="ketoan@company.com" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ công ty</label>
                        <input type="text" name="company_address" value="{{ old('company_address', $order->company_address) }}" placeholder="Số 102..." class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.orders.show', $order->id) }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors">
                Hủy bỏ
            </a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-indigo-100">
                Lưu thay đổi đơn hàng
            </button>
        </div>
    </form>
</div>

@endsection