@extends('admin.Layout.main')
@section('title', 'Sửa sản phẩm')
@section('content')
<div class="w-full">
    <x-breadcrumb :items="[
        ['label' => 'Sản phẩm', 'url' => route('admin.products.index')],
        ['label' => 'Chỉnh sửa']
    ]" />
</div>

<div class="w-full pb-10">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sửa Sản Phẩm</h1>
            <p class="text-sm text-gray-500 mt-1">Cập nhật thông tin sản phẩm <span class="font-medium text-gray-700">{{ $product->name }}</span></p>
        </div>
        <a href="{{ route('admin.products.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Quay lại
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <!-- Thông tin cơ bản -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Thông tin cơ bản
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                        placeholder="Nhập tên sản phẩm..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="name" />
                </div>
                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required
                        placeholder="Nhập SKU..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('sku') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="sku" />
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('status') border-red-400 bg-red-50 @enderror">
                        <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="draft" {{ old('status', $product->status) == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                        <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Tạm ẩn</option>
                    </select>
                    <x-form-error name="status" />
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('category_id') border-red-400 bg-red-50 @enderror">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach ($categories as $parentCategory)
                            @if ($parentCategory->activeChildren->isNotEmpty())
                                <optgroup label="📁 {{ $parentCategory->name }}">
                                    @foreach ($parentCategory->activeChildren as $child)
                                        <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>
                                            {{ $child->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @else
                                <option value="{{ $parentCategory->id }}" {{ old('category_id', $product->category_id) == $parentCategory->id ? 'selected' : '' }}>
                                    {{ $parentCategory->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <x-form-error name="category_id" />
                </div>
                <div>
                    <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-1">Thương hiệu <span class="text-red-500">*</span></label>
                    <select name="brand_id" id="brand_id" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('brand_id') border-red-400 bg-red-50 @enderror">
                        <option value="">-- Chọn thương hiệu --</option>
                        @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                        @endforeach
                    </select>
                    <x-form-error name="brand_id" />
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả <span class="text-red-500">*</span></label>
                    <textarea name="description" id="description" rows="3" required
                        placeholder="Mô tả ngắn về sản phẩm..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none @error('description') border-red-400 bg-red-50 @enderror">{{ old('description', $product->description) }}</textarea>
                    <x-form-error name="description" />
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="featured" id="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}
                        class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <label for="featured" class="text-sm font-medium text-gray-700 cursor-pointer">Sản phẩm nổi bật</label>
                    <x-form-error name="featured" />
                </div>
            </div>
        </div>

        <!-- Hình ảnh -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Hình ảnh sản phẩm
                </h2>
            </div>
            <div class="p-6 space-y-6">

                <!-- Ảnh thumbnail -->
                <div x-data="thumbnailUploader('{{ $product->thumbnail_url }}')" class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">
                        Ảnh đại diện
                        <span class="text-xs font-normal text-gray-400 ml-1">(để trống nếu không muốn thay đổi)</span>
                    </label>

                    <div class="flex gap-4 items-start">
                        <!-- Preview box -->
                        <div class="relative flex-shrink-0">
                            <div x-show="!previewUrl"
                                class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center bg-gray-50 text-gray-400">
                                <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs">Chưa có ảnh</span>
                            </div>
                            <div x-show="previewUrl" class="relative w-32 h-32">
                                <img :src="previewUrl" class="w-32 h-32 object-cover rounded-xl border border-gray-200 shadow-sm">
                                <div x-show="isExisting"
                                    class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-xs text-center py-1 rounded-b-xl">
                                    Ảnh hiện tại
                                </div>
                                <button type="button" @click="clearPreview()"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Upload area -->
                        <div class="flex-1">
                            <label for="thumbnail"
                                class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all group">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-indigo-500 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <span class="text-sm text-gray-500 group-hover:text-indigo-600 transition-colors">Nhấn để chọn ảnh mới</span>
                                <span class="text-xs text-gray-400 mt-1">PNG, JPG, WebP (tối đa 2MB)</span>
                                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                                    class="hidden" @change="handleFile($event)">
                            </label>
                            <x-form-error name="thumbnail" />
                        </div>
                    </div>
                </div>

                <!-- Ảnh gallery hiện tại -->
                @if(!empty($product->gallery_urls))
                <div x-data="existingGallery({{ json_encode($product->gallery_urls ?? []) }})" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium text-gray-700">
                            Ảnh gallery hiện tại
                            <span class="text-xs font-normal text-gray-400 ml-1">(<span x-text="remainingCount()"></span> ảnh)</span>
                        </label>
                        <button type="button" @click="removeAll()"
                            x-show="images.length > 0"
                            class="text-xs text-red-500 hover:text-red-700 underline">
                            Xóa tất cả ảnh cũ
                        </button>
                    </div>

                    <!-- Hidden inputs để track ảnh cần xóa -->
                    <template x-for="removedId in removedIds" :key="removedId">
                        <input type="hidden" name="remove_gallery[]" :value="removedId">
                    </template>

                    <div x-show="images.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                        <template x-for="(img, index) in images" :key="img.id ?? index">
                            <div class="relative group">
                                <img :src="img.url" class="w-full h-24 object-cover rounded-lg border border-gray-200 shadow-sm group-hover:opacity-75 transition-opacity">
                                <button type="button" @click="removeImage(index)"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md opacity-0 group-hover:opacity-100 transition-all">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div x-show="images.length === 0" class="py-4 text-center text-sm text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                        Tất cả ảnh cũ đã được đánh dấu xóa
                    </div>
                </div>
                @endif

                <!-- Upload ảnh gallery mới -->
                <div x-data="galleryUploader()" class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">
                        Thêm ảnh gallery mới
                        <span class="text-xs font-normal text-gray-400 ml-1">(tuỳ chọn, sẽ được thêm vào ảnh hiện có)</span>
                    </label>

                    <!-- Upload zone -->
                    <label for="gallery"
                        class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-indigo-500 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <span class="text-sm text-gray-500 group-hover:text-indigo-600 transition-colors">Nhấn hoặc kéo thả ảnh vào đây</span>
                        <span class="text-xs text-gray-400 mt-1">Chọn nhiều ảnh cùng lúc (PNG, JPG, WebP)</span>
                        <input type="file" name="gallery[]" id="gallery" multiple accept="image/*"
                            class="hidden" @change="handleFiles($event)">
                    </label>

                    <!-- Preview grid -->
                    <div x-show="previews.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 mt-3">
                        <template x-for="(item, index) in previews" :key="index">
                            <div class="relative group">
                                <img :src="item.url" class="w-full h-24 object-cover rounded-lg border border-indigo-200 shadow-sm group-hover:opacity-75 transition-opacity">
                                <div class="absolute top-1 left-1">
                                    <span class="text-xs bg-indigo-500 text-white rounded px-1">Mới</span>
                                </div>
                                <button type="button" @click="removeImage(index)"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md opacity-0 group-hover:opacity-100 transition-all">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                <div class="absolute bottom-1 left-1 right-1">
                                    <span class="text-xs text-white bg-black/50 rounded px-1 truncate block" x-text="item.name"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div x-show="previews.length > 0" class="text-xs text-gray-500">
                        Sẽ thêm <span class="font-semibold text-indigo-600" x-text="previews.length"></span> ảnh mới.
                        <button type="button" @click="clearAll()" class="text-red-500 hover:text-red-700 underline ml-1">Bỏ chọn tất cả</button>
                    </div>
                    <x-form-error name="gallery" />
                    <x-form-error name="gallery.*" />
                </div>
            </div>
        </div>

        <!-- Giá & Kho hàng -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Giá & Kho hàng
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-1">Giá vốn <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">₫</span>
                        <input type="number" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price) }}" required
                            placeholder="0"
                            class="w-full pl-7 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('cost_price') border-red-400 bg-red-50 @enderror">
                    </div>
                    <x-form-error name="cost_price" />
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Giá bán <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">₫</span>
                        <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required
                            placeholder="0"
                            class="w-full pl-7 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('price') border-red-400 bg-red-50 @enderror">
                    </div>
                    <x-form-error name="price" />
                </div>
                <div>
                    <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-1">Giá sale</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">₫</span>
                        <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                            placeholder="0"
                            class="w-full pl-7 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('sale_price') border-red-400 bg-red-50 @enderror">
                    </div>
                    <x-form-error name="sale_price" />
                </div>
                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Số lượng tồn kho <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required
                        placeholder="0"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('stock') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="stock" />
                </div>
                <div>
                    <label for="minimum_stock" class="block text-sm font-medium text-gray-700 mb-1">Tồn kho tối thiểu <span class="text-red-500">*</span></label>
                    <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}" required
                        placeholder="0"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('minimum_stock') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="minimum_stock" />
                </div>
            </div>
        </div>

        <!-- Kích thước & Trọng lượng -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                    Kích thước & Vận chuyển
                </h2>
            </div>
            <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-5">
                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Trọng lượng <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="weight" id="weight" value="{{ old('weight', $product->weight) }}" required
                            placeholder="0.00"
                            class="w-full pr-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('weight') border-red-400 bg-red-50 @enderror">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">kg</span>
                    </div>
                    <x-form-error name="weight" />
                </div>
                <div>
                    <label for="length" class="block text-sm font-medium text-gray-700 mb-1">Chiều dài <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="length" id="length" value="{{ old('length', $product->length) }}" required
                            placeholder="0"
                            class="w-full pr-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('length') border-red-400 bg-red-50 @enderror">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">cm</span>
                    </div>
                    <x-form-error name="length" />
                </div>
                <div>
                    <label for="width" class="block text-sm font-medium text-gray-700 mb-1">Chiều rộng <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="width" id="width" value="{{ old('width', $product->width) }}" required
                            placeholder="0"
                            class="w-full pr-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('width') border-red-400 bg-red-50 @enderror">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">cm</span>
                    </div>
                    <x-form-error name="width" />
                </div>
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700 mb-1">Chiều cao <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="height" id="height" value="{{ old('height', $product->height) }}" required
                            placeholder="0"
                            class="w-full pr-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('height') border-red-400 bg-red-50 @enderror">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">cm</span>
                    </div>
                    <x-form-error name="height" />
                </div>
            </div>
        </div>

        <!-- Chi tiết sản phẩm -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Chi tiết sản phẩm
                </h2>
            </div>
            <div class="p-6">
                <label for="detail" class="block text-sm font-medium text-gray-700 mb-2">Nội dung chi tiết</label>
                <input id="detail" type="hidden" name="detail" value="{!! old('detail', $product->detail) !!}">
                <trix-editor input="detail" class="border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white" style="min-height: 350px;"></trix-editor>
                <x-form-error name="detail" />
            </div>
        </div>

        <!-- Thông số kỹ thuật -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"
            x-data="{
                specs: {{ json_encode(
                    old('specs')
                        ? array_values(old('specs'))
                        : $product->specifications->map(fn($s) => ['name' => $s->name, 'value' => $s->pivot->value])->values()->toArray()
                ) }},
                addSpec() { this.specs.push({ name: '', value: '' }) },
                removeSpec(index) { this.specs.splice(index, 1) }
            }">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    Thông số kỹ thuật
                </h2>
                <button type="button" @click="addSpec()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold cursor-pointer transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Thêm thông số
                </button>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <template x-for="(spec, index) in specs" :key="index">
                        <div class="flex gap-3 items-center p-3 bg-gray-50 rounded-lg border border-gray-100">
                            <div class="flex-1">
                                <input type="text"
                                    :name="`specs[${index}][name]`"
                                    x-model="spec.name"
                                    placeholder="Tên thông số (VD: Điện áp)"
                                    list="specification-names"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white transition"
                                    required>
                            </div>
                            <div class="flex-1">
                                <input type="text"
                                    :name="`specs[${index}][value]`"
                                    x-model="spec.value"
                                    placeholder="Giá trị (VD: 690 VAC)"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white transition"
                                    required>
                            </div>
                            <button type="button" @click="removeSpec(index)"
                                class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-red-100 hover:bg-red-500 text-red-500 hover:text-white rounded-lg transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </template>
                    <div x-show="specs.length === 0" class="text-center py-8 text-gray-400 text-sm">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Chưa có thông số kỹ thuật nào. Nhấn "Thêm thông số" để bắt đầu.
                    </div>
                </div>
                <datalist id="specification-names">
                    @foreach($specifications as $spec)
                    <option value="{{ $spec->name }}">
                    @endforeach
                </datalist>
            </div>
        </div>

        <!-- SEO -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    SEO
                </h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="seo_title" class="block text-sm font-medium text-gray-700 mb-1">SEO Title</label>
                    <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $product->seo_title) }}"
                        placeholder="Nhập SEO Title..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('seo_title') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="seo_title" />
                </div>
                <div>
                    <label for="seo_description" class="block text-sm font-medium text-gray-700 mb-1">SEO Description</label>
                    <input type="text" name="seo_description" id="seo_description" value="{{ old('seo_description', $product->seo_description) }}"
                        placeholder="Nhập SEO Description..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('seo_description') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="seo_description" />
                </div>
                <div>
                    <label for="seo_keyword" class="block text-sm font-medium text-gray-700 mb-1">SEO Keyword</label>
                    <input type="text" name="seo_keyword" id="seo_keyword" value="{{ old('seo_keyword', $product->seo_keyword) }}"
                        placeholder="Nhập SEO Keyword..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('seo_keyword') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="seo_keyword" />
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}"
                class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-sm">
                Hủy
            </a>
            <button type="submit"
                class="px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors shadow-sm">
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<script>
function thumbnailUploader(existingUrl) {
    return {
        previewUrl: existingUrl || null,
        isExisting: !!existingUrl,
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrl = e.target.result;
                this.isExisting = false;
            };
            reader.readAsDataURL(file);
        },
        clearPreview() {
            this.previewUrl = null;
            this.isExisting = false;
            const input = document.getElementById('thumbnail');
            if (input) { input.value = ''; }
        }
    }
}

function existingGallery(urls) {
    return {
        images: (urls || []).map((url, i) => ({ url: url, id: i })),
        removedIds: [],
        removeImage(index) {
            this.removedIds.push(this.images[index].url);
            this.images.splice(index, 1);
        },
        removeAll() {
            this.images.forEach(img => this.removedIds.push(img.url));
            this.images = [];
        },
        remainingCount() {
            return this.images.length;
        }
    }
}

function galleryUploader() {
    return {
        previews: [],
        files: [],
        handleFiles(event) {
            const newFiles = Array.from(event.target.files);
            newFiles.forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.previews.push({ url: e.target.result, name: file.name, file: file });
                };
                reader.readAsDataURL(file);
                this.files.push(file);
            });
            this.syncFiles();
        },
        removeImage(index) {
            this.previews.splice(index, 1);
            this.files.splice(index, 1);
            this.syncFiles();
        },
        clearAll() {
            this.previews = [];
            this.files = [];
            this.syncFiles();
        },
        syncFiles() {
            const input = document.getElementById('gallery');
            if (!input) return;
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f));
            input.files = dt.files;
        }
    }
}
</script>
@endsection