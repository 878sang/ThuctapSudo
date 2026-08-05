<section class="max-w-[1440px] mx-auto px-4 py-3">
    <div class="bg-white rounded-[10px] p-6 shadow-sm border border-gray-100"
         x-data="{
             scrollLeft() {
                 $refs.brandContainer.scrollBy({ left: -280, behavior: 'smooth' });
             },
             scrollRight() {
                 $refs.brandContainer.scrollBy({ left: 280, behavior: 'smooth' });
             }
         }">

        <!-- Header -->
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-handshake text-7 text-lg"></i>
                <h3 class="text-sm sm:text-base font-extrabold text-2 uppercase tracking-wider">ĐỐI TÁC HÃNG & NHÀ SẢN XUẤT HÀNG ĐẦU</h3>
            </div>

            <!-- Controls -->
            <div class="flex items-center gap-1.5">
                <button @click="scrollLeft()" class="w-8 h-8 rounded-full border border-gray-200 hover:bg-7 hover:border-7 hover:text-white text-gray-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button @click="scrollRight()" class="w-8 h-8 rounded-full border border-gray-200 hover:bg-7 hover:border-7 hover:text-white text-gray-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>
        </div>

        <!-- Brands Horizontal Slider -->
        <div x-ref="brandContainer" class="flex items-center gap-4 overflow-x-auto hide-scrollbar scroll-smooth py-1">
            @forelse($brands as $b)
                <a href="{{ route('products.showClient', ['brand' => $b->id]) }}"
                   class="shrink-0 w-44 h-16 rounded-[8px] border border-gray-100 hover:border-blue-200 bg-gray-50/60 hover:bg-white hover:shadow-sm transition-all flex flex-col items-center justify-center p-2 group">
                    <span class="font-extrabold text-sm text-2 group-hover:text-7 tracking-wider transition-colors uppercase">
                        {{ $b->name }}
                    </span>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest mt-0.5">Chính hãng</span>
                </a>
            @empty
                <div class="w-full text-center py-2 text-xs text-gray-400">
                    Chưa có thương hiệu đối tác
                </div>
            @endforelse
        </div>
    </div>
</section>

