<section class="max-w-[1440px] mx-auto px-4 py-4">
    <div class="flex flex-col bg-white lg:flex-row gap-4 items-stretch">
        <!-- Left Sidebar: Category Menu (25%) -->
        <div class="w-full lg:w-[20%] bg-white rounded-xl p-4 flex flex-col justify-between relative">
            <div>
                <div class="pb-3 border-b border-gray-100 flex items-center gap-2.5">
                    <svg width="24" height="23" viewBox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.8757 0H15.7943C14.1906 0 12.8906 1.2575 12.8906 2.8087V7.72392C12.8906 9.27512 14.1906 10.5326 15.7943 10.5326H20.8757C22.4794 10.5326 23.7794 9.27512 23.7794 7.72392V2.8087C23.7794 1.2575 22.4794 0 20.8757 0Z" fill="#DDECFF" />
                        <path d="M20.9859 0.503174H15.6829C14.4277 0.503174 13.4102 1.48743 13.4102 2.70156V7.83113C13.4102 9.04527 14.4277 10.0295 15.6829 10.0295H20.9859C22.2411 10.0295 23.2586 9.04527 23.2586 7.83113V2.70156C23.2586 1.48743 22.2411 0.503174 20.9859 0.503174Z" stroke="#006DF0" />
                        <path d="M7.98511 0H2.90368C1.30002 0 0 1.2575 0 2.8087V7.72392C0 9.27512 1.30002 10.5326 2.90368 10.5326H7.98511C9.58877 10.5326 10.8888 9.27512 10.8888 7.72392V2.8087C10.8888 1.2575 9.58877 0 7.98511 0Z" fill="#DDECFF" />
                        <path d="M8.09529 0.503174H2.79226C1.53707 0.503174 0.519531 1.48743 0.519531 2.70156V7.83113C0.519531 9.04527 1.53707 10.0295 2.79226 10.0295H8.09529C9.35048 10.0295 10.368 9.04527 10.368 7.83113V2.70156C10.368 1.48743 9.35048 0.503174 8.09529 0.503174Z" stroke="#006DF0" />
                        <path d="M20.8757 12.4673H15.7943C14.1906 12.4673 12.8906 13.7248 12.8906 15.276V20.1912C12.8906 21.7424 14.1906 22.9999 15.7943 22.9999H20.8757C22.4794 22.9999 23.7794 21.7424 23.7794 20.1912V15.276C23.7794 13.7248 22.4794 12.4673 20.8757 12.4673Z" fill="#DDECFF" />
                        <path d="M20.9859 12.9705H15.6829C14.4277 12.9705 13.4102 13.9547 13.4102 15.1688V20.2984C13.4102 21.5126 14.4277 22.4968 15.6829 22.4968H20.9859C22.2411 22.4968 23.2586 21.5126 23.2586 20.2984V15.1688C23.2586 13.9547 22.2411 12.9705 20.9859 12.9705Z" stroke="#006DF0" />
                        <path d="M7.98511 12.4673H2.90368C1.30002 12.4673 0 13.7248 0 15.276V20.1912C0 21.7424 1.30002 22.9999 2.90368 22.9999H7.98511C9.58877 22.9999 10.8888 21.7424 10.8888 20.1912V15.276C10.8888 13.7248 9.58877 12.4673 7.98511 12.4673Z" fill="#DDECFF" />
                        <path d="M8.09529 12.9705H2.79226C1.53707 12.9705 0.519531 13.9547 0.519531 15.1688V20.2984C0.519531 21.5126 1.53707 22.4968 2.79226 22.4968H8.09529C9.35048 22.4968 10.368 21.5126 10.368 20.2984V15.1688C10.368 13.9547 9.35048 12.9705 8.09529 12.9705Z" stroke="#006DF0" />
                    </svg>
                    <span class="text-base font-bold text-7 tracking-wide">Danh mục sản phẩm</span>
                </div>

                <div class="relative mt-1.5 pr-2">
                    <div class="absolute right-0 top-1 bottom-1 w-[3px] bg-gray-100 rounded-full">
                        <div class="w-full h-10 bg-[#0066FF] rounded-full"></div>
                    </div>

                    <ul class="py-0.5 space-y-0.5">
                        @forelse($categories as $cat)
                        <li>
                            <a href="{{ route('products.showClient', ['category' => $cat->id]) }}"
                                class="flex items-center justify-between px-2 py-1.5 hover:bg-[#F0F7FF] text-[#767676] hover:text-[#0066FF] rounded-md transition-colors text-xs md:text-sm font-normal">
                                <span class="truncate pr-2">{{ $cat->name }}</span>
                                <!-- <span class="bg-[#D90000] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0">Giảm 25%</span> -->
                            </a>
                        </li>
                        @empty
                        <li class="py-3 text-center text-xs text-gray-400">
                            Chưa có danh mục
                        </li>
                        @endforelse

                        <li class="pt-1">
                            <a href="{{ route('categories.showClient') }}"
                                class="flex items-center justify-between px-2 py-1.5 text-[#0066FF] hover:underline text-xs md:text-sm font-semibold">
                                <span>Danh mục khác</span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-[#0066FF]"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[55%] py-4">
            <div class="h-full">
                <img src="{{ asset('storage/images/home-2.jpg') }}"
                    alt="Hero Banner" class="w-full h-full object-cover rounded-[5px]">
            </div>
        </div>

        <div class="w-full lg:w-[30%] py-4 pr-4">
            <div class="relative h-full min-h-[380px] lg:h-[410px] rounded-[5px] overflow-hidden shadow-sm group cursor-pointer">
                <!-- Certificate Background Graphic (Dùng object-position: 58% center để căn giữa nhóm giải thưởng) -->
                <img src="{{ asset('storage/images/home-1.png') }}"
                    alt="Certificates"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    style="object-position: 67% center;">

                <!-- Center Blue Play Button (Căn giữa nút Play ở tâm card) -->
                <div class="absolute inset-0 flex items-center justify-center z-10">
                    <div class="w-14 h-14 rounded-full bg-[#0066FF] text-white flex items-center justify-center shadow-lg shadow-blue-600/40 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-play text-xl ml-1 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Category Icons Row (Image 2) -->
    <div class="mt-4 rounded-xl">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @forelse($categories->take(5) as $cat)
            <a href="{{ route('products.showClient', ['category' => $cat->id]) }}"
                class="flex items-center gap-3 p-2 bg-white rounded-lg hover:border-blue-200 hover:shadow-sm transition-all group">
                <img src="{{ $cat->avatar_url }}"
                    onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=200&q=80'"
                    alt="{{ $cat->name }}"
                    class="w-12 h-12 md:w-20 md:h-20 object-contain shrink-0 group-hover:scale-105 transition-transform">
                <span class="font-bold text-[#1E293B] text-xs md:text-sm leading-snug group-hover:text-[#0066FF] transition-colors flex-1 line-clamp-2">
                    {{ $cat->name }}
                </span>
            </a>
            @empty
            <div class="col-span-full text-center py-2 text-xs text-gray-400">
                Chưa có danh mục sản phẩm
            </div>
            @endforelse
        </div>
    </div>
</section>