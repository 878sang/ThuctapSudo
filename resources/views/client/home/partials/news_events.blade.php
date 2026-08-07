<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Outer Container: Group 33949 / Rectangle 212 -->
    <div class="bg-white rounded-[5px] p-5 shadow-xs border border-gray-200">
        
        <!-- Header Row: Group 33893 -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <!-- Title: TIN TỨC & SỰ KIỆN -->
            <h3 class="italic font-bold text-[22px] leading-[26px] text-[#22343E] uppercase tracking-tight">
                Tin tức & sự kiện
            </h3>

            <!-- Filter Pills / Tabs: Group 33892 -->
            <div class="flex items-center gap-2.5 overflow-x-auto hide-scrollbar">
                <!-- Frame 18 (Active Pill) -->
                <button class="px-[15px] py-[10px] bg-[#3C82EA] text-white font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap shadow-2xs">
                    Hoạt động công ty
                </button>

                <!-- Frame 363 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Tin tức tự động hóa
                </button>

                <!-- Frame 364 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Khuyến mại
                </button>

                <!-- Frame 365 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Sự kiện & hoạt động
                </button>
            </div>
        </div>

        <!-- Carousel Container with Navigation Arrows: Group 346 & Group 78 -->
        <div class="relative">
            <!-- Left Arrow Button (Group 76) - 50% nằm đè viền ô bài đầu tiên -->
            <button type="button"
                    class="hidden sm:flex absolute left-0 -translate-x-1/2 top-1/2 -translate-y-1/2 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] items-center justify-center z-10 shadow-md transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-left text-base"></i>
            </button>

            <!-- 4 News Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @php
                    $newsList = [
                        [
                            'category' => 'Tin hoạt động công ty',
                            'title' => 'Hợp Long trở thành nhà phân phối chính thức của thương hiệu nhà thông minh Aqara',
                            'desc' => 'Hợp Long chính thức trở thành nhà phân phối chính thức thương hiệu Aqara, giải pháp nhà thông minh chất lượng và đáng tin cậy. Hợp tác này là cơ hội để bùng nổ hơn thế mạnh của thương hiệu, cũng như đ...',
                            'img' => asset('storage/images/bn1.jpg')
                        ],
                        [
                            'category' => 'Tin hoạt động công ty',
                            'title' => 'Hợp Long trở thành nhà phân phối chính thức của thương hiệu nhà thông minh Aqara',
                            'desc' => 'Hợp Long chính thức trở thành nhà phân phối chính thức thương hiệu Aqara, giải pháp nhà thông minh chất lượng và đáng tin cậy. Hợp tác này là cơ hội để bùng nổ hơn thế mạnh của thương hiệu, cũng như đ...',
                            'img' => asset('storage/images/bn2.jpg')
                        ],
                        [
                            'category' => 'Tin hoạt động công ty',
                            'title' => 'Hợp Long trở thành nhà phân phối chính thức của thương hiệu nhà thông minh Aqara',
                            'desc' => 'Hợp Long chính thức trở thành nhà phân phối chính thức thương hiệu Aqara, giải pháp nhà thông minh chất lượng và đáng tin cậy. Hợp tác này là cơ hội để bùng nổ hơn thế mạnh của thương hiệu, cũng như đ...',
                            'img' => asset('storage/images/bn1.jpg')
                        ],
                        [
                            'category' => 'Tin hoạt động công ty',
                            'title' => 'Hợp Long trở thành nhà phân phối chính thức của thương hiệu nhà thông minh Aqara',
                            'desc' => 'Hợp Long chính thức trở thành nhà phân phối chính thức thương hiệu Aqara, giải pháp nhà thông minh chất lượng và đáng tin cậy. Hợp tác này là cơ hội để bùng nổ hơn thế mạnh của thương hiệu, cũng như đ...',
                            'img' => asset('storage/images/bn2.jpg')
                        ],
                    ];
                @endphp

                @foreach($newsList as $news)
                    <!-- News Card (Group 342 / Rectangle 210): width 335px, height 348px, border #DBD9D9, rounded 5px -->
                    <div class="bg-white border border-[#DBD9D9] rounded-[5px] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow group min-h-[348px]">
                        <div>
                            <!-- Image Thumbnail (Group 58 / Rectangle 192): height 191px, rounded-t 5px -->
                            <a href="#" class="block h-[191px] overflow-hidden bg-gray-100 border-b border-[#22343E]/20 relative">
                                <img src="{{ $news['img'] }}"
                                     onerror="this.src='https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=400&q=80'"
                                     alt="{{ $news['title'] }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </a>

                            <div class="p-4">
                                <!-- Category Badge (Frame 18): bg #DDECFF, text #006DF0 -->
                                <span class="inline-block px-3 py-1 bg-[#DDECFF] text-[#006DF0] font-normal text-[14px] leading-[16px] rounded-[5px] mb-2.5">
                                    {{ $news['category'] }}
                                </span>

                                <!-- Title: color #22343E, font-bold 14px, line-height 16px -->
                                <a href="#" class="font-bold text-[14px] leading-[16px] text-[#22343E] line-clamp-2 mb-2 hover:text-[#006DF0] transition-colors block">
                                    {{ $news['title'] }}
                                </a>

                                <!-- Description: color #747474, font-normal 14px, line-height 16px -->
                                <p class="font-normal text-[14px] leading-[16px] text-[#747474] line-clamp-2">
                                    {{ $news['desc'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Arrow Button (Group 77) - 50% nằm đè viền ô bài cuối cùng -->
            <button type="button"
                    class="hidden sm:flex absolute right-0 translate-x-1/2 top-1/2 -translate-y-1/2 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] items-center justify-center z-10 shadow-md transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-right text-base"></i>
            </button>
        </div>

        <!-- Frame 25: Xem thêm button (width: 264px, height: 46px, bg: #006DF0, rounded: 5px) -->
        <div class="flex justify-center pt-6">
            <a href="#"
               class="inline-flex items-center justify-center w-[264px] h-[46px] bg-[#006DF0] hover:bg-blue-700 text-white font-normal text-[14px] leading-[16px] rounded-[5px] transition-colors shadow-2xs">
                Xem thêm
            </a>
        </div>

    </div>
</section>
