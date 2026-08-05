<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Outer Blue Container framing the inner white box (Image 3) -->
    <div class="bg-[#0066FF] rounded-xl p-1.5 shadow-sm relative"
         x-data="{
             scrollLeft() {
                 this.$refs.slider.scrollBy({ left: -800, behavior: 'smooth' });
             },
             scrollRight() {
                 this.$refs.slider.scrollBy({ left: 800, behavior: 'smooth' });
             }
         }">

        <!-- Top Blue Header Bar -->
        <div class="px-3 pt-1 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="italic font-extrabold text-white text-base md:text-xl tracking-wider">FLASH SALE</span>
                <span class="text-yellow-300 text-lg md:text-2xl font-bold animate-pulse">⚡</span>
                <span class="italic font-extrabold text-white text-base md:text-xl tracking-wider">TRENDING PRODUCTS</span>
            </div>

            <a href="{{ route('products.showClient') }}"
               class="bg-white text-[#0066FF] hover:bg-blue-50 text-xs md:text-sm font-bold px-4 py-1.5 rounded-full shadow-sm transition-colors">
                Xem tất cả
            </a>
        </div>

        <!-- Inner White Box with 6px Blue Frame around it -->
        <div class="relative bg-white rounded-lg p-3 md:p-4">
            <!-- Left Arrow Button -->
            <button @click="scrollLeft()"
                    class="absolute -left-3.5 top-1/2 -translate-y-1/2 z-20 w-7 h-12 bg-[#0066FF] hover:bg-blue-700 text-white rounded-r-md flex items-center justify-center shadow-md border-y border-r border-white/20 transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-left text-xs md:text-sm"></i>
            </button>

            <!-- Scrollable Product Track -->
            <div x-ref="slider"
                 class="flex gap-3 overflow-x-auto hide-scrollbar scroll-smooth">

                @php
                    $displayItems = [];
                    if (isset($flashSaleProducts) && count($flashSaleProducts) > 0) {
                        foreach($flashSaleProducts as $p) {
                            $sPrice = $p->sale_price ?? ($p->price > 0 ? $p->price * 0.9 : 18187450);
                            $oPrice = $p->price > 0 ? $p->price : $sPrice * 1.1;
                            $displayItems[] = [
                                'name' => $p->name,
                                'price' => number_format($sPrice, 0, ',', '.') . ' đ',
                                'orig' => number_format($oPrice, 0, ',', '.') . ' đ',
                                'sold' => 'Đã bán: ' . ($p->stock ?? 50),
                                'img' => $p->thumbnail ? $p->thumbnail_url : 'https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80',
                                'url' => route('products.detailClient', $p->slug ?? $p->id)
                            ];
                        }
                    }

                    // Fallback sample items matching the exact image 3 if DB products are empty/fewer than 6
                    if (count($displayItems) < 6) {
                        for ($i = count($displayItems); $i < 6; $i++) {
                            $displayItems[] = [
                                'name' => 'Cầu dao tự động dạng cài SIEMENS NS080N3M2',
                                'price' => '18.187.450 đ',
                                'orig' => '20.187.450 đ',
                                'sold' => 'Đã bán: 50',
                                'img' => 'https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80',
                                'url' => route('products.showClient')
                            ];
                        }
                    }
                @endphp

                @foreach($displayItems as $item)
                    <div class="shrink-0 w-[calc((100%-60px)/6)] min-w-[170px] bg-white rounded-lg p-2.5 border border-gray-200 flex flex-col justify-between hover:shadow-md transition-shadow group relative">
                        <a href="{{ $item['url'] }}"
                           class="block w-full h-32 md:h-36 overflow-hidden rounded-md mb-2 flex items-center justify-center p-1 border border-gray-50">
                            <img src="{{ $item['img'] }}"
                                 onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80'"
                                 alt="{{ $item['name'] }}"
                                 class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="flex-1 flex flex-col justify-between">
                            <a href="{{ $item['url'] }}"
                               class="text-xs md:text-sm font-normal text-gray-800 hover:text-[#0066FF] line-clamp-2 leading-snug mb-2 min-h-[36px]">
                                {{ $item['name'] }}
                            </a>
                            <div>
                                <span class="text-sm md:text-base font-bold text-[#E31818] block leading-none mb-1">
                                    {{ $item['price'] }}
                                </span>
                                <div class="flex items-center justify-between text-[11px] leading-none mt-1">
                                    <span class="text-gray-400 line-through">{{ $item['orig'] }}</span>
                                    <span class="text-[#FF8A00] font-medium">{{ $item['sold'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Arrow Button -->
            <button @click="scrollRight()"
                    class="absolute -right-3.5 top-1/2 -translate-y-1/2 z-20 w-7 h-12 bg-[#0066FF] hover:bg-blue-700 text-white rounded-l-md flex items-center justify-center shadow-md border-y border-l border-white/20 transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-right text-xs md:text-sm"></i>
            </button>
        </div>
    </div>
</section>







