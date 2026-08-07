<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Outer Card Container: Group 376 / Rectangle 195 -->
    <div class="bg-white rounded-[5px] p-5 shadow-xs border border-gray-200">
        
        <!-- Header Row: Group 372 -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <!-- Title: PHỤ KIỆN CHÍNH HÃNG THEO NGHỀ -->
            <h3 class="italic font-bold text-[22px] leading-[26px] text-[#22343E] uppercase tracking-tight">
                Phụ kiện chính hãng theo nghề
            </h3>

            <!-- Group 371: Filter Pills -->
            <div class="flex items-center gap-2.5 overflow-x-auto hide-scrollbar">
                <!-- Frame 18 (Active Pill) -->
                <button class="px-[15px] py-[10px] bg-[#3C82EA] text-white font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap shadow-2xs">
                    Phụ kiện tủ điện
                </button>

                <!-- Frame 363 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Phụ kiện nhà máy
                </button>

                <!-- Frame 364 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Phụ kiện robot
                </button>

                <!-- Frame 365 -->
                <button class="px-[15px] py-[10px] bg-[#F5F5F5] border border-[#F5F5F5] text-[#202F36] hover:bg-gray-200 font-normal text-[14px] leading-[16px] rounded-full whitespace-nowrap transition-colors">
                    Phụ kiện đo lường
                </button>
            </div>
        </div>

        <!-- Group 375: Product Cards Grid (2 rows x 5 columns = 10 cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5 mb-6">
            @php
                $accessories = [
                    [
                        'name' => 'Vỏ cầu chì & Ruột cầu chì',
                        'desc' => 'Cầu chì (Fuse) còn gọi là cầu chảy, mắc nối tiếp với mạch điện cần bảo vệ. Có chức năng nóng chảy và cắt mạch điện khi có dòng điện lớn đi qua.',
                        'img' => asset('storage/images/chitiet1.jpg')
                    ],
                    [
                        'name' => 'Điện trở sấy tủ điện',
                        'desc' => 'Điện trở sấy nằm trong máy điện sấy và sử dụng để đo dòng điện đi qua cho máy sấy tủ điện. Thiết bị này sẽ được sử dụng tùy thuộc vào mục đích sử dụng...',
                        'img' => asset('storage/images/home_anh_1.png')
                    ],
                    [
                        'name' => 'Cầu đấu khối',
                        'desc' => 'Cầu đấu khối tập hợp các cầu đấu tạo thành một khối, có sự cách điện giữa các cầu đấu với nhau, thiết kế chắc chắn có thể gá trực tiếp vào tủ.',
                        'img' => asset('storage/images/cambien.png')
                    ],
                    [
                        'name' => 'Điện trở sấy tủ điện',
                        'desc' => 'Điện trở sấy nằm trong máy điện sấy và sử dụng để đo dòng điện đi qua cho máy sấy tủ điện. Thiết bị này sẽ được sử dụng tùy thuộc vào mục đích sử dụng...',
                        'img' => asset('storage/images/home_anh_1.png')
                    ],
                    [
                        'name' => 'Cầu đấu khối',
                        'desc' => 'Cầu đấu khối tập hợp các cầu đấu tạo thành một khối, có sự cách điện giữa các cầu đấu với nhau, thiết kế chắc chắn có thể gá trực tiếp vào tủ.',
                        'img' => asset('storage/images/cambien.png')
                    ],
                    [
                        'name' => 'Vỏ cầu chì & Ruột cầu chì',
                        'desc' => 'Cầu chì (Fuse) còn gọi là cầu chảy, mắc nối tiếp với mạch điện cần bảo vệ. Có chức năng nóng chảy và cắt mạch điện khi có dòng điện lớn đi qua.',
                        'img' => asset('storage/images/chitiet1.jpg')
                    ],
                    [
                        'name' => 'Điện trở sấy tủ điện',
                        'desc' => 'Điện trở sấy nằm trong máy điện sấy và sử dụng để đo dòng điện đi qua cho máy sấy tủ điện. Thiết bị này sẽ được sử dụng tùy thuộc vào mục đích sử dụng...',
                        'img' => asset('storage/images/home_anh_1.png')
                    ],
                    [
                        'name' => 'Cầu đấu khối',
                        'desc' => 'Cầu đấu khối tập hợp các cầu đấu tạo thành một khối, có sự cách điện giữa các cầu đấu với nhau, thiết kế chắc chắn có thể gá trực tiếp vào tủ.',
                        'img' => asset('storage/images/cambien.png')
                    ],
                    [
                        'name' => 'Điện trở sấy tủ điện',
                        'desc' => 'Điện trở sấy nằm trong máy điện sấy và sử dụng để đo dòng điện đi qua cho máy sấy tủ điện. Thiết bị này sẽ được sử dụng tùy thuộc vào mục đích sử dụng...',
                        'img' => asset('storage/images/home_anh_1.png')
                    ],
                    [
                        'name' => 'Cầu đấu khối',
                        'desc' => 'Cầu đấu khối tập hợp các cầu đấu tạo thành một khối, có sự cách điện giữa các cầu đấu với nhau, thiết kế chắc chắn có thể gá trực tiếp vào tủ.',
                        'img' => asset('storage/images/cambien.png')
                    ],
                ];
            @endphp

            @foreach($accessories as $acc)
                <!-- Card Item (Group 367 / Rectangle 194): width 264px, height 107px, border #CDCDCD, rounded 5px -->
                <div class="bg-white border border-[#CDCDCD] rounded-[5px] p-2.5 flex items-center gap-3 hover:shadow-md transition-shadow min-h-[107px] group">
                    <!-- Left Thumbnail (Rectangle 192 / Group 58) -->
                    <div class="w-[86px] h-[88px] shrink-0 bg-gray-50 rounded-[5px] overflow-hidden flex items-center justify-center p-1 border border-gray-100">
                        <img src="{{ $acc['img'] }}"
                             onerror="this.src='https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=100&q=80'"
                             alt="{{ $acc['name'] }}"
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <!-- Right Info (Group 365) -->
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-[16px] leading-[19px] text-[#22343E] line-clamp-1 mb-1 group-hover:text-[#3C82EA] transition-colors">
                            {{ $acc['name'] }}
                        </h4>
                        <p class="font-normal text-[14px] leading-[16px] text-[#747474] line-clamp-2">
                            {{ $acc['desc'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Frame 25: Xem thêm button -->
        <div class="flex justify-center pt-2">
            <a href="{{ route('products.showClient') }}"
               class="inline-flex items-center justify-center w-[206px] h-[46px] bg-[#006DF0] hover:bg-blue-700 text-white font-normal text-[14px] leading-[16px] rounded-[5px] transition-colors shadow-2xs">
                Xem thêm
            </a>
        </div>

    </div>
</section>
