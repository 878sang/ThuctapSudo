<section id="consultation" class="max-w-[1440px] mx-auto px-4 py-3">
    <div class="bg-gradient-to-r from-[#004BB7] via-7 to-[#0095FF] rounded-[10px] shadow-sm overflow-hidden text-white border border-blue-400/20">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center">

            <!-- Left Info & Banner Column -->
            <div class="lg:col-span-6 p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10 max-w-lg">
                    <span class="bg-white/20 backdrop-blur-md text-amber-300 text-sm font-bold px-4 py-1.5 rounded-full uppercase tracking-wider border border-white/20 inline-block mb-4">
                        <i class="fa-solid fa-headset mr-1.5"></i> Tư Vấn Kỹ Thuật 24/7
                    </span>

                    <h2 class="text-2xl lg:text-[28px] font-extrabold text-white leading-tight mb-4">
                        Mua Hàng Giá Sỉ / Dự Án Số Lượng Lớn?
                    </h2>

                    <p class="text-sm lg:text-base text-blue-100 leading-relaxed mb-7">
                        Đăng ký thông tin ngay hôm nay để nhận báo giá chi tiết với chiết khấu tốt nhất thị trường cùng tư vấn giải pháp từ đội ngũ kỹ sư chuyên nghiệp trong <strong class="text-amber-300">5 phút</strong>.
                    </p>

                    <div class="grid grid-cols-2 gap-5 pt-5 border-t border-white/20">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-amber-300 font-bold shrink-0">
                                <i class="fa-solid fa-percent text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-white">Chiết Khấu Tốt Nhất</h4>
                                <p class="text-xs text-blue-100 mt-0.5">Lên đến 45% cho dự án</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-amber-300 font-bold shrink-0">
                                <i class="fa-solid fa-truck-fast text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-white">Giao Hàng Toàn Quốc</h4>
                                <p class="text-xs text-blue-100 mt-0.5">Miễn phí nội thành</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-amber-300 font-bold shrink-0">
                                <i class="fa-solid fa-shield-halved text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-white">Bảo Hành Chính Hãng</h4>
                                <p class="text-xs text-blue-100 mt-0.5">Đổi trả trong 7 ngày</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-amber-300 font-bold shrink-0">
                                <i class="fa-solid fa-file-invoice text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-white">Hóa Đơn VAT</h4>
                                <p class="text-xs text-blue-100 mt-0.5">Xuất đầy đủ CO/CQ</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Background Graphic Element -->
                <div class="absolute -right-10 -bottom-10 opacity-15 pointer-events-none">
                    <i class="fa-solid fa-user-gear text-[200px]"></i>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="lg:col-span-6 p-8 lg:p-10 bg-white text-5">
                <div class="max-w-md mx-auto" x-data="{ submitted: false }">
                    <div class="mb-5 text-center lg:text-left">
                        <h3 class="text-lg font-extrabold text-2 uppercase tracking-tight">NHẬN BÁO GIÁ TRỰC TIẾP</h3>
                        <p class="text-sm text-gray-500 mt-1">Vui lòng điền thông tin bên dưới, chúng tôi sẽ liên hệ lại ngay.</p>
                    </div>

                    <template x-if="submitted">
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-[8px] p-5 text-center my-4">
                            <i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2 block"></i>
                            <h4 class="font-bold text-base">Gửi Yêu Cầu Thành Công!</h4>
                            <p class="text-sm text-emerald-600 mt-1.5">Kỹ sư của Hoplong sẽ liên hệ hỗ trợ bạn trong 5 phút.</p>
                        </div>
                    </template>

                    <form x-show="!submitted" @submit.prevent="submitted = true" class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-2 mb-1.5">Họ và tên *</label>
                            <input type="text" required placeholder="Nhập họ và tên của bạn"
                                   class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-[5px] focus:outline-none focus:border-7 focus:ring-1 focus:ring-7 transition-all bg-gray-50/50">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-2 mb-1.5">Số điện thoại *</label>
                                <input type="tel" required placeholder="0901 234 567"
                                       class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-[5px] focus:outline-none focus:border-7 focus:ring-1 focus:ring-7 transition-all bg-gray-50/50">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-2 mb-1.5">Email liên hệ</label>
                                <input type="email" placeholder="example@domain.com"
                                       class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-[5px] focus:outline-none focus:border-7 focus:ring-1 focus:ring-7 transition-all bg-gray-50/50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-2 mb-1.5">Danh mục / Sản phẩm quan tâm</label>
                            <select class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-[5px] focus:outline-none focus:border-7 focus:ring-1 focus:ring-7 transition-all bg-gray-50/50 text-5">
                                <option value="">-- Chọn nhóm sản phẩm --</option>
                                <option value="dong-cat">Thiết bị đóng cắt (Aptomat, MCB, MCCB)</option>
                                <option value="dieu-khien">Thiết bị điều khiển (Biến tần, PLC, HMI)</option>
                                <option value="cam-bien">Cảm biến công nghiệp</option>
                                <option value="phich-cam">Phích cắm & Ổ cắm công nghiệp</option>
                                <option value="cap-dien">Cáp điện & Phụ kiện tủ điện</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-2 mb-1.5">Ghi chú chi tiết / Số lượng</label>
                            <textarea rows="3" placeholder="Nhập mã sản phẩm hoặc yêu cầu kỹ thuật cụ thể..."
                                      class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-[5px] focus:outline-none focus:border-7 focus:ring-1 focus:ring-7 transition-all bg-gray-50/50"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full bg-7 hover:bg-blue-600 text-white font-extrabold text-sm py-3 px-4 rounded-[5px] shadow-sm transition-all flex items-center justify-center gap-2 group">
                            <span>GỬI YÊU CẦU BÁO GIÁ</span>
                            <i class="fa-solid fa-paper-plane text-sm group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
