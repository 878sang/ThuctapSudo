@extends('admin.Layout.main')
@section('title', 'Chỉnh Sửa Tài Khoản Admin / Staff')
@section('content')

<div class="max-w-4xl mx-auto">
    <x-breadcrumb :items="[
        ['label' => 'Quản lý Admin', 'url' => route('admin.admins.index')],
        ['label' => 'Chỉnh sửa']
    ]" />

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.admins.index') }}" class="p-2 hover:bg-slate-100 rounded-xl transition-colors text-slate-500 hover:text-slate-700">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Chỉnh Sửa Tài Khoản Admin</h1>
            <p class="text-slate-500 text-sm mt-1">Cập nhật thông tin hoặc vai trò của: {{ $admin->name }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden backdrop-blur-sm">
        <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Họ Tên -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Họ và Tên <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $admin->name) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    @error('name')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Địa chỉ Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $admin->email) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    @error('email')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Số Điện Thoại -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Số điện thoại</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $admin->phone) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    @error('phone')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vai trò -->
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-1.5">Vai trò <span class="text-rose-500">*</span></label>
                    <select name="role" id="role" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                        <option value="staff" {{ old('role', $admin->role) == 'staff' ? 'selected' : '' }}>Nhân viên (Staff)</option>
                        <option value="super_admin" {{ old('role', $admin->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                    @error('role')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mật Khẩu (Để trống nếu không đổi) -->
                <div x-data="{ show: false }" class="md:col-span-2">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Mật khẩu mới (Để trống nếu không muốn đổi)</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" id="password" class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" placeholder="Nhập mật khẩu mới nếu muốn thay đổi">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.admins.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-md shadow-indigo-600/20 transition-colors">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
