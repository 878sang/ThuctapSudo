@extends('admin.Layout.main')
@section('title', 'Chỉnh Sửa Đơn Hàng #' . $order->id)
@section('content')

<div class="max-w-5xl mx-auto" x-data="createOrderForm({
    isEdit: true,
    isVat: {{ old('is_vat', $order->is_vat) ? 'true' : 'false' }},
    shippingFee: {{ (float) old('shipping_fee', $order->shipping_fee ?? 0) }},
    discountAmount: {{ (float) old('discount_amount', $order->discount_amount ?? 0) }},
    selectedCouponCode: {{ Js::from(old('coupon_code', $order->coupon_code ?? '')) }},
    products: {{ Js::from($products) }},
    users: {{ Js::from($users) }},
    coupons: {{ Js::from($coupons) }},
    selectedUserId: {{ Js::from(old('user_id', $order->user_id ?? '')) }},
    customerName: {{ Js::from(old('customer_name', $order->customer_name ?? '')) }},
    customerPhone: {{ Js::from(old('customer_phone', $order->customer_phone ?? '')) }},
    customerAddress: {{ Js::from(old('customer_address', $order->customer_address ?? '')) }},
    items: {{ Js::from($initialItems) }},
})">
    <x-breadcrumb :items="[
        ['label' => 'Đơn hàng', 'url' => route('admin.orders.index')],
        ['label' => 'Chi tiết #' . $order->id, 'url' => route('admin.orders.show', $order->id)],
        ['label' => 'Chỉnh sửa']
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

    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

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

                    <!-- Chọn tài khoản khách hàng có sẵn -->
                    <div class="relative" @click.outside="showUserDrop = false">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            Chọn tài khoản khách hàng (Tùy chọn)
                        </label>
                        <input type="hidden" name="user_id" :value="selectedUserId">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text"
                                x-model="userQuery"
                                @focus="showUserDrop = true"
                                @input="showUserDrop = true"
                                @blur="setTimeout(() => { showUserDrop = false }, 150)"
                                placeholder="Gõ tên, số điện thoại hoặc email khách hàng..."
                                autocomplete="new-password"
                                class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                            <template x-if="userQuery">
                                <button type="button" @mousedown.prevent="clearUser()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-rose-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <!-- Dropdown khách hàng -->
                        <div x-show="showUserDrop"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute z-40 left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-56 overflow-y-auto divide-y divide-slate-100">
                            <template x-for="u in filteredUsers()" :key="u.id">
                                <div @mousedown.prevent="selectUser(u)" class="flex items-center justify-between px-3.5 py-2.5 hover:bg-indigo-50/60 cursor-pointer transition-colors group">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors" x-text="u.name"></span>
                                            <template x-if="u.phone">
                                                <span class="text-xs text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded font-medium" x-text="u.phone"></span>
                                            </template>
                                        </div>
                                        <template x-if="u.email">
                                            <p class="text-xs text-slate-400 mt-0.5 truncate" x-text="u.email"></p>
                                        </template>
                                    </div>
                                    <span class="ml-3 shrink-0 text-xs font-bold text-indigo-500 group-hover:text-indigo-700 transition-colors">Chọn →</span>
                                </div>
                            </template>
                            <template x-if="filteredUsers().length === 0">
                                <div class="p-4 text-center text-xs text-slate-400">Không tìm thấy tài khoản phù hợp</div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên người nhận <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" x-model="customerName" value="{{ old('customer_name', $order->customer_name) }}" required autocomplete="off" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_name') border-rose-500 @enderror">
                            @error('customer_name')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Số điện thoại <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_phone" id="customer_phone" x-model="customerPhone" value="{{ old('customer_phone', $order->customer_phone) }}" required autocomplete="off" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 @error('customer_phone') border-rose-500 @enderror">
                            @error('customer_phone')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="customer_address" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ giao hàng <span class="text-rose-500">*</span></label>
                        <textarea name="customer_address" id="customer_address" x-model="customerAddress" rows="2" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 resize-none @error('customer_address') border-rose-500 @enderror">{{ old('customer_address', $order->customer_address) }}</textarea>
                        @error('customer_address')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <span class="p-2 bg-indigo-50 text-indigo-600 rounded-xl">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </span>
                            Sản phẩm chọn mua
                        </h2>
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full" x-text="items.length + ' sản phẩm'"></span>
                    </div>

                    <!-- Tìm kiếm & Chọn sản phẩm -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Tìm kiếm &amp; Chọn sản phẩm để thêm vào đơn
                        </label>
                        <div class="relative" @click.outside="showProductDrop = false">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text"
                                    x-model="productQuery"
                                    @focus="showProductDrop = true"
                                    @input="showProductDrop = true"
                                    @blur="setTimeout(() => { showProductDrop = false }, 150)"
                                    placeholder="Gõ tên hoặc mã SKU sản phẩm để thêm..."
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                            </div>
                            <!-- Dropdown sản phẩm -->
                            <div x-show="showProductDrop"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute z-40 left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-64 overflow-y-auto divide-y divide-slate-100">
                                <template x-for="p in filteredProducts()" :key="p.id">
                                    <div @mousedown.prevent="selectProduct(p)" class="flex items-center gap-3 px-3 py-2.5 hover:bg-indigo-50/60 cursor-pointer transition-colors group">
                                        <div class="w-10 h-10 rounded-lg border border-slate-200 bg-slate-50 shrink-0 overflow-hidden flex items-center justify-center">
                                            <template x-if="p.thumbnail">
                                                <img :src="'/storage/images/' + p.thumbnail" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!p.thumbnail">
                                                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </template>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors truncate" x-text="p.name"></p>
                                            <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                                <template x-if="p.sku">
                                                    <span class="text-[10px] font-mono font-semibold bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded" x-text="'SKU: ' + p.sku"></span>
                                                </template>
                                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded" :class="parseInt(p.stock) > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500'" x-text="parseInt(p.stock) > 0 ? 'Còn: ' + p.stock : 'Hết hàng'"></span>
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="text-sm font-extrabold text-indigo-600" x-text="formatVND(parseFloat(p.final_price || p.sale_price || p.price || 0))"></span>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="filteredProducts().length === 0">
                                    <div class="p-4 text-center text-xs text-slate-400">Không tìm thấy sản phẩm nào</div>
                                </template>
                            </div>
                        </div>
                    </div>

                    @error('items')
                    <p class="text-rose-500 text-xs font-medium">{{ $message }}</p>
                    @enderror

                    <!-- Danh sách sản phẩm đã chọn -->
                    <div class="space-y-3 pt-1">
                        <template x-for="(item, index) in items" :key="item.uid || item.product_id">
                            <div class="p-4 bg-slate-50/60 hover:bg-white border border-slate-200/90 rounded-2xl transition-all shadow-2xs hover:shadow-md space-y-3 group">
                                <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">

                                <!-- Hàng trên: Ảnh, Tên sản phẩm, SKU, Tồn kho & Nút xóa -->
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div class="w-12 h-12 rounded-xl border border-slate-200/80 bg-white shrink-0 overflow-hidden flex items-center justify-center shadow-2xs group-hover:border-indigo-200 transition-colors">
                                            <template x-if="getProduct(item.product_id)?.thumbnail">
                                                <img :src="'/storage/images/' + getProduct(item.product_id).thumbnail" :alt="getProduct(item.product_id)?.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            </template>
                                            <template x-if="!getProduct(item.product_id)?.thumbnail">
                                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            </template>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-sm font-bold text-slate-800 truncate group-hover:text-indigo-600 transition-colors" x-text="getProduct(item.product_id)?.name || 'Sản phẩm'"></h4>
                                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                <template x-if="getProduct(item.product_id)?.sku">
                                                    <span class="text-[10px] font-mono font-semibold bg-slate-200/80 text-slate-600 px-2 py-0.5 rounded-md" x-text="'SKU: ' + getProduct(item.product_id)?.sku"></span>
                                                </template>
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md" :class="getStock(item.product_id) > 0 ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100'" x-text="getStock(item.product_id) > 0 ? 'Tồn kho: ' + getStock(item.product_id) : 'Hết hàng'"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="button" @click="removeItem(index)" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl border border-transparent hover:border-rose-100 transition-all shrink-0 cursor-pointer" title="Gỡ sản phẩm này">
                                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Hàng dưới: Ô nhập đơn giá, số lượng, thành tiền -->
                                <div class="pt-3 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Đơn giá (đ)</label>
                                        <input type="number" step="any" min="0" :name="`items[${index}][price]`" x-model.number="item.price" @input="onCouponChange()" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors text-right" placeholder="0">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 text-center">Số lượng</label>
                                        <input type="number" :name="`items[${index}][quantity]`" x-model.number="item.quantity" @input="validateQuantity(item); onCouponChange()" @change="validateQuantity(item); onCouponChange()" min="1" :max="getStock(item.product_id) || 9999" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 text-center focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors" required>
                                    </div>

                                    <div class="text-right">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Thành tiền</label>
                                        <span class="text-sm font-extrabold text-indigo-600 block py-1.5 truncate" x-text="formatVND((parseFloat(item.price) || 0) * (parseInt(item.quantity) || 0))"></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="items.length === 0">
                            <div class="p-8 border-2 border-dashed border-slate-200/90 bg-slate-50/40 rounded-2xl text-center space-y-2.5">
                                <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Chưa có sản phẩm nào trong đơn hàng</p>
                                <p class="text-xs text-slate-400 max-w-sm mx-auto">Hãy gõ tên hoặc mã SKU ở ô tìm kiếm phía trên để chọn sản phẩm thêm vào đơn</p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Hóa đơn VAT -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_vat" value="1" :checked="isVat" @change="isVat = $event.target.checked" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-slate-300">
                        <span class="font-semibold text-slate-800 text-sm">Yêu cầu xuất hóa đơn VAT</span>
                    </label>
                    <div x-show="isVat" x-transition class="space-y-4 pt-3 border-t border-slate-100">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tên công ty</label>
                                <input type="text" name="company_name" value="{{ old('company_name', $order->company_name) }}" placeholder="Công ty TNHH..." autocomplete="off" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Mã số thuế</label>
                                <input type="text" name="tax_code" value="{{ old('tax_code', $order->tax_code) }}" placeholder="0101234567" autocomplete="off" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Email nhận hóa đơn</label>
                                <input type="email" name="company_email" value="{{ old('company_email', $order->company_email) }}" placeholder="ketoan@company.com" autocomplete="new-password" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ công ty</label>
                                <input type="text" name="company_address" value="{{ old('company_address', $order->company_address) }}" placeholder="Số 102..." autocomplete="off" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Phương thức thanh toán & Tổng cộng -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Thanh toán &amp; Trạng thái</h2>

                    <div>
                        <label for="payment_method" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phương thức thanh toán <span class="text-rose-500">*</span></label>
                        <select name="payment_method" id="payment_method" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="cod" {{ old('payment_method', $order->payment_method) === 'cod' ? 'selected' : '' }}>COD (Thanh toán khi nhận hàng)</option>
                            <option value="bank_transfer" {{ old('payment_method', $order->payment_method) === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                            <option value="vnpay" {{ old('payment_method', $order->payment_method) === 'vnpay' ? 'selected' : '' }}>VNPAY</option>
                        </select>
                    </div>

                    <div>
                        <label for="shipping_fee" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Phí vận chuyển (VNĐ)</label>
                        <input type="number" step="any" min="0" name="shipping_fee" id="shipping_fee" x-model.number="shippingFee" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="0">
                        @error('shipping_fee')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Voucher -->
                    <div>
                        <label for="coupon_code" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Chọn mã giảm giá (Voucher)</label>
                        <template x-if="!isReadyForCoupon()">
                            <div class="p-3 bg-amber-50/80 border border-amber-200/80 text-amber-800 rounded-xl text-xs space-y-1">
                                <div class="flex items-center gap-1.5 font-bold">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Chưa thể chọn Mã Giảm Giá:</span>
                                </div>
                                <p class="text-slate-600 pl-5.5" x-text="!hasCustomer() && !hasProducts() ? 'Vui lòng điền đủ Tên, SĐT, Địa chỉ người mua VÀ chọn ít nhất 1 sản phẩm.' : (!hasCustomer() ? 'Vui lòng điền đầy đủ Tên, SĐT và Địa chỉ người mua.' : 'Vui lòng chọn ít nhất 1 sản phẩm vào đơn hàng.')"></p>
                            </div>
                        </template>
                        <template x-if="isReadyForCoupon()">
                            <div class="space-y-1.5">
                                <div class="relative" @click.outside="showCouponDrop = false">
                                    <input type="hidden" name="coupon_code" :value="selectedCouponCode">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        </div>
                                        <input type="text"
                                            x-model="couponQuery"
                                            @focus="showCouponDrop = true"
                                            @input="showCouponDrop = true"
                                            @blur="setTimeout(() => { showCouponDrop = false }, 150)"
                                            placeholder="Gõ mã hoặc tên voucher..."
                                            autocomplete="off"
                                            class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-colors">
                                        <template x-if="couponQuery">
                                            <button type="button" @mousedown.prevent="clearCoupon()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-rose-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </template>
                                    </div>
                                    <!-- Dropdown Voucher -->
                                    <div x-show="showCouponDrop"
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        class="absolute z-40 left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-56 overflow-y-auto divide-y divide-slate-100">
                                        <template x-for="c in filteredCoupons()" :key="c.id">
                                            <div @mousedown.prevent="selectCoupon(c)" class="flex items-center justify-between px-3.5 py-2.5 hover:bg-indigo-50/60 cursor-pointer transition-colors group">
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <span class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 font-mono" x-text="c.code"></span>
                                                        <span class="text-xs text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded font-medium" x-text="c.name"></span>
                                                    </div>
                                                    <p class="text-xs text-indigo-600 font-semibold mt-0.5" x-text="c.type === 'percent' ? 'Giảm ' + c.value + '%' : 'Giảm ' + formatVND(c.value)"></p>
                                                </div>
                                                <span class="ml-3 shrink-0 text-xs font-bold text-indigo-500 group-hover:text-indigo-700 transition-colors">Chọn →</span>
                                            </div>
                                        </template>
                                        <template x-if="availableCoupons().length === 0">
                                            <div class="p-4 text-center text-xs text-slate-400">Không có mã giảm giá nào phù hợp</div>
                                        </template>
                                        <template x-if="availableCoupons().length > 0 && filteredCoupons().length === 0">
                                            <div class="p-4 text-center text-xs text-slate-400">Không tìm thấy mã giảm giá phù hợp</div>
                                        </template>
                                    </div>
                                </div>
                                <template x-if="availableCoupons().length === 0">
                                    <p class="text-xs text-amber-600 font-medium pt-1">Không có mã giảm giá nào phù hợp với đơn hàng <span class="font-bold" x-text="formatVND(subtotal())"></span>.</p>
                                </template>
                            </div>
                        </template>
                        <input type="hidden" name="discount_amount" :value="discountAmount">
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
                        Lưu thay đổi đơn hàng
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection