@extends('admin.Layout.main')
@section('title', 'Sửa Danh Mục Sản Phẩm')
@section('content')
<div class="w-full">
    <x-breadcrumb :items="[
        ['label' => 'Danh mục', 'url' => route('admin.categories.index')],
        ['label' => 'Chỉnh sửa']
    ]" />
</div>

<div class="w-full pb-10">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sửa Danh Mục</h1>
            <p class="text-sm text-gray-500 mt-1">Cập nhật thông tin danh mục <span class="font-medium text-gray-700">{{ $category->name }}</span></p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Quay lại
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Thông tin danh mục
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên danh mục <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                        placeholder="Nhập tên danh mục..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') border-red-400 bg-red-50 @enderror">
                    <x-form-error name="name" />
                </div>

                <div>
                    <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">Danh mục cha</label>
                    <select name="parent_id" id="parent_id"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('parent_id') border-red-400 bg-red-50 @enderror">
                        <option value="">-- Không có (Là danh mục gốc) --</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    <x-form-error name="parent_id" />
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('status') border-red-400 bg-red-50 @enderror">
                        <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Tạm ẩn</option>
                    </select>
                    <x-form-error name="status" />
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả <span class="text-red-500">*</span></label>
                    <textarea name="description" id="description" rows="3" required
                        placeholder="Mô tả ngắn về danh mục..."
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none @error('description') border-red-400 bg-red-50 @enderror">{{ old('description', $category->description) }}</textarea>
                    <x-form-error name="description" />
                </div>
            </div>
        </div>

        <!-- Ảnh đại diện danh mục -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Hình ảnh đại diện
                </h2>
            </div>
            <div class="p-6">
                <div x-data="avatarUploader('{{ $category->avatar_url }}')" class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">
                        Ảnh đại diện danh mục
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
                            <label for="avatar"
                                class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all group">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-indigo-500 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <span class="text-sm text-gray-500 group-hover:text-indigo-600 transition-colors">Nhấn để chọn ảnh mới</span>
                                <span class="text-xs text-gray-400 mt-1">PNG, JPG, WebP (tối đa 2MB)</span>
                                <input type="file" name="avatar" id="avatar" accept="image/*"
                                    class="hidden" @change="handleFile($event)">
                            </label>
                            <x-form-error name="avatar" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.categories.index') }}"
                class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-sm">
                Hủy
            </a>
            <button type="submit"
                class="px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors shadow-sm">
                Cập nhật
            </button>
        </div>
    </form>
</div>

<script>
function avatarUploader(existingUrl) {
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
            const input = document.getElementById('avatar');
            if (input) { input.value = ''; }
        }
    }
}
</script>
@endsection
