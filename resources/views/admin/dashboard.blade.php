@extends('layouts.master')

@section('page_title', 'Tổng quan Hệ thống')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Dashboard {{ $isAdmin ? 'Quản trị' : 'Cán bộ Thiết bị' }}
            </h1>
            <p class="text-slate-500 mt-1 text-sm">
                {{ $isAdmin ? 'Giám sát toàn cục tài nguyên và hoạt động của trường học.' : 'Giám sát tài nguyên thiết bị thuộc tổ bộ môn của bạn.' }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if($isAdmin)
            <a href="{{ route('admin.nguoi_dung.create') }}" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 font-medium text-sm rounded-xl shadow-sm hover:bg-slate-50 hover:text-blue-600 transition-all flex items-center gap-2">
                <i class="fa-solid fa-user-plus text-slate-400"></i>
                Cấp tài khoản
            </a>
            @endif
            <a href="{{ route('admin.phieu_nhap.create') }}" class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-medium text-sm rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center gap-2 transform hover:-translate-y-0.5">
                <i class="fa-solid fa-plus"></i>
                Nhập thiết bị mới
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 flex flex-col justify-between group hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tổng Thiết Bị</p>
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ number_format($tongThietBi) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-boxes-stacked text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                @if($thietBiMoi > 0)
                <span class="inline-flex items-center gap-1 text-emerald-600 font-medium bg-emerald-50 px-2 py-0.5 rounded-md">
                    <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> +{{ $thietBiMoi }}
                </span>
                <span class="text-slate-400 ml-2 text-xs">nhập kho tháng này</span>
                @else
                <span class="text-slate-400 text-xs">Chưa có thiết bị mới tháng này</span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 flex flex-col justify-between group hover:border-purple-300 transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wide mb-1">{{ $isAdmin ? 'Nhân Sự & Tổ' : 'Nhân sự Tổ' }}</p>
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ $tongToBoMon }} <span class="text-lg text-slate-400 font-medium">tổ</span></h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-sitemap text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-slate-600">
                <span class="font-medium text-slate-800">{{ $tongGiaoVien }}</span> <span class="ml-1 text-xs">Giáo viên</span>
                <span class="mx-2 text-slate-300">|</span>
                <span class="font-medium text-slate-800">{{ $tongCanBo }}</span> <span class="ml-1 text-xs">Cán bộ</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 flex flex-col justify-between group hover:border-amber-300 transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wide mb-1">Phiếu Mượn</p>
                    <h3 class="text-3xl font-extrabold text-slate-800">{{ number_format($tongPhieuMuon) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-file-signature text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-slate-600">
                @if($phieuChoDuyet > 0)
                <a href="{{ route('admin.phieu_muon.index', ['trang_thai' => 'cho_duyet']) }}" class="inline-flex items-center gap-1.5 text-amber-700 font-bold bg-amber-100/80 px-2.5 py-1 rounded-lg hover:bg-amber-200 transition-colors border border-amber-200">
                    <i class="fa-regular fa-bell animate-pulse"></i> {{ $phieuChoDuyet }} phiếu chờ duyệt
                </a>
                @else
                <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-200">
                     Đã xử lý tất cả
                </span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 flex flex-col justify-between group hover:border-red-300 transition-colors">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wide mb-1">Cần Bảo Trì / Hủy</p>
                    <h3 class="text-3xl font-extrabold text-red-600">{{ number_format($tongCanBaoTri) }}</h3>
                    <p class="text-[11px] font-medium text-slate-500 mt-1.5">
                        Hỏng: {{ number_format($thietBiHuHong) }} <span class="mx-1 text-slate-300">|</span> 
                        Sửa: {{ number_format($thietBiDangSua) }} <span class="mx-1 text-slate-300">|</span> 
                        Thanh lý: {{ number_format($thietBiCanThanhLy) }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-screwdriver-wrench text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-slate-600">
                <a href="{{ route('admin.thiet_bi.index') }}" class="text-xs font-medium text-blue-600 hover:underline flex items-center gap-1">
                    Xem danh sách để xử lý <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-blue-500 text-sm"></i>
                        Hoạt động Mượn / Trả gần đây
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">5 giao dịch mới nhất trên hệ thống.</p>
                </div>
                <a href="{{ route('admin.phieu_muon.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors">Xem tất cả</a>
            </div>
            
            @if($phieuMuonGanDay->count() > 0)
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left whitespace-nowrap">
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($phieuMuonGanDay as $pm)
                            <tr class="hover:bg-slate-50/50 transition-colors group cursor-pointer" onclick="window.location='{{ route('admin.phieu_muon.index', ['search' => $pm->ma_phieu ?? $pm->id]) }}'">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                                            {{ mb_substr($pm->nguoiMuon->ten ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $pm->nguoiMuon->ten ?? 'Người dùng không xác định' }}</p>
                                            <p class="text-[11px] text-slate-500 font-medium">{{ $pm->toBoMon->ten_to ?? '---' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                                        {{ \Carbon\Carbon::parse($pm->created_at)->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($pm->trang_thai->value === 'cho_duyet')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Chờ duyệt</span>
                                    @elseif($pm->trang_thai->value === 'da_duyet')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Đang mượn</span>
                                    @elseif($pm->trang_thai->value === 'da_tra')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đã trả</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Từ chối/Hủy</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4 border border-slate-200">
                        <i class="fa-solid fa-file-invoice text-2xl text-slate-400"></i>
                    </div>
                    <h4 class="text-slate-700 font-bold mb-1">Chưa có giao dịch nào</h4>
                    <p class="text-slate-500 text-sm max-w-sm">Hệ thống sẽ hiển thị các yêu cầu mượn/trả mới nhất tại đây.</p>
                </div>
            @endif
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 mb-1">{{ $bieuDoTieuDe }}</h3>
            <p class="text-xs text-slate-500 mb-6">{{ $bieuDoPhu }}</p>
            
            <div class="space-y-5 flex-1">
                @forelse($bieuDoData as $index => $item)
                <div class="group cursor-pointer">
                    <div class="flex justify-between items-end mb-2">
                        <span class="text-[13px] font-semibold text-slate-700 flex items-center gap-2">
                            <i class="fa-solid fa-caret-right text-slate-400"></i> {{ $item->label }}
                        </span>
                        <span class="text-sm font-bold text-slate-800">{{ number_format($item->count) }} <span class="text-xs text-slate-400 font-normal">máy</span></span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="{{ $colors[$index % count($colors)] }} h-full rounded-full transition-all duration-1000" style="width: {{ $item->percent }}%"></div>
                    </div>
                </div>
                @empty
                <div class="text-center text-sm text-slate-500 py-4">Chưa có thiết bị nào trong kho.</div>
                @endforelse
            </div>
            
            <a href="{{ route('admin.thiet_bi.index') }}" class="mt-6 w-full py-2.5 border border-slate-200 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:text-slate-800 transition-colors text-center block">
                Quản lý kho thiết bị
            </a>
        </div>
    </div>
</div>
@endsection