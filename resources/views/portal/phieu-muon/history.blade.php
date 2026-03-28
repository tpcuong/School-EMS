@extends('layouts.portal')

@section('title', 'Lịch sử mượn - Giáo viên')

@section('content')
<div class="max-w-7xl mx-auto space-y-8 px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">
                Lịch sử mượn thiết bị
            </h1>
            <p class="text-sm text-slate-500 mt-1">Theo dõi các phiếu mượn và trả của bạn</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('portal.dashboard') }}" class="px-6 py-2.5 bg-slate-100 text-slate-700 font-semibold rounded-xl hover:bg-slate-200 transition-colors inline-flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                Quay lại Dashboard
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="flex items-center gap-3 flex-1 max-w-md">
                <i class="fa-solid fa-calendar text-slate-400 text-xl"></i>
                <select class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option>Tất cả thời gian</option>
                    <option>Tuần này</option>
                    <option>Tháng này</option>
                    <option>3 tháng gần nhất</option>
                </select>
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Tìm: {{ $phieuMuons->total() }} phiếu</span>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[13px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="px-8 py-5">Mã phiếu</th>
                        <th class="px-6 py-5">Ngày mượn / trả</th>
                        <th class="px-8 py-5">Thiết bị</th>
                        <th class="px-6 py-5">Trạng thái</th>
                        <th class="px-8 py-5 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($phieuMuons as $pm)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-6 font-mono font-bold text-blue-600">
                            {{ $pm->ma_phieu ?? 'PM-' . $pm->id }}
                        </td>
                        <td class="px-6 py-6">
                            <div class="font-medium text-slate-900">{{ $pm->ngay_muon ? \Carbon\Carbon::parse($pm->ngay_muon)->format('d/m/Y') : '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $pm->ngay_tra ? \Carbon\Carbon::parse($pm->ngay_tra)->format('d/m/Y') : '-' }}</div>
                        </td>
                        <td class="px-8 py-6">
                            @if($pm->thietBis && $pm->thietBis->count())
                                <div class="space-y-1">
                                    @foreach($pm->thietBis->take(3) as $tb)
                                        <div class="flex items-center gap-2 text-slate-700 truncate">
                                            <span class="font-mono text-xs text-slate-500">{{ $tb->ma_thiet_bi }}</span>
                                            {{ $tb->ten_thiet_bi }}
                                        </div>
                                    @endforeach
                                    @if($pm->thietBis->count() > 3)
                                        <div class="text-xs text-slate-400">+{{ $pm->thietBis->count() - 3 }} thiết bị khác</div>
                                    @endif
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-6">
                            @if($pm->trang_thai)
                                @php $status = $pm->trang_thai; @endphp
                                @if($status->value == 'cho_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-sm">
                                        <i class="fa-solid fa-clock text-xs"></i> Chờ duyệt
                                    </span>
                                @elseif($status->value == 'da_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shadow-sm">
                                        <i class="fa-solid fa-hand-holding text-xs"></i> Đang mượn
                                    </span>
                                @elseif($status->value == 'da_tra')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                                        <i class="fa-solid fa-check text-xs"></i> Đã trả
                                    </span>
                                @endif
                            @endif
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                <a href="{{ route('portal.phieu-muon.edit', $pm->id) }}" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-colors">
                                    <i class="fa-solid fa-edit text-sm"></i>
                                </a>
                                <a href="#" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-500">
                            <i class="fa-solid fa-clipboard-list text-4xl mb-4 block"></i>
                            Chưa có phiếu mượn nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 pb-6 border-t border-slate-200">
            {{ $phieuMuons->links() }}
        </div>
    </div>
</div>
@endsection

