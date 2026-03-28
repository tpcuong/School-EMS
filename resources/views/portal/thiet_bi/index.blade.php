@extends('layouts.portal')

@section('title', 'Kho Thiết bị Tổ Bộ Môn')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Kho Thiết bị & Dụng cụ
            </h1>
            <p class="text-sm text-slate-500 mt-1 font-medium">Danh sách thiết bị thuộc tổ {{ auth()->user()->toBoMon->ten_to ?? 'của bạn' }} và kho dùng chung toàn trường.</p>
        </div>
        <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-5 py-2.5 rounded-xl shadow-sm hover:bg-slate-50 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Trở về Bảng điều khiển
        </a>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
        <form action="{{ route('portal.thiet_bi.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm mã hoặc tên thiết bị..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700 font-medium">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400"></i>
            </div>
            
            <div class="sm:w-56">
                <select name="phan_loai" onchange="this.form.submit()" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700 font-medium">
                    <option value="">-- Tất cả phân loại --</option>
                    @foreach(\App\Enums\PhanLoaiThietBiEnum::cases() as $pl)
                        <option value="{{ $pl->value }}" {{ request('phan_loai') == $pl->value ? 'selected' : '' }}>
                            {{ $pl->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-blue-600 text-white font-bold rounded-xl text-sm transition-colors hidden sm:block shadow-sm">
                Tìm kiếm
            </button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[12px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="px-6 py-4">Mã TB</th>
                        <th class="px-6 py-4">Tên Thiết Bị</th>
                        <th class="px-6 py-4">Phân Loại</th>
                        <th class="px-6 py-4">Tổ Bộ Môn</th>
                        <th class="px-6 py-4">Trạng Thái</th>
                        <th class="px-6 py-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($thietBis as $tb)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $tb->ma_thiet_bi }}</td>
                        
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $tb->ten_thiet_bi }}</td>
                        
                        <td class="px-6 py-4 font-medium text-slate-500">{{ $tb->phan_loai->label() }}</td>
                        
                       <td class="px-6 py-4">
                            @if($tb->to_bo_mon_id == 1)
                                <span class="font-medium text-slate-600">Thiết bị dùng chung</span>
                            @else
                                <span class="font-medium text-slate-600">{{ $tb->toBoMon->ten_to ?? '---' }}</span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4">
                            @if($tb->trang_thai->value === 'san_sang')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sẵn sàng
                                </span>
                            @elseif($tb->trang_thai->value === 'dang_muon')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Đang mượn
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Hư hỏng
                                </span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 text-right">
                            @if($tb->trang_thai->value === 'san_sang')
                                <button class="px-4 py-2 bg-blue-50 text-blue-600 font-bold rounded-lg text-xs hover:bg-blue-600 hover:text-white transition-colors">
                                    <i class="fa-solid fa-plus mr-1"></i> Mượn
                                </button>
                            @else
                                <span class="text-xs text-slate-400 font-medium italic">Không khả dụng</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                <i class="fa-solid fa-box-open text-3xl text-slate-300"></i>
                            </div>
                            <h3 class="text-slate-800 font-bold mb-1">Kho thiết bị trống</h3>
                            <p class="text-slate-500 text-sm">Không tìm thấy thiết bị nào khớp với yêu cầu của bạn.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
       @if($thietBis->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-white rounded-b-3xl flex items-center justify-between">
                <div class="flex-1 flex justify-start">
                    @if ($thietBis->onFirstPage())
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-200 bg-slate-50 text-slate-400 text-sm font-semibold rounded-xl cursor-not-allowed">
                            <i class="fa-solid fa-arrow-left"></i> Trước
                        </span>
                    @else
                        <a href="{{ $thietBis->previousPageUrl() }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-blue-600 text-sm font-semibold rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-arrow-left"></i> Trước
                        </a>
                    @endif
                </div>
                <div class="hidden sm:block text-center">
                    <p class="text-sm text-slate-500 font-medium bg-slate-50 px-4 py-2 rounded-lg border border-slate-100">
                        Trang <span class="font-bold text-slate-900">{{ $thietBis->currentPage() }}</span> / {{ $thietBis->lastPage() }}                     
                    </p>
                </div>
                <div class="flex-1 flex justify-end">
                    @if ($thietBis->hasMorePages())
                        <a href="{{ $thietBis->nextPageUrl() }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-blue-600 text-sm font-semibold rounded-xl shadow-sm transition-colors">
                            Tiếp <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-200 bg-slate-50 text-slate-400 text-sm font-semibold rounded-xl cursor-not-allowed">
                            Tiếp <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection