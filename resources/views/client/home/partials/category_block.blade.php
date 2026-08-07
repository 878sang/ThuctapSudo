@props([
    'title' => 'Danh mục sản phẩm',
    'subtitle' => '',
    'leftImg' => null,
    'categoryId' => null,
    'products' => []
])

@php
    $viewMoreUrl = $categoryId ? route('products.showClient', ['category' => $categoryId]) : route('products.showClient');
@endphp

<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Frame 33915: Outer Container -->
    <div class="bg-white rounded-[5px] p-5 shadow-xs border border-gray-200 flex flex-col lg:flex-row items-stretch overflow-hidden">

        <!-- Left Banner Card: Group 33906 / Rectangle 192 -->
        <div class="w-full lg:w-[254px] shrink-0 bg-[#D9E4FF] rounded-l-[5px] p-5 flex flex-col justify-between relative min-h-[397px]">
            <!-- Product Image -->
            <div class="flex-1 flex items-center justify-center pt-2 pb-4">
                <img src="{{ $leftImg ? asset($leftImg) : asset('storage/images/home_anh_1.png') }}"
                    onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80'"
                    alt="{{ $title }}"
                    class="w-[150px] h-[210px] object-contain">
            </div>

            <!-- Title & View More Button -->
            <div class="mt-auto">
                <h4 class="font-bold text-[18px] leading-[21px] text-[#22343E] mb-[15px]">
                    {{ $title }}<br>
                </h4>
                <a href="{{ $viewMoreUrl }}"
                    class="inline-flex items-center justify-center px-[15px] py-[10px] gap-[10px] bg-[#3C82EA] hover:bg-blue-600 text-white rounded-[5px] transition-colors">
                    <span class="font-normal text-[14px] leading-[16px]">Xem thêm</span>
                </a>
            </div>
        </div>

        <!-- Right Product Cards Grid: Group 33915 (5 Cards) -->
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 border border-l-0 border-[#D2D2D2] divide-y sm:divide-y-0 sm:divide-x divide-[#D2D2D2]">
            @php
                $items = [];
                if (is_iterable($products) && count($products) > 0) {
                    foreach($products->take(5) as $p) {
                        $sPrice = $p->sale_price ?? $p->price;
                        $oPrice = $p->price;
                        $hasSale = $p->sale_price && $p->sale_price < $p->price && $p->price > 0;
                        $discountPct = $hasSale ? '-' . round((($p->price - $p->sale_price) / $p->price) * 100) . '%' : null;

                        $specs = [];
                        if ($p->relationLoaded('specifications') && $p->specifications && $p->specifications->count() > 0) {
                            foreach ($p->specifications->take(4) as $spec) {
                                $val = $spec->pivot->value ?? '';
                                if ($val !== '') {
                                    $specs[] = $spec->name . ': ' . $val;
                                }
                            }
                        }

                        $ratingAvg = (float) ($p->reviews_avg_rating ?? 5.0);
                        $reviewsCount = (int) ($p->reviews_count ?? 0);

                        $items[] = [
                            'name' => $p->name,
                            'brand' => $p->brand->name ?? '',
                            'price' => number_format($sPrice, 0, ',', '.') . ' đ',
                            'orig_price' => $hasSale ? number_format($oPrice, 0, ',', '.') . ' đ' : null,
                            'discount' => $discountPct,
                            'reviews' => $reviewsCount,
                            'rating' => round($ratingAvg),
                            'img' => $p->thumbnail_url ?? asset('storage/images/cambien.png'),
                            'url' => route('products.detailClient', $p->slug ?? $p->id),
                            'specs' => $specs,
                        ];
                    }
                }
            @endphp

            @foreach($items as $item)
                <!-- Card Item -->
                <div class="bg-white p-4 flex flex-col justify-between hover:shadow-md transition-shadow group relative min-h-[397px]">
                    <div>
                        <!-- Product Image -->
                        <a href="{{ $item['url'] }}" class="block my-2 h-[156px] flex items-center justify-center">
                            <img src="{{ $item['img'] }}"
                                onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=300&q=80'"
                                alt="{{ $item['name'] }}"
                                class="max-h-[156px] max-w-[154px] object-contain rounded-[5px] group-hover:scale-105 transition-transform duration-300">
                        </a>

                        <!-- Product Title -->
                        <a href="{{ $item['url'] }}"
                            class="font-bold text-[14px] leading-[20px] text-[#22343E] line-clamp-2 mb-3 hover:text-[#3C82EA] min-h-[38px] block">
                            {{ $item['name'] }}
                        </a>

                        <!-- Specs List from Database -->
                        @if(!empty($item['specs']))
                            <ul class="font-normal text-[12px] leading-[18px] text-[#494849] space-y-1.5 mb-4">
                                @foreach($item['specs'] as $specStr)
                                    <li class="flex items-center gap-2">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                                            <g clip-path="url(#clip0_271_254)">
                                                <path d="M5.97073 0C2.69268 0 0 2.69268 0 6.02927C0 9.36585 2.69268 12 6.02927 12C9.36585 12 12 9.30732 12 6.02927C12 2.69268 9.30732 0.0585366 6.02927 0.0585366L5.97073 0ZM8.42927 5.38537L6.0878 9.6C6.0878 9.65854 5.97073 9.71707 5.85366 9.71707H5.79512C5.79512 9.71707 5.61951 9.6 5.61951 9.48293L5.73659 6.96585H3.6878C3.6878 6.96585 3.5122 6.96585 3.45366 6.84878C3.45366 6.79024 3.45366 6.67317 3.45366 6.61463L5.79512 2.34146C5.79512 2.34146 5.97073 2.16585 6.0878 2.22439C6.20488 2.22439 6.26341 2.34146 6.26341 2.45854L6.14634 4.97561H8.19512C8.19512 4.97561 8.37073 4.97561 8.42927 5.09268C8.42927 5.15122 8.42927 5.26829 8.42927 5.32683V5.38537Z" fill="#3C82EA" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_271_254">
                                                    <rect width="12" height="12" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <span class="truncate">{{ $specStr }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Price & Rating Section -->
                    <div>
                        <!-- Price & Discount Badge Row -->
                        <div class="flex items-start justify-between gap-1">
                            <div>
                                <span class="font-bold text-[16px] leading-[20px] text-[#F30000] block">
                                    {{ $item['price'] }}
                                </span>
                                @if($item['orig_price'])
                                    <span class="font-normal text-[14px] leading-[20px] text-[#9C9D9E] line-through block mt-0.5">
                                        {{ $item['orig_price'] }}
                                    </span>
                                @endif
                            </div>

                            @if($item['discount'])
                                <div class="bg-[#FFEFDF] rounded-[5px] px-[8px] py-[5px] flex items-center justify-center shrink-0">
                                    <span class="font-normal text-[12px] leading-[20px] text-[#EB7507]">
                                        {{ $item['discount'] }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Star Rating & Review Count Row -->
                        <div class="flex items-center gap-1.5 mt-2">
                            <div class="flex items-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star text-[14px] {{ $i <= ($item['rating'] ?? 5) ? 'text-[#F5BC00]' : 'text-[#E6E6E6]' }}"></i>
                                @endfor
                            </div>
                            <span class="font-normal text-[12px] leading-[20px] text-[#747474]">
                                {{ $item['reviews'] }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>