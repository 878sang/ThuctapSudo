<section class="max-w-[1440px] mx-auto px-4 py-3">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Banner 1: Siemens G120XA -->
        <div class="relative bg-gradient-to-r from-teal-900 via-emerald-800 to-slate-900 rounded-[10px] p-6 text-white shadow-sm overflow-hidden flex flex-col justify-between h-[140px] group border border-teal-500/20">
            <div class="relative z-10">
                <span class="bg-teal-500/30 text-teal-200 text-xs font-bold px-3 py-1 rounded border border-teal-400/30 uppercase tracking-wider">Siemens Industry</span>
                <h4 class="font-extrabold text-lg leading-snug mt-2 text-white group-hover:text-teal-300 transition-colors">SINAMICS G120XA</h4>
                <p class="text-sm text-teal-100/80">Chuyên dụng HVAC & Xử lý nước</p>
            </div>
            <div class="relative z-10 flex items-center justify-between">
                <span class="text-sm font-semibold text-teal-300">Chiết khấu cực tốt</span>
                <a href="{{ route('products.showClient') }}"
                   class="text-sm font-bold text-white bg-teal-600 hover:bg-teal-500 px-4 py-1.5 rounded-[5px] shadow transition-colors flex items-center gap-1.5">
                    <span>Xem Ngay</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-15 pointer-events-none group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-microchip text-8xl"></i>
            </div>
        </div>

        <!-- Banner 2: Schneider Electric -->
        <div class="relative bg-gradient-to-r from-emerald-900 via-teal-900 to-slate-900 rounded-[10px] p-6 text-white shadow-sm overflow-hidden flex flex-col justify-between h-[140px] group border border-emerald-500/20">
            <div class="relative z-10">
                <span class="bg-emerald-500/30 text-emerald-200 text-xs font-bold px-3 py-1 rounded border border-emerald-400/30 uppercase tracking-wider">Schneider Electric</span>
                <h4 class="font-extrabold text-lg leading-snug mt-2 text-white group-hover:text-emerald-300 transition-colors">EasyPact & TeSys Deca</h4>
                <p class="text-sm text-emerald-100/80">Thiết bị đóng cắt & điều khiển động cơ</p>
            </div>
            <div class="relative z-10 flex items-center justify-between">
                <span class="text-sm font-semibold text-emerald-300">Bảo hành 24 tháng</span>
                <a href="{{ route('products.showClient') }}"
                   class="text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-500 px-4 py-1.5 rounded-[5px] shadow transition-colors flex items-center gap-1.5">
                    <span>Khám Phá</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-15 pointer-events-none group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-bolt text-8xl"></i>
            </div>
        </div>

        <!-- Banner 3: Delta ME300 -->
        <div class="relative bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-[10px] p-6 text-white shadow-sm overflow-hidden flex flex-col justify-between h-[140px] group border border-blue-500/20">
            <div class="relative z-10">
                <span class="bg-blue-500/30 text-blue-200 text-xs font-bold px-3 py-1 rounded border border-blue-400/30 uppercase tracking-wider">Delta Automation</span>
                <h4 class="font-extrabold text-lg leading-snug mt-2 text-white group-hover:text-blue-300 transition-colors">DELTA ME300 Series</h4>
                <p class="text-sm text-blue-100/80">Biến tần nhỏ gọn, hiệu suất vượt trội</p>
            </div>
            <div class="relative z-10 flex items-center justify-between">
                <span class="text-sm font-semibold text-blue-300">Giá tốt nhất thị trường</span>
                <a href="{{ route('products.showClient') }}"
                   class="text-sm font-bold text-white bg-7 hover:bg-blue-500 px-4 py-1.5 rounded-[5px] shadow transition-colors flex items-center gap-1.5">
                    <span>Báo Giá</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-15 pointer-events-none group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-network-wired text-8xl"></i>
            </div>
        </div>
    </div>
</section>
