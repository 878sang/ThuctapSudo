<section class="max-w-[1440px] mx-auto px-4 py-3">
    <div class="bg-white rounded-[10px] p-6 shadow-sm border border-gray-100">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-gray-100 gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-[8px] bg-8 text-7 flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-2 uppercase tracking-tight">BÀI VIẾT & CHUYÊN MÔN KỸ THUẬT</h3>
                    <p class="text-sm text-gray-500">Giải pháp tự động hóa, tài liệu hướng dẫn & đào tạo nghề</p>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                <button class="px-4 py-1.5 bg-7 text-white text-sm font-bold rounded-full shadow-2xs">
                    Tất cả
                </button>
                <button class="px-4 py-1.5 bg-gray-50 hover:bg-8 text-3 hover:text-7 text-sm font-semibold rounded-full border border-gray-100 transition-colors">
                    Giải pháp tự động hóa
                </button>
                <button class="px-4 py-1.5 bg-gray-50 hover:bg-8 text-3 hover:text-7 text-sm font-semibold rounded-full border border-gray-100 transition-colors">
                    Đào tạo nghề
                </button>
                <button class="px-4 py-1.5 bg-gray-50 hover:bg-8 text-3 hover:text-7 text-sm font-semibold rounded-full border border-gray-100 transition-colors">
                    Tài liệu kỹ thuật
                </button>
            </div>
        </div>

        <!-- News Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $articles = [
                    [
                        'title' => 'Hướng Dẫn Cài Đặt Biến Tần Schneider ATV310 Chi Tiết Từ A-Z',
                        'desc' => 'Tổng hợp tài liệu và các bước cài đặt thông số cơ bản cho biến tần ATV310...',
                        'category' => 'Tài Liệu Kỹ Thuật',
                        'date' => '02/08/2026',
                        'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=400&q=80'
                    ],
                    [
                        'title' => 'Giải Pháp Tiết Kiệm Năng Lượng Cho Hệ Thống Bơm Quạt Nhà Máy',
                        'desc' => 'Ứng dụng biến tần Siemens G120XA giúp giảm 30-40% chi phí điện năng vận hành...',
                        'category' => 'Giải Pháp',
                        'date' => '30/07/2026',
                        'img' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=400&q=80'
                    ],
                    [
                        'title' => 'Khóa Đào Tạo Lập Trình PLC Siemens S7-1200 Cơ Bản Đến Nâng Cao',
                        'desc' => 'Lịch khai giảng khóa học tự động hóa thực hành trực tiếp trên tủ điện thật...',
                        'category' => 'Đào Tạo',
                        'date' => '28/07/2026',
                        'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=400&q=80'
                    ],
                    [
                        'title' => 'Phân Loại Và Cách Chọn Aptomat MCB, MCCB Chuẩn Xác Cho Tủ Điện',
                        'desc' => 'Bảng tra cứu dòng cắt 6kA, 10kA, 18kA và dòng định mức phù hợp cho mọi công trình...',
                        'category' => 'Kỹ Thuật',
                        'date' => '25/07/2026',
                        'img' => 'https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=400&q=80'
                    ],
                    [
                        'title' => 'Nguyên Lý Hoạt Động & Ứng Dụng Của Cảm Biến Tiệm Cận Kháng Dung',
                        'desc' => 'So sánh sự khác biệt giữa cảm biến quang, cảm biến tiệm cận điện cảm và điện dung...',
                        'category' => 'Cảm Biến',
                        'date' => '22/07/2026',
                        'img' => 'https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=400&q=80'
                    ],
                    [
                        'title' => 'Quy Trình Bảo Trì Định Kỳ Tủ Điện Hạ Thế Công Nghiệp Đúng Chuẩn',
                        'desc' => 'Các hạng mục kiểm tra siết lực, vệ sinh và đo điện trở cách điện định kỳ...',
                        'category' => 'Bảo Trì',
                        'date' => '18/07/2026',
                        'img' => 'https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0?auto=format&fit=crop&w=400&q=80'
                    ],
                ];
            @endphp

            @foreach($articles as $art)
                <div class="bg-white rounded-[10px] overflow-hidden border border-gray-50 shadow-2xs hover:shadow-md transition-all flex flex-col group">
                    <a href="#" class="block aspect-video overflow-hidden relative bg-gray-100">
                        <img src="{{ $art['img'] }}" alt="{{ $art['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-2.5 left-2.5 bg-7 text-white text-xs font-bold px-2.5 py-1 rounded shadow-2xs">
                            {{ $art['category'] }}
                        </span>
                    </a>

                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs text-gray-400 block mb-1.5">
                                <i class="fa-regular fa-calendar-days mr-1"></i>{{ $art['date'] }}
                            </span>
                            <a href="#" class="text-sm font-bold text-5 hover:text-7 line-clamp-2 leading-snug mb-1.5">
                                {{ $art['title'] }}
                            </a>
                            <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                {{ $art['desc'] }}
                            </p>
                        </div>

                        <div class="pt-3 mt-3 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-xs font-bold text-7 group-hover:translate-x-1 transition-transform inline-flex items-center gap-1.5">
                                <span>Đọc tiếp</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
