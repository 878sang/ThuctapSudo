@extends('admin.Layout.main')
@section('title', 'Quản Lý Đơn Hàng')
@section('content')

<div class="max-w-7xl mx-auto">
    <x-breadcrumb :items="[
        ['label' => 'Đơn hàng']
    ]" />

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-6">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-tr from-indigo-500 to-violet-600 rounded-2xl text-white shadow-md shadow-indigo-200">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Quản Lý Đơn Hàng</h1>
                <p class="text-slate-500 text-sm mt-1">Danh sách đơn hàng đặt từ hệ thống cửa hàng</p>
            </div>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-indigo-100">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tạo đơn hàng mới
        </a>
    </div>

    <!-- Tab Danh Sách / Thùng Rác -->
    <div class="flex items-center gap-2 mb-4">
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 text-sm font-semibold rounded-xl transition-colors {{ request('action') !== 'trash' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-100' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            Tất cả đơn hàng
        </a>
        <a href="{{ route('admin.orders.index', ['action' => 'trash']) }}" class="px-4 py-2 text-sm font-semibold rounded-xl transition-colors flex items-center gap-1.5 {{ request('action') === 'trash' ? 'bg-rose-600 text-white shadow-sm shadow-rose-100' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Thùng rác (Đã xóa tạm)
        </a>
    </div>

    <!-- Bộ Lọc Đơn Hàng -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm mb-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @if(request('action') === 'trash')
                <input type="hidden" name="action" value="trash">
            @endif
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Tìm kiếm</label>
                <input type="search" name="search" id="search" placeholder="Mã ĐH, tên khách hàng, SĐT..." value="{{ request()->search }}" class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" />
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Trạng thái</label>
                <select name="status" id="status" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="pending" {{ request()->status == 'pending' ? 'selected' : '' }}>Tạo đơn hàng (Pending)</option>
                    <option value="processing" {{ request()->status == 'processing' ? 'selected' : '' }}>Đóng gói (Processing)</option>
                    <option value="shipped" {{ request()->status == 'shipped' ? 'selected' : '' }}>Vận chuyển (Shipped)</option>
                    <option value="delivered" {{ request()->status == 'delivered' ? 'selected' : '' }}>Giao hàng (Delivered)</option>
                    <option value="paid" {{ request()->status == 'paid' ? 'selected' : '' }}>Thanh toán (Paid)</option>
                    <option value="completed" {{ request()->status == 'completed' ? 'selected' : '' }}>Hoàn tất (Completed)</option>
                    <option value="cancelled" {{ request()->status == 'cancelled' ? 'selected' : '' }}>Đã hủy (Cancelled)</option>
                </select>
            </div>
            <div>
                <label for="start_date" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Từ ngày</label>
                <input type="date" name="start_date" id="start_date" value="{{ request()->start_date }}" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" />
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label for="end_date" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Đến ngày</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request()->end_date }}" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" />
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors self-end h-[38px]">
                    Lọc
                </button>
            </div>
        </form>
    </div>

    <!-- Bảng Danh Sách Đơn Hàng -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden backdrop-blur-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/50">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider w-28">Mã ĐH</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Khách hàng</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Số lượng</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tổng tiền</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Thanh toán</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Trạng thái</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ngày đặt</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center w-28">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-indigo-600 text-sm">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline">
                                {{ $order->code }}
                            </a>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-semibold text-slate-900 text-sm">{{ $order->customer_name }}</div>
                            <div class="text-slate-400 text-xs mt-0.5">{{ $order->customer_phone }}</div>
                        </td>
                        <td class="py-4 px-6 text-center text-sm font-semibold text-slate-700">
                            {{ $order->items_count }} sp
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-900 text-sm">
                            {{ number_format($order->total_price, 0, ',', '.') }}đ
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 uppercase">
                                {{ strtoupper($order->payment_method) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($order->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">Tạo đơn hàng</span>
                            @elseif($order->status === 'processing')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">Đóng gói</span>
                            @elseif($order->status === 'shipped')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">Vận chuyển</span>
                            @elseif($order->status === 'delivered')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-100">Giao hàng</span>
                            @elseif($order->status === 'paid')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-pink-50 text-pink-700 border border-pink-100">Thanh toán</span>
                            @elseif($order->status === 'completed')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Hoàn tất</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">Đã hủy</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-xs text-slate-500 font-medium">
                            {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'N/A' }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-1">
                                @if($order->trashed())
                                <form action="{{ route('admin.orders.restore', $order->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục đơn hàng này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 text-slate-500 hover:text-emerald-600 rounded-lg hover:bg-slate-100 transition-colors" title="Khôi phục đơn hàng">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h5V5m0 0l-4 4m4-4l4 4M21 14a8 8 0 11-2.34-5.66" />
                                        </svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.orders.forceDelete', $order->id) }}" method="POST" class="inline-block" onsubmit="return confirm('CẢNH BÁO: Đơn hàng sẽ bị xóa vĩnh viễn khỏi hệ thống và không thể khôi phục!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition-colors" title="Xóa vĩnh viễn">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 text-slate-500 hover:text-indigo-600 rounded-lg hover:bg-slate-100 transition-colors" title="Xem chi tiết">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                @if(in_array($order->status, ['pending', 'processing']))
                                <a href="{{ route('admin.orders.edit', $order->id) }}" class="p-2 text-slate-500 hover:text-amber-600 rounded-lg hover:bg-slate-100 transition-colors" title="Chỉnh sửa thông tin">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @endif

                                @if(in_array($order->status, ['pending', 'cancelled']))
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tạm đơn hàng #{{ $order->id }} này không?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition-colors" title="Xóa tạm đơn hàng">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 px-6 text-center text-slate-400 text-sm">Không tìm thấy đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>

@endsection
