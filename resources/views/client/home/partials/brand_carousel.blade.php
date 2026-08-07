@props([
    'brands' => []
])

<section class="max-w-[1440px] mx-auto px-4 py-4">
    <!-- Group 33951 / Rectangle 195: Outer Blue Box (bg: #006DF0, rounded: 5px) -->
    <div class="bg-[#006DF0] rounded-[5px] p-1.5 relative shadow-xs"
         x-data="{
             scrollLeft() {
                 const slider = $refs.brandContainer;
                 if (slider.scrollLeft <= 10) {
                     slider.scrollTo({ left: slider.scrollWidth - slider.clientWidth, behavior: 'smooth' });
                 } else {
                     slider.scrollBy({ left: -300, behavior: 'smooth' });
                 }
             },
             scrollRight() {
                 const slider = $refs.brandContainer;
                 const maxScroll = slider.scrollWidth - slider.clientWidth;
                 if (slider.scrollLeft >= maxScroll - 10) {
                     slider.scrollTo({ left: 0, behavior: 'smooth' });
                 } else {
                     slider.scrollBy({ left: 300, behavior: 'smooth' });
                 }
             }
         }">
        
        <!-- Group 355: Header Row -->
        <div class="px-3 pt-1 pb-2 flex items-center justify-between">
            <!-- Group 354: Title "ĐỐI TÁC CỦA CHÚNG TÔI" -->
            <h3 class="italic font-bold text-[22px] leading-[26px] bg-gradient-to-b from-white to-[#D1D1D1] bg-clip-text text-transparent uppercase tracking-wide drop-shadow-[0_1px_0_#004394]">
                ĐỐI TÁC CỦA CHÚNG TÔI
            </h3>

            <!-- Frame 18 / Group 214: "Xem tất cả" Pill Button -->
            <a href="{{ route('products.showClient') }}"
               class="inline-flex items-center justify-center px-[15px] py-[10px] bg-white hover:bg-blue-50 text-[#006DF0] font-normal text-[14px] leading-[16px] rounded-full transition-colors shadow-2xs">
                Xem tất cả
            </a>
        </div>

        <!-- Group 33950: Inner White Box + Navigation Arrows (Group 357) -->
        <div class="relative">
            <!-- Group 76: Left Arrow Button -->
            <button type="button"
                    @click="scrollLeft()"
                    class="hidden sm:flex absolute left-0 -translate-x-1/2 top-1/2 -translate-y-1/2 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] flex items-center justify-center z-10 shadow-md border border-white/20 transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-left text-base text-white"></i>
            </button>

            <!-- Rectangle 211: Inner White Container for Logos (h: 107px, bg: white, rounded: 5px) -->
            <div class="bg-white rounded-[5px] h-[107px] px-6 flex items-center overflow-hidden">
                <!-- Group 33948: Logos Row -->
                <div x-ref="brandContainer" class="flex items-center justify-between w-full gap-8 overflow-x-auto hide-scrollbar scroll-smooth py-2">
                    @if(is_iterable($brands) && count($brands) > 0)
                        @php
                            $colors = ['text-[#006DF0]', 'text-[#009999]', 'text-[#005BAC]', 'text-[#1E3A8A]'];
                        @endphp
                        @foreach($brands as $index => $brand)
                            @php
                                $color = $colors[$index % count($colors)];
                            @endphp
                            <a href="{{ route('products.showClient', ['brand' => $brand->id]) }}"
                               class="shrink-0 flex items-center justify-center px-4 py-2 hover:opacity-80 transition-opacity">
                                <span class="font-extrabold text-[24px] tracking-wider uppercase {{ $color }}">
                                    {{ $brand->name }}
                                </span>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Group 77: Right Arrow Button -->
            <button type="button"
                    @click="scrollRight()"
                    class="hidden sm:flex absolute right-0 translate-x-1/2 top-1/2 -translate-y-1/2 w-[44.84px] h-[44.84px] bg-[#006DF0] hover:bg-blue-700 text-white rounded-[5px] flex items-center justify-center z-10 shadow-md border border-white/20 transition-colors cursor-pointer">
                <i class="fa-solid fa-chevron-right text-base text-white"></i>
            </button>
        </div>

    </div>
</section>
