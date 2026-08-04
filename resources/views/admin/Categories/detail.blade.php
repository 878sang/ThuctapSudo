@extends('admin.Layout.main')
@section('title', 'Chi Tiết Danh Mục - ' . $category->name)
@section('content')

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header Navigation & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <x-breadcrumb :items="[
            ['label' => 'Danh mục', 'url' => route('admin.categories.index')],
            ['label' => $category->name]
        ]" />
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Quay lại
            </a>
            <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5 shadow-sm shadow-indigo-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                Chỉnh sửa
            </a>
            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')" class="inline">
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

    <!-- Tổng quan Danh mục -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-6">
        <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
            <!-- Avatar / Khung ảnh danh mục -->
            <div class="w-36 h-36 sm:w-44 sm:h-44 shrink-0 rounded-2xl bg-slate-50 border border-slate-200/80 p-3 flex items-center justify-center shadow-xs overflow-hidden">
                @if($category->avatar)
                <img src="{{ $category->avatar_url }}" alt="{{ $category->name }}" class="max-w-full max-h-full object-contain rounded-xl">
                @else
                <div class="flex flex-col items-center justify-center text-slate-300">
                    <svg class="w-12 h-12 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    <span class="text-[11px] font-semibold text-slate-400">Không có ảnh</span>
                </div>
                @endif
            </div>

            <!-- Chi tiết thông tin -->
            <div class="flex-1 space-y-4 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    @if($category->status == 1)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Hoạt động
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 ring-1 ring-slate-500/10">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        Tạm ẩn
                    </span>
                    @endif

                    @if($category->isParent())
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100">
                        📁 Danh mục cấp cha
                    </span>
                    @else
                    <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-full border border-purple-100">
                        📂 Danh mục con
                    </span>
                    @endif
                </div>

                <!-- Tên danh mục -->
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $category->name }}</h1>

                <!-- Slug & Ngày tạo -->
                <div class="flex flex-wrap items-center gap-4 text-xs">
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-400 uppercase tracking-wider">Đường dẫn (Slug):</span>
                        <code class="font-mono text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200 font-semibold">{{ $category->slug }}</code>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-400 uppercase tracking-wider">Ngày tạo:</span>
                        <span class="font-semibold text-slate-700">{{ $category->created_at ? $category->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                </div>

                <!-- Danh mục cha (Nếu có) -->
                @if($category->parent)
                <div class="text-xs flex items-center gap-2 pt-1">
                    <span class="font-bold text-slate-400 uppercase tracking-wider">Danh mục cấp cha:</span>
                    <a href="{{ route('admin.categories.show', $category->parent->id) }}" class="inline-flex items-center gap-1 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                        📁 {{ $category->parent->name }} &rarr;
                    </a>
                </div>
                @endif

                <!-- Danh mục con trực thuộc (Nếu có) -->
                @if($category->children && $category->children->isNotEmpty())
                <div class="space-y-1.5 pt-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Danh mục con trực thuộc ({{ $category->children->count() }}):</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($category->children as $child)
                        <a href="{{ route('admin.categories.show', $child->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-3 py-1.5 rounded-xl transition-colors">
                            📂 {{ $child->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Mô tả danh mục -->
                <div class="border-t border-slate-100 pt-3 space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Mô tả danh mục</span>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ $category->description ?? 'Chưa có mô tả cho danh mục này.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê sản phẩm thuộc danh mục -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m-8-10l8-4m-8 4v10l8 4" />
                </svg>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Tổng số sản phẩm</span>
                <span class="text-2xl font-extrabold text-slate-900">{{ $category->products->count() }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Đang hoạt động</span>
                <span class="text-2xl font-extrabold text-emerald-600">{{ $category->products->where('status', 'active')->count() }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Hết hàng / Tạm dừng</span>
                <span class="text-2xl font-extrabold text-rose-600">{{ $category->products->filter(fn($p) => $p->stock <= 0 || $p->status !== 'active')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách Sản phẩm thuộc danh mục -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden p-6 md:p-8 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Danh sách sản phẩm thuộc danh mục
            </h2>
            <a href="{{ route('admin.products.create') }}" class="px-3.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl text-xs font-bold transition-colors">
                + Thêm sản phẩm mới
            </a>
        </div>

        @if($category->products && $category->products->isNotEmpty())
        <div class="overflow-x-auto border border-slate-200/80 rounded-xl">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="py-3.5 px-4 font-bold text-slate-600 w-12 text-center">ID</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600 w-20">Ảnh</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600">Tên sản phẩm</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600">Mã SKU</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600">Thương hiệu</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600 text-right">Giá bán</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600 text-center">Tồn kho</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600 text-center">Trạng thái</th>
                        <th class="py-3.5 px-4 font-bold text-slate-600 text-center w-28">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($category->products as $product)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4 font-bold text-slate-500 text-center">#{{ $product->id }}</td>
                        <td class="py-3.5 px-4">
                            <div class="w-12 h-12 rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center shrink-0">
                                @if($product->thumbnail)
                                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">
                            {{ $product->name }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-mono text-xs font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">{{ $product->sku ?? 'N/A' }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-600">
                            {{ $product->brand->name ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 font-extrabold text-slate-800 text-right">
                            {{ number_format($product->final_price ?? $product->sale_price ?? $product->price ?? 0) }}đ
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold">
                            @if($product->stock > 5)
                            <span class="text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full text-xs border border-emerald-200">{{ $product->stock }}</span>
                            @elseif($product->stock > 0)
                            <span class="text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full text-xs border border-amber-200">{{ $product->stock }}</span>
                            @else
                            <span class="text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full text-xs border border-rose-200">Hết hàng</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($product->isActive())
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Hoạt động
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                Tạm ẩn
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.products.show', [$product->slug, $product->id]) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors" title="Xem chi tiết">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors" title="Chỉnh sửa">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 border border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
            <p class="text-sm font-semibold text-slate-500">Chưa có sản phẩm nào thuộc danh mục này.</p>
            <a href="{{ route('admin.products.create') }}" class="mt-2 inline-flex items-center gap-1 text-xs text-indigo-600 font-bold hover:underline">
                + Thêm sản phẩm mới ngay &rarr;
            </a>
        </div>
        @endif
    </div>
</div>

@endsection
