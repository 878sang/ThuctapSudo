<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Outer Blue Container framing the inner white box (Image 3) -->
    <div class="bg-7 rounded-xl p-1.5 shadow-sm relative"
        x-data="{
             scrollLeft() {
                 const slider = this.$refs.slider;
                 if (slider.scrollLeft <= 10) {
                     slider.scrollTo({ left: slider.scrollWidth - slider.clientWidth, behavior: 'smooth' });
                 } else {
                     slider.scrollBy({ left: -600, behavior: 'smooth' });
                 }
             },
             scrollRight() {
                 const slider = this.$refs.slider;
                 const maxScroll = slider.scrollWidth - slider.clientWidth;
                 if (slider.scrollLeft >= maxScroll - 10) {
                     slider.scrollTo({ left: 0, behavior: 'smooth' });
                 } else {
                     slider.scrollBy({ left: 600, behavior: 'smooth' });
                 }
             }
         }">

        <!-- Top Blue Header Bar -->
        <div class="px-3 pt-1 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="italic font-extrabold text-white text-base md:text-[22px] tracking-wider">FLASH SALE</span>
                <svg width="39" height="62" viewBox="0 0 39 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_271_162)">
                        <path d="M18.5144 5.64756L7.54318 26.9834L16.5456 29.4061L3.16717 54.9037L32.2581 23.9352L21.6802 21.0886L37.0857 5.99608L18.5144 5.64756Z" fill="url(#paint0_radial_271_162)" />
                        <path d="M23.4087 21.5537L38.0446 7.21601L37.0857 5.99604L21.6802 21.0885L23.4087 21.5537Z" fill="url(#paint1_radial_271_162)" />
                        <path d="M7.54303 26.9834L8.50197 28.2034L16.103 30.2489L3.16701 54.9037L16.5454 29.4061L7.54303 26.9834Z" fill="url(#paint2_radial_271_162)" />
                        <path d="M3.16667 54.9038L4.12561 56.1238L33.2165 25.1553L32.2576 23.9353L3.16667 54.9038Z" fill="url(#paint3_radial_271_162)" />
                        <path d="M21.6802 21.0887L37.0857 5.99615L18.5144 5.64763L9.02806 24.0966C12.5333 25.5529 16.5141 26.2106 20.6657 25.8272C23.9258 25.5278 26.962 24.6134 29.6534 23.2343L21.6802 21.0887Z" fill="url(#paint4_linear_271_162)" style="mix-blend-mode:screen" />
                    </g>
                    <defs>
                        <radialGradient id="paint0_radial_271_162" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(39.2602 11.0702) rotate(15.0621) scale(42.9807 42.8239)">
                            <stop stop-color="#FCD700" />
                            <stop offset="0.24" stop-color="#F8C900" />
                            <stop offset="0.69" stop-color="#F2B500" />
                            <stop offset="1" stop-color="#F1AE01" />
                        </radialGradient>
                        <radialGradient id="paint1_radial_271_162" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(39.756 7.00323) rotate(15.0621) scale(13.5459 13.4965)">
                            <stop stop-color="#F5BC00" />
                            <stop offset="0.18" stop-color="#EFA700" />
                            <stop offset="0.52" stop-color="#E78601" />
                            <stop offset="0.81" stop-color="#E17201" />
                            <stop offset="1" stop-color="#E06B02" />
                        </radialGradient>
                        <radialGradient id="paint2_radial_271_162" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.6153 30.13) rotate(15.0621) scale(20.4322 20.3577)">
                            <stop stop-color="#F5BC00" />
                            <stop offset="0.18" stop-color="#EFA700" />
                            <stop offset="0.52" stop-color="#E78601" />
                            <stop offset="0.81" stop-color="#E17201" />
                            <stop offset="1" stop-color="#E06B02" />
                        </radialGradient>
                        <radialGradient id="paint3_radial_271_162" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(36.0008 25.5358) rotate(15.0621) scale(27.9681 27.866)">
                            <stop stop-color="#F5BC00" />
                            <stop offset="0.18" stop-color="#EFA700" />
                            <stop offset="0.52" stop-color="#E78601" />
                            <stop offset="0.81" stop-color="#E17201" />
                            <stop offset="1" stop-color="#E06B02" />
                        </radialGradient>
                        <linearGradient id="paint4_linear_271_162" x1="25.4086" y1="35.671" x2="22.4105" y2="8.78684" gradientUnits="userSpaceOnUse">
                            <stop stop-color="white" />
                            <stop offset="0.27" stop-color="#A9A9A9" />
                            <stop offset="0.58" stop-color="#4E4E4E" />
                            <stop offset="0.79" stop-color="#161616" />
                            <stop offset="0.9" />
                        </linearGradient>
                        <clipPath id="clip0_271_162">
                            <rect width="24.3167" height="56.9706" fill="white" transform="translate(14.8047) rotate(15.0621)" />
                        </clipPath>
                    </defs>
                </svg>
                <span class="italic font-extrabold text-white text-base md:text-[22px] tracking-wider">TRENDING PRODUCTS</span>
            </div>

            <a href="{{ route('products.showClient') }}"
                class="bg-white text-7 hover:bg-blue-50 text-xs md:text-sm font-bold px-4 py-1.5 rounded-full shadow-sm transition-colors">
                Xem tất cả
            </a>
        </div>

        <!-- Inner White Box with 6px Blue Frame around it -->
        <div class="relative bg-white rounded-lg p-3 md:p-4">
            <!-- Left Arrow Button -->
            <button @click="scrollLeft()"
                class="hidden sm:flex absolute left-0 -translate-x-1/2 top-1/2 -translate-y-1/2 z-20 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] items-center justify-center shadow-md transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-left text-base"></i>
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
                    for ($i=count($displayItems); $i < 6; $i++) {
                    $displayItems[]=[ 'name'=> 'Cầu dao tự động dạng cài SIEMENS NS080N3M2',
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
                            class="block w-full h-32 md:h-36 overflow-hidden rounded-md mb-4 flex items-center justify-center p-1 border border-gray-50">
                            <img src="{{ $item['img'] }}"
                                onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80'"
                                alt="{{ $item['name'] }}"
                                class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="flex-1 flex flex-col justify-between">
                            <a href="{{ $item['url'] }}"
                                class="text-xs md:text-sm font-normal text-gray-800 hover:text-7 line-clamp-2 leading-snug mb-2 min-h-[36px]">
                                {{ $item['name'] }}
                            </a>
                            <div>
                                <span class="text-sm md:text-base font-bold text-[#F30000] block leading-none mb-1">
                                    {{ $item['price'] }}
                                </span>
                                <div class="flex items-center justify-between text-[14px] leading-none mt-1">
                                    <span class="text-[#9C9D9E] line-through">{{ $item['orig'] }}</span>
                                    <span class="text-[#FF932E] font-medium">{{ $item['sold'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
            </div>

            <!-- Right Arrow Button -->
            <button @click="scrollRight()"
                class="hidden sm:flex absolute right-0 translate-x-1/2 top-1/2 -translate-y-1/2 z-20 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] items-center justify-center shadow-md transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-right text-base"></i>
            </button>
        </div>
    </div>
</section>