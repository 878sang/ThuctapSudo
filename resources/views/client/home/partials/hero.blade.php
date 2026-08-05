<section class="max-w-[1440px] mx-auto px-4 py-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left Sidebar: Category Menu (Image 1) -->
        <div class="lg:col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 p-3.5 flex flex-col justify-between relative">
            <div>
                <div class="pb-3 border-b border-gray-100 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-[#0066FF] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/>
                    </svg>
                    <span class="text-base font-bold text-[#0066FF] tracking-wide">Danh mục sản phẩm</span>
                </div>
                
                <!-- Category items list -->
                <div class="relative mt-1.5 pr-2">
                    <!-- Right scrollbar / vertical blue indicator line -->
                    <div class="absolute right-0 top-1 bottom-1 w-[3px] bg-gray-100 rounded-full">
                        <div class="w-full h-10 bg-[#0066FF] rounded-full"></div>
                    </div>

                    <ul class="py-0.5 space-y-0.5">
                        @forelse($categories as $index => $cat)
                            <li>
                                <a href="{{ route('products.showClient', ['category' => $cat->id]) }}"
                                   class="flex items-center justify-between px-2 py-1.5 hover:bg-[#F0F7FF] text-gray-600 hover:text-[#0066FF] rounded-md transition-colors text-xs md:text-sm font-normal">
                                    <span class="truncate pr-2">{{ $cat->name }}</span>
                                    @if($index === 0)
                                        <span class="bg-[#D90000] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0">Giảm 25%</span>
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li class="py-3 text-center text-xs text-gray-400">
                                Chưa có danh mục
                            </li>
                        @endforelse

                        <li class="pt-1">
                            <a href="{{ route('products.showClient') }}"
                               class="flex items-center justify-between px-2 py-1.5 text-[#0066FF] hover:underline text-xs md:text-sm font-semibold">
                                <span>Danh mục khác</span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-[#0066FF]"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Center: Main Banner Slider (Image 1) -->
        <div class="lg:col-span-6">
            <div x-data="{
                activeSlide: 0,
                slides: [
                    {
                        logo: '(hoplong)',
                        slogan: 'Learn Together - Grow Together',
                        years: '14',
                        yearsSub: 'YEARS',
                        range: '2010-2024'
                    },
                    {
                        logo: '(hoplong)',
                        slogan: 'Quality Automation Equipment',
                        years: '14',
                        yearsSub: 'YEARS',
                        range: '2010-2024'
                    }
                ],
                init() {
                    setInterval(() => { this.activeSlide = (this.activeSlide + 1) % this.slides.length }, 5000)
                }
            }" class="relative h-full min-h-[380px] lg:h-[410px] rounded-xl overflow-hidden bg-[#001550] text-white shadow-sm group">
                <template x-for="(slide, index) in slides" :key="index">
                    <div x-show="activeSlide === index"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute inset-0 bg-gradient-to-br from-[#000D33] via-[#001550] to-[#002277] p-8 flex items-center justify-between">

                        <!-- Background abstract glows -->
                        <div class="absolute -top-20 -left-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

                        <!-- Left Branding -->
                        <div class="relative z-10 max-w-xs">
                            <div class="inline-flex items-center px-4 py-1.5 rounded-full border border-white/70 text-white font-bold text-xl tracking-wider mb-4">
                                (hoplong)
                            </div>
                            <p class="text-white/90 text-sm md:text-base font-normal tracking-wide leading-relaxed">
                                Learn Together - Grow Together
                            </p>
                        </div>

                        <!-- Right Graphic (14 YEARS 2010-2024) -->
                        <div class="relative z-10 flex items-center gap-3">
                            <span class="text-7xl lg:text-9xl font-black text-transparent bg-clip-text bg-gradient-to-tr from-cyan-400 via-blue-400 to-purple-500 drop-shadow-2xl">
                                14
                            </span>
                            <div class="flex flex-col text-left">
                                <span class="text-white font-black text-lg lg:text-2xl tracking-widest leading-none">YEARS</span>
                                <span class="text-cyan-300 text-xs lg:text-sm font-medium tracking-wider mt-1">2010-2024</span>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Pagination Dots (Bottom Left) -->
                <div class="absolute bottom-5 left-6 flex items-center gap-1.5 z-20">
                    <template x-for="(slide, index) in [0,1,2,3]" :key="index">
                        <button @click="activeSlide = index"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="activeSlide === index ? 'w-5 bg-white' : 'w-2 bg-white/40 hover:bg-white/70'"></button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right Side: Certificate / Video Card (Image 1) -->
        <div class="lg:col-span-3">
            <div class="relative h-full min-h-[380px] lg:h-[410px] rounded-xl overflow-hidden bg-[#FFEBD8] flex items-center justify-center p-4 border border-amber-100/50 shadow-sm group cursor-pointer">
                <!-- Certificate Background Graphic -->
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                     style="background-image: url('https://images.unsplash.com/photo-1579546929518-9e396f3cc809?auto=format&fit=crop&w=600&q=80'); opacity: 0.85;">
                </div>
                
                <!-- Warm Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#FFEBD8]/60 via-transparent to-[#FFEBD8]/30"></div>

                <!-- Center Blue Play Button -->
                <div class="relative z-10 w-14 h-14 rounded-full bg-[#0066FF] text-white flex items-center justify-center shadow-lg shadow-blue-600/40 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-play text-xl ml-1 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Category Icons Row (Image 2) -->
    <div class="mt-4 bg-white rounded-xl p-3 md:p-4 border border-gray-100 shadow-sm">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @forelse($categories->take(5) as $cat)
                <a href="{{ route('products.showClient', ['category' => $cat->id]) }}"
                   class="flex items-center gap-3 p-2.5 bg-white rounded-lg border border-gray-100 hover:border-blue-200 hover:shadow-sm transition-all group">
                    <img src="{{ $cat->avatar_url }}"
                         onerror="this.src='https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?auto=format&fit=crop&w=200&q=80'"
                         alt="{{ $cat->name }}"
                         class="w-12 h-12 md:w-14 md:h-14 object-contain shrink-0 group-hover:scale-105 transition-transform">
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



