@extends('admin.Layout.main')
@section('title', 'Quản Lý Quản Trị Viên & Nhân Viên')
@section('content')

<div class="max-w-7xl mx-auto">
    <x-breadcrumb :items="[
        ['label' => 'Tài khoản Admin']
    ]" />

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-tr from-indigo-500 to-violet-600 rounded-2xl text-white shadow-md shadow-indigo-200">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Quản Lý Quản Trị Viên</h1>
                <p class="text-slate-500 text-sm mt-1">Danh sách tài khoản Admin & Nhân viên hệ thống</p>
            </div>
        </div>
        <x-button href="{{ route('admin.admins.create') }}">
            Thêm Admin / Staff
        </x-button>
    </div>

    <div class="mb-6">
        <form action="{{ route('admin.admins.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-center">
            <div class="w-full sm:w-48">
                <select name="role" id="role" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <option value="">Tất cả vai trò</option>
                    <option value="super_admin" {{ request()->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="staff" {{ request()->role == 'staff' ? 'selected' : '' }}>Nhân viên (Staff)</option>
                </select>
            </div>
            <div class="w-full sm:w-72 flex gap-2">
                <input type="search" name="search" placeholder="Tìm kiếm tên, email..." value="{{ request()->search }}" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" />
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-750 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors bg-indigo-650">Tìm</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden backdrop-blur-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/50">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider w-16 text-center">ID</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Họ và Tên</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Số điện thoại</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider w-32 text-center">Vai trò</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider w-32 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($admins as $admin)
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="py-4 px-6 text-sm font-medium text-slate-900 text-center">{{ $admin->id }}</td>
                        <td class="py-4 px-6">
                            <div class="font-semibold text-slate-900 text-sm">{{ $admin->name }}</div>
                        </td>
                        <td class="py-4 px-6 text-slate-600 text-sm font-medium">{{ $admin->email }}</td>
                        <td class="py-4 px-6 text-slate-600 text-sm">{{ $admin->phone ?? 'Chưa cập nhật' }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($admin->isSuperAdmin())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">Super Admin</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">Nhân viên</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.admins.edit', $admin->id) }}" class="p-2 text-slate-500 hover:text-indigo-600 rounded-lg hover:bg-slate-100 transition-colors" title="Chỉnh sửa">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                @if($admin->id !== Auth::guard('admin')->id())
                                <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản Admin này?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition-colors" title="Xóa tài khoản">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 px-6 text-center text-slate-400 text-sm">Không tìm thấy tài khoản quản trị nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($admins->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $admins->links() }}
        </div>
        @endif
    </div>
</div>

@endsection
