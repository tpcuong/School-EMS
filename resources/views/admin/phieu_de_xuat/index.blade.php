@extends('layouts.master')

@section('page_title', 'Quản lý Phiếu Đề Xuất')

@section('content')
<div x-data="crudModal()" class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Phiếu Đề Xuất</h1>
            <p class="text-slate-500 mt-1 text-sm">Theo dõi và xử lý các đề xuất mua sắm, bảo trì thiết bị từ giáo viên.</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.phieu_de_xuat.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tên giáo viên, nội dung..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
            </div>

            <div class="sm:w-56">
                <select name="to_bo_mon_id" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Tất cả tổ --</option>
                    @foreach($toBoMons as $to)
                        <option value="{{ $to->id }}" {{ request('to_bo_mon_id') == $to->id ? 'selected' : '' }}>{{ $to->ten_to }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:w-48 relative">
                <span class="absolute text-[10px] uppercase font-bold text-slate-400 -top-2 left-3 bg-white px-1">Ngày lập</span>
                <input type="date" name="ngay_lap" value="{{ request('ngay_lap') }}" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm mt-1 text-slate-700">
            </div>
          
            <div class="flex gap-2 items-end">
                <button type="submit" class="px-5 py-2 mt-1 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                <a href="{{ route('admin.phieu_de_xuat.index') }}" class="px-4 py-2 mt-1 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                  <i class="fa-solid fa-rotate-right"></i>
              </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[900px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50">Mã ĐX</th>
                        <th class="px-6 py-4 bg-slate-50">Giáo viên</th>
                        <th class="px-6 py-4 bg-slate-50">Tổ bộ môn</th>
                        <th class="px-6 py-4 bg-slate-50">Ngày gửi</th>
                        <th class="px-6 py-4 bg-slate-50">Nội dung tóm tắt</th>
                        <th class="px-6 py-4 text-right bg-slate-50">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($phieuDeXuats as $phieu)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4 font-bold font-mono text-slate-600">#DX-{{ str_pad($phieu->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $phieu->nguoiDung->ten ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-medium text-slate-600">{{ $phieu->toBoMon->ten_to ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-medium text-slate-600">{{ \Carbon\Carbon::parse($phieu->ngay_lap)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-slate-500 truncate max-w-[200px]" title="{{ $phieu->ghi_chu_de_xuat }}">{{ $phieu->ghi_chu_de_xuat }}</td>
                        <td class="px-6 py-4 text-right space-x-1">
                            <a href="{{ route('admin.phieu_de_xuat.show', $phieu->id) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <i class="fa-regular fa-eye text-sm"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                <i class="fa-solid fa-file-invoice text-3xl text-slate-300"></i>
                            </div>
                            <h3 class="text-slate-800 font-bold mb-1">Không có dữ liệu</h3>
                            <p class="text-slate-500 text-sm">Chưa có phiếu đề xuất nào.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($phieuDeXuats->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">
            
            <div class="text-center md:text-left">
                <p class="text-sm text-slate-500 font-medium">
                    Hiển thị từ <span class="font-bold text-slate-800">{{ $phieuDeXuats->firstItem() }}</span> 
                    đến <span class="font-bold text-slate-800">{{ $phieuDeXuats->lastItem() }}</span> 
                    trong <span class="font-bold text-blue-600">{{ $phieuDeXuats->total() }}</span> kết quả
                </p>
            </div>

            <div class="flex items-center gap-1.5 flex-wrap justify-center">
                
                @if ($phieuDeXuats->onFirstPage())
                    <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </span>
                @else
                    <a href="{{ $phieuDeXuats->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </a>
                @endif

                @php
                    $currentPage = $phieuDeXuats->currentPage();
                    $lastPage = $phieuDeXuats->lastPage();
                    $links = [];
                    
                    if ($lastPage <= 5) {
                        for ($i = 1; $i <= $lastPage; $i++) { $links[] = $i; }
                    } else {
                        if ($currentPage <= 3) {
                            $links = [1, 2, 3, 4, '...', $lastPage];
                        } elseif ($currentPage >= $lastPage - 2) {
                            $links = [1, '...', $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage];
                        } else {
                            $links = [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $lastPage];
                        }
                    }
                @endphp

                @foreach ($links as $link)
                    @if ($link === '...')
                        <span class="w-9 h-9 flex items-center justify-center text-slate-400 font-bold tracking-widest">...</span>
                    @elseif ($link == $currentPage)
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold shadow-md shadow-blue-500/30">
                            {{ $link }}
                        </span>
                    @else
                        <a href="{{ $phieuDeXuats->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                            {{ $link }}
                        </a>
                    @endif
                @endforeach

                @if ($phieuDeXuats->hasMorePages())
                    <a href="{{ $phieuDeXuats->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                @else
                    <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection