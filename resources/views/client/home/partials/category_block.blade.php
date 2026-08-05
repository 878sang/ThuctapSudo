@props([
    'title' => 'Thiết bị đóng cắt',
    'subtitle' => 'Aptomat, MCB, MCCB, ACB, Cầu dao tự động',
    'icon' => 'fa-plug',
    'leftBg' => 'from-[#004BB7] to-indigo-900',
    'subCategories' => ['Aptomat MCB', 'Aptomat MCCB', 'Máy cắt không khí ACB', 'Cầu dao chống rò ELCB'],
    'products' => []
])

<section class="max-w-[1440px] mx-auto px-4 py-4">
    <div class="bg-white rounded-[10px] p-6 shadow-sm border border-gray-100">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-gray-100 gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-[8px] bg-8 text-7 flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid {{ $icon }}"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-2 uppercase tracking-tight">{{ $title }}</h3>
                    <p class="text-sm text-gray-500">{{ $subtitle }}</p>
                </div>
            </div>

            <!-- Sub-categories pills & View all button -->
            <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                @foreach($subCategories as $sub)
                    <a href="{{ route('products.showClient') }}"
                       class="px-4 py-1.5 bg-gray-50 hover:bg-8 hover:text-7 text-3 text-sm font-semibold rounded-full border border-gray-100 transition-colors whitespace-nowrap">
                        {{ $sub }}
                    </a>
                @endforeach
                <a href="{{ route('products.showClient') }}"
                   class="text-sm font-bold text-7 hover:text-blue-700 flex items-center gap-1.5 ml-2 whitespace-nowrap">
                    <span>Xem tất cả</span>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            </div>
        </div>

        <!-- Main Section Grid: Left Highlight Card + Right Product Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Left Highlight Featured Card -->
            <div class="lg:col-span-3 bg-gradient-to-br {{ $leftBg }} rounded-[10px] p-6 text-white flex flex-col justify-between relative overflow-hidden group shadow-sm min-h-[380px]">
                <div class="relative z-10">
                    <span class="bg-white/20 text-sm font-bold px-3 py-1.5 rounded-full uppercase tracking-wider backdrop-blur-sm border border-white/20 inline-block mb-4">
                        Thương Hiệu Hàng Đầu
                    </span>
                    <h4 class="font-extrabold text-[22px] text-white leading-tight mb-3">{{ $title }}</h4>
                    <p class="text-sm text-blue-100 leading-relaxed mb-5">Cam kết chính hãng 100%, đầy đủ CO/CQ, bảo hành toàn quốc.</p>

                    <ul class="text-sm space-y-2.5 text-blue-100/90 mb-5">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-amber-300 text-base"></i>
                            <span>Chiết khấu từ 30% - 50%</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-amber-300 text-base"></i>
                            <span>Hàng sẵn kho số lượng lớn</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-amber-300 text-base"></i>
                            <span>Giao hàng hỏa tốc 2H</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10">
                    <a href="{{ route('products.showClient') }}"
                       class="w-full bg-white hover:bg-blue-50 text-7 font-extrabold text-sm py-3 px-4 rounded-[5px] shadow transition-colors flex items-center justify-center gap-2">
                        <span>XEM DANH MỤC SP</span>
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>

                <div class="absolute -right-6 -bottom-6 opacity-15 pointer-events-none group-hover:scale-110 transition-transform">
                    <i class="fa-solid {{ $icon }} text-[180px]"></i>
                </div>
            </div>

            <!-- Right Product Grid (5 Cards) -->
            <div class="lg:col-span-9 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @php
                    $displayProducts = is_iterable($products) && count($products) > 0 ? $products : [];
                @endphp

                @forelse($displayProducts as $product)
                    @php
                        $price = $product->sale_price ?? $product->price ?? 185000;
                        $origPrice = $product->price > 0 && $product->price > $price ? $product->price : $price * 1.15;
                    @endphp
                    <div class="bg-white rounded-[10px] p-4 shadow-2xs hover:shadow-md transition-all border border-gray-50 flex flex-col justify-between group">
                        <div class="relative">
                            @if($product->sale_price)
                                <div class="absolute top-1.5 left-1.5 z-10 bg-[#FFEFDF] text-[#FF7A00] font-bold text-xs px-2 py-0.5 rounded-[4px]">
                                    -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                </div>
                            @endif
                            <a href="{{ route('products.detailClient', $product->slug ?? 'product-detail') }}"
                               class="block mb-3 overflow-hidden rounded-[8px] aspect-square bg-gray-50 flex items-center justify-center p-2">
                                <img src="{{ $product->thumbnail_url }}"
                                     onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80'"
                                     alt="{{ $product->name }}"
                                     class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                            </a>
                        </div>

                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-xs font-bold text-7 uppercase tracking-wider block mb-0.5">{{ $product->brand->name ?? 'Schneider' }}</span>
                                <a href="{{ route('products.detailClient', $product->slug ?? 'product-detail') }}"
                                   class="text-sm font-bold text-5 hover:text-7 line-clamp-2 leading-snug mb-2 min-h-[40px]">
                                    {{ $product->name }}
                                </a>
                            </div>

                            <div>
                                <div class="flex items-center gap-1 mb-1.5">
                                    <x-star-rating :stars="$product->stars ?? 5" class="text-amber-400 text-xs" />
                                    <span class="text-xs text-gray-400">({{ $product->reviews_count ?? 0 }})</span>
                                </div>

                                <div class="mt-1 mb-3">
                                    <span class="text-base font-bold text-[#F30000] block">{{ number_format($price, 0, ',', '.') }} đ</span>
                                    @if($origPrice > $price)
                                        <span class="text-sm text-[#9C9D9E] line-through block">{{ number_format($origPrice, 0, ',', '.') }} đ</span>
                                    @endif
                                </div>

                                <a href="{{ route('products.detailClient', $product->slug ?? 'product-detail') }}"
                                   class="w-full bg-7 text-white text-center py-2 rounded-[5px] text-sm font-semibold block hover:bg-blue-600 transition-colors">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 text-gray-400 text-sm">
                        Chưa có sản phẩm trong mục này
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

