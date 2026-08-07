<section id="consultation" class="w-full relative pt-28 pb-12 mt-16 mb-16 overflow-visible">
    <!-- Outer Blue Gradient Banner Bar (Rectangle 200) -->
    <div class="w-full bg-gradient-to-r from-[#006DF0] to-[#003F8A] h-auto lg:h-[336px] relative flex items-center">

        <div class="max-w-[1440px] w-full mx-auto px-4 relative h-full flex flex-col lg:flex-row items-center justify-between">

            <!-- Left Person Image (Linh.png / 32 1) - Overhangs top of blue background only, flush at bottom -->
            <div class="lg:w-[428px] shrink-0 relative lg:absolute lg:left-[40px] lg:bottom-0 z-20 flex justify-center pt-4 lg:pt-0">
                <img src="{{ asset('storage/images/Linh.png') }}"
                    onerror="this.src='https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=428&q=80'"
                    alt="Tư vấn Hợp Long"
                    class="w-[320px] lg:w-[428px] h-auto lg:h-[484px] object-contain object-bottom drop-shadow-xl">
            </div>

            <!-- Center Content: Group 239 & Group 238 & Frame 18 -->
            <div class="lg:ml-[440px] max-w-[504px] text-white py-8 lg:py-0 z-10 text-center lg:text-left">
                <!-- Title: Nhà phân phối chính hãng -->
                <h3 class="font-bold text-[22px] leading-[26px] text-white mb-3">
                    Nhà phân phối chính hãng
                </h3>

                <!-- Subtitle Description Text -->
                <p class="font-normal text-[14px] leading-[20px] text-white opacity-95 mb-6">
                    Hợp Long là nhà cung cấp thiết bị, giải pháp tự động hóa và tích hợp robot công nghiệp hàng đầu tại Việt Nam. Chúng tôi có hơn 200.000 sản phẩm được chỉ định là nhà phân phối của các thương hiệu: Schneider, Autonics, Omron, Hanyoung, Patlite, LS, Delta, Siemens, Idec,...
                </p>

                <!-- Button (Frame 18): Tìm hiểu thêm -->
                <a href="#"
                    class="inline-flex items-center justify-center px-[25px] py-[15px] bg-[#FF932E] hover:bg-amber-600 text-white rounded-[5px] font-normal text-[16px] leading-[19px] transition-colors shadow-sm">
                    Tìm hiểu thêm
                </a>
            </div>

            <!-- Right Form Card (Group 245 & Rectangle 209) -->
            <!-- Width: 467px, rounded-[20px], bg-white, shadow-2xl -->
            <div class="w-full lg:w-[467px] bg-white rounded-[20px] p-6 lg:p-[30px] shadow-[0px_4px_40px_rgba(9,97,202,0.15)] relative z-20 my-6 lg:my-0">

                <!-- Form Header: Group 243 -->
                <div class="mb-5">
                    <h4 class="font-bold text-[22px] leading-[26px] text-[#22343E] mb-1.5">
                        Yêu cầu gửi báo giá
                    </h4>
                    <p class="font-normal text-[14px] leading-[16px] text-[#9C9D9E]">
                        Chúng tôi sẽ liên hệ với bạn nhanh nhất, Xin cảm ơn
                    </p>
                </div>

                <!-- Form Inputs -->
                <form action="#" method="POST" class="space-y-3.5">
                    @csrf

                    <!-- Input 1: Số điện thoại (Frame 19) -->
                    <div class="relative">
                        <input type="tel"
                            name="phone"
                            required
                            placeholder="Số điện thoại"
                            class="w-full h-[46px] px-5 py-3 border border-[#B8B8B8] rounded-[5px] text-[14px] text-[#22343E] placeholder-[#747474] focus:outline-none focus:border-[#006DF0] transition-colors">
                    </div>

                    <!-- Input 2: Email (Frame 26) -->
                    <div class="relative">
                        <input type="email"
                            name="email"
                            placeholder="Email"
                            class="w-full h-[46px] px-5 py-3 border border-[#B8B8B8] rounded-[5px] text-[14px] text-[#22343E] placeholder-[#747474] focus:outline-none focus:border-[#006DF0] transition-colors">
                    </div>

                    <!-- Input 3 & 4 Row: Tên, mã sản phẩm (Frame 27) + Số lượng (Frame 22) -->
                    <div class="flex items-center gap-2.5">
                        <input type="text"
                            name="product_code[]"
                            placeholder="Tên, mã sản phẩm"
                            class="flex-1 h-[46px] px-5 py-3 border border-[#B8B8B8] rounded-[5px] text-[14px] text-[#22343E] placeholder-[#747474] focus:outline-none focus:border-[#006DF0] transition-colors">

                        <input type="number"
                            name="quantity[]"
                            placeholder="Số lượng"
                            min="1"
                            class="w-[86px] h-[46px] px-3 py-3 border border-[#B8B8B8] rounded-[5px] text-[14px] text-[#22343E] placeholder-[#747474] focus:outline-none focus:border-[#006DF0] transition-colors text-center">
                    </div>

                    <!-- Dashed Button: Thêm sản phẩm + (Frame 23) -->
                    <button type="button"
                        class="w-full h-[47px] border border-dashed border-[#B8B8B8] rounded-[5px] flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors">
                        <span class="font-normal text-[14px] text-[#747474]">Thêm sản phẩm</span>
                        <span class="font-normal text-[20px] leading-[23px] text-[#22343E]">+</span>
                    </button>

                    <!-- File CSV Upload Row (Group 241 & Frame 24) -->
                    <div class="flex items-center gap-3 pt-1">
                        <label class="h-[46px] px-4 bg-[#F9F9F9] border border-[#B8B8B8] rounded-[5px] flex items-center justify-center cursor-pointer hover:bg-gray-100 transition-colors shrink-0">
                            <span class="font-normal text-[14px] text-[#747474]">Chọn tệp</span>
                            <input type="file" accept=".csv,.xlsx,.xls" class="hidden">
                        </label>
                        <span class="italic font-normal text-[14px] text-[#747474]">
                            Nhập mã hàng từ file .csv
                        </span>
                    </div>

                    <!-- Submit Button: Gửi yêu cầu (Frame 25) -->
                    <button type="submit"
                        class="w-full h-[46px] bg-[#006DF0] hover:bg-blue-700 text-white font-normal text-[14px] leading-[16px] rounded-[5px] flex items-center justify-center transition-colors shadow-sm mt-2">
                        Gửi yêu cầu
                    </button>
                </form>

            </div>

        </div>

    </div>
</section>