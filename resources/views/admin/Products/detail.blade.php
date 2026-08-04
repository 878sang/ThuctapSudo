@extends('admin.Layout.main')
@section('title', 'Chi Tiết Sản Phẩm - ' . $product->name)
@section('content')

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <x-breadcrumb :items="[
            ['label' => 'Sản phẩm', 'url' => route('admin.products.index')],
            ['label' => $product->name]
        ]" />
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Quay lại
            </a>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5 shadow-sm shadow-indigo-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                Chỉnh sửa
            </a>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Xóa
                </button>
            </form>
        </div>
    </div>

    <!-- Thông tin tổng quan & Hình ảnh -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden p-6 md:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Thư viện ảnh Swiper -->
            <div class="lg:col-span-5 space-y-4">
                <div class="swiper mainSwiper border border-slate-200 rounded-2xl bg-slate-50/70 p-4">
                    <div class="swiper-wrapper">
                        @if($product->thumbnail)
                        <div class="swiper-slide flex items-center justify-center h-[280px] sm:h-[340px]">
                            <img src="{{ $product->thumbnail_url }}" class="max-w-full max-h-full object-contain rounded-xl shadow-xs" alt="{{ $product->name }}">
                        </div>
                        @else
                        <div class="swiper-slide flex flex-col items-center justify-center h-[280px] sm:h-[340px] text-slate-300">
                            <svg class="w-16 h-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs font-semibold text-slate-400">Chưa có ảnh đại diện</span>
                        </div>
                        @endif

                        @if(!empty($product->gallery_urls) && is_array($product->gallery_urls))
                        @foreach($product->gallery_urls as $imgUrl)
                        <div class="swiper-slide flex items-center justify-center h-[280px] sm:h-[340px]">
                            <img src="{{ $imgUrl }}" class="max-w-full max-h-full object-contain rounded-xl shadow-xs" alt="Ảnh phụ sản phẩm">
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>

                @if(!empty($product->gallery_urls) && is_array($product->gallery_urls) && count($product->gallery_urls) > 0)
                <div class="swiper thumbSwiper">
                    <div class="swiper-wrapper">
                        @if($product->thumbnail)
                        <div class="swiper-slide cursor-pointer border-2 border-indigo-500 rounded-xl overflow-hidden bg-slate-50 p-1">
                            <img src="{{ $product->thumbnail_url }}" class="w-full h-14 object-contain rounded-lg" alt="">
                        </div>
                        @endif
                        @foreach($product->gallery_urls as $img)
                        <div class="swiper-slide cursor-pointer border-2 border-transparent hover:border-slate-300 rounded-xl overflow-hidden bg-slate-50 p-1 transition-colors">
                            <img src="{{ $img }}" class="w-full h-14 object-contain rounded-lg" alt="">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Chi tiết thông số cơ bản -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <!-- Badges phân loại -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Trạng thái -->
                        @if($product->isActive())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Hoạt động
                        </span>
                        @elseif($product->isDraft())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Bản nháp
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 ring-1 ring-slate-500/10">
                            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                            Tạm ẩn
                        </span>
                        @endif

                        <!-- Nổi bật -->
                        @if($product->featured)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 ring-1 ring-amber-400/30">
                            <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            Nổi bật
                        </span>
                        @endif

                        <!-- Danh mục & Thương hiệu -->
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100">
                            📁 {{ $product->category->name ?? 'Không phân loại' }}
                        </span>
                        @if($product->brand)
                        <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-full border border-purple-100">
                            🏷️ {{ $product->brand->name }}
                        </span>
                        @endif
                    </div>

                    <!-- Tên sản phẩm -->
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $product->name }}</h1>

                    <!-- SKU & Slug -->
                    <div class="flex flex-wrap items-center gap-4 text-xs">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-slate-400 uppercase tracking-wider">Mã SKU:</span>
                            <span class="font-mono font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded-md border border-slate-200">{{ $product->sku ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-slate-400 uppercase tracking-wider">Slug:</span>
                            <code class="font-mono text-slate-600 bg-slate-50 px-2 py-0.5 rounded border border-slate-200">{{ $product->slug }}</code>
                        </div>
                    </div>

                    <!-- Khối thông tin Đơn giá (Pricing Dashboard) -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Giá niêm yết</span>
                            <span class="text-base font-bold text-slate-800">{{ number_format($product->price ?? 0) }}đ</span>
                        </div>

                        <div class="bg-indigo-50/70 p-3.5 rounded-xl border border-indigo-100">
                            <span class="block text-[11px] font-bold text-indigo-500 uppercase tracking-wider mb-1">Giá khuyến mãi</span>
                            <span class="text-lg font-extrabold text-indigo-700">{{ number_format($product->sale_price ?? $product->price ?? 0) }}đ</span>
                        </div>

                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Giá nhập / Giá vốn</span>
                            <span class="text-base font-bold text-slate-700">{{ number_format($product->cost_price ?? 0) }}đ</span>
                        </div>
                    </div>

                    <!-- Khối tồn kho & thời gian xuất bản -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-3 rounded-xl border flex items-center justify-between {{ $product->stock > 5 ? 'bg-emerald-50/60 border-emerald-200 text-emerald-800' : ($product->stock > 0 ? 'bg-amber-50/60 border-amber-200 text-amber-800' : 'bg-rose-50/60 border-rose-200 text-rose-800') }}">
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider opacity-80">Tồn kho hiện tại</span>
                                <span class="text-lg font-extrabold">{{ $product->stock }} {{ $product->stock <= 0 ? '(Hết hàng)' : 'sản phẩm' }}</span>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tồn kho tối thiểu</span>
                            <span class="text-sm font-bold text-slate-700">{{ $product->minimum_stock ?? 0 }} sản phẩm</span>
                        </div>

                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Ngày xuất bản</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $product->published_at ? $product->published_at->format('d/m/Y H:i') : 'Chưa xuất bản' }}</span>
                        </div>
                    </div>

                    <!-- Mô tả ngắn -->
                    <div class="border-t border-slate-100 pt-4 space-y-1">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mô tả ngắn sản phẩm</h3>
                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $product->description ?? 'Chưa có mô tả ngắn.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kích thước, Trọng lượng & Thông số kỹ thuật -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Trọng lượng & Kích thước -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5 5 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5 5 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                </svg>
                Kích thước & Trọng lượng vận chuyển
            </h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/70">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Trọng lượng</span>
                    <span class="font-extrabold text-slate-800">{{ $product->weight ? $product->weight . ' g' : 'Chưa cập nhật' }}</span>
                </div>
                <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/70">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Kích thước (D x R x C)</span>
                    <span class="font-extrabold text-slate-800">
                        @if($product->length || $product->width || $product->height)
                        {{ $product->length ?? 0 }} x {{ $product->width ?? 0 }} x {{ $product->height ?? 0 }} cm
                        @else
                        Chưa cập nhật
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Cấu hình SEO -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cấu hình SEO Meta
            </h2>
            <div class="space-y-2.5 text-xs">
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">SEO Title:</span>
                    <span class="text-slate-800 font-semibold bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 block">{{ $product->seo_title ?? $product->name }}</span>
                </div>
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">SEO Keywords:</span>
                    <span class="text-slate-800 font-semibold bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 block">{{ $product->seo_keyword ?? 'Chưa cấu hình' }}</span>
                </div>
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">SEO Description:</span>
                    <p class="text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-200 leading-relaxed">{{ $product->seo_description ?? 'Chưa có mô tả SEO.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Thông số kỹ thuật ghép nối (Specifications) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-4">
        <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m16-6h2m-2 6h2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                </svg>
                Thông số kỹ thuật sản phẩm
            </span>
            <span class="text-xs bg-indigo-50 text-indigo-700 font-bold px-2.5 py-1 rounded-full">
                {{ $product->specifications->count() }} thông số
            </span>
        </h2>

        @if($product->specifications && $product->specifications->isNotEmpty())
        <div class="overflow-hidden border border-slate-200 rounded-xl">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4 font-bold text-slate-600 w-1/3">Tên thông số</th>
                        <th class="py-3 px-4 font-bold text-slate-600">Giá trị</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($product->specifications as $spec)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3 px-4 font-bold text-slate-700">{{ $spec->name }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $spec->pivot->value ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 bg-slate-50/50 border border-dashed border-slate-200 rounded-xl text-slate-400 text-sm">
            Chưa có thông số kỹ thuật nào được gán cho sản phẩm này.
        </div>
        @endif
    </div>

    <!-- Nội dung mô tả chi tiết sản phẩm (HTML) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-4">
        <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            Chi tiết sản phẩm (Bài viết giới thiệu)
        </h2>

        <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed pt-2">
            @if($product->detail)
            {!! $product->detail !!}
            @else
            <span class="text-slate-400 italic">Chưa có nội dung chi tiết bài viết.</span>
            @endif
        </div>
    </div>
</div>

@endsection
