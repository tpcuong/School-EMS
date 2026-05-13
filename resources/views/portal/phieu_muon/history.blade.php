@extends('layouts.portal')

@section('title', 'Lịch sử mượn thiết bị')

@section('content')
<div class="max-w-7xl mx-auto space-y-4" x-data="{ showDeleteModal: false, deleteUrl: '', modalTitle: '', modalMessage: '' }">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Lịch sử mượn thiết bị</h1>
            <p class="text-sm text-slate-500 mt-1">Danh sách các thiết bị bạn đã mượn và tình trạng xử lý phiếu.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('portal.dashboard') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors shadow-sm">
                Trở về
            </a>
            <a href="{{ route('portal.phieu_muon.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus"></i> Đăng ký mượn thiết bị
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 rounded-t-xl">
            <form action="{{ route('portal.phieu_muon.history') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="flex flex-1 items-center gap-3">
                    <div class="relative w-full max-w-md">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên bài dạy hoặc tên thiết bị..." class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-colors shadow-sm">
                    </div>
                    
                    <button type="submit" class="px-4 py-2 bg-slate-800 text-white font-semibold rounded-lg text-sm hover:bg-slate-900 transition-colors shadow-sm whitespace-nowrap">
                        Tìm kiếm
                    </button>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-4 w-full sm:w-auto">
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest hidden lg:block">Trạng thái:</label>
                        <select name="trang_thai" onchange="this.form.submit()" class="pl-3 pr-8 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500/20 outline-none cursor-pointer hover:border-slate-300 transition-colors shadow-sm">
                            <option value="">Tất cả trạng thái</option>
                            <option value="cho_duyet" {{ request('trang_thai') == 'cho_duyet' ? 'selected' : '' }}>Chờ duyệt</option>
                            <option value="da_duyet" {{ request('trang_thai') == 'da_duyet' ? 'selected' : '' }}>Đang mượn</option>
                            <option value="da_tra" {{ request('trang_thai') == 'da_tra' ? 'selected' : '' }}>Đã trả</option>
                            <option value="tu_choi" {{ request('trang_thai') == 'tu_choi' ? 'selected' : '' }}>Bị từ chối</option>
                        </select>
                    </div>
                    <div class="text-sm text-slate-500 whitespace-nowrap">
                        Tìm thấy <span class="font-bold text-slate-900">{{ $phieuMuons->total() }}</span> phiếu
                    </div>
                </div>
                
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[1000px]">
                <thead>
                    <tr class="text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="px-4 py-4 w-24">Mã Phiếu</th>
                        <th class="px-4 py-4 min-w-[180px]">Tên bài dạy</th>
                        <th class="px-4 py-4 min-w-[200px]">Thiết bị mượn</th>
                        <th class="px-4 py-4 text-center">Ngày mượn</th>
                        <th class="px-4 py-4 text-center w-32">Trạng thái</th>
                        <th class="px-4 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($phieuMuons as $phieu)
                    <tr class="hover:bg-slate-50/80 transition-colors">

                        <td class="px-4 py-4 font-bold text-slate-800">
                            #{{ $phieu->ma_phieu ?? 'PM-'.$phieu->id }}
                        </td>

                        <td class="px-4 py-4 text-slate-800 font-medium">
                            <div class="truncate max-w-[200px]" title="{{ $phieu->thietBis->first()?->pivot->ly_do ?? '---' }}">
                                {{ $phieu->thietBis->first()?->pivot->ly_do ?? '---' }}
                            </div>
                        </td>

                        <td class="px-4 py-4 text-slate-600 font-medium">
                            <div class="flex flex-col">
                                @foreach($phieu->thietBis->take(2) as $tb)
                                    <span class="truncate max-w-[220px]">{{ $tb->ten_thiet_bi }}</span>
                                @endforeach
                                @if($phieu->thietBis->count() > 2)
                                    <span class="text-[11px] text-blue-500 mt-0.5 font-semibold">+ {{ $phieu->thietBis->count() - 2 }} thiết bị khác</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-4 py-4 text-slate-600 font-medium text-center">
                            {{ $phieu->ngay_muon?->format('d/m/Y') ?? '---' }}
                        </td>

                        <td class="px-4 py-4 text-center">
                            @switch($phieu->trang_thai?->value)
                                @case('cho_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Chờ duyệt
                                    </span>
                                    @break
                                @case('da_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-600 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Đang mượn
                                    </span>
                                    @break
                                @case('da_tra')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Đã trả
                                    </span>
                                    @break
                                @case('tu_choi')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Bị từ chối
                                    </span>
                                    @break
                                @default
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-50 text-slate-500 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> ---
                                    </span>
                            @endswitch
                        </td>

                        <td class="px-4 py-4 text-right">
                            <div class="flex justify-end items-center gap-1.5">
                                <a href="{{ route('portal.phieu_muon.show', $phieu->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Xem chi tiết">
                                    <i class="fa-regular fa-eye text-sm"></i>
                                </a>
                                
                                @if($phieu->trang_thai?->value === 'cho_duyet')
                                    <a href="{{ route('portal.phieu_muon.edit', $phieu->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-amber-50 hover:text-amber-500 transition-colors" title="Chỉnh sửa phiếu">
                                        <i class="fa-regular fa-pen-to-square text-sm"></i>
                                    </a>

                                    <button type="button" 
                                        @click="
                                            showDeleteModal = true; 
                                            deleteUrl = '{{ route('portal.phieu_muon.destroy', $phieu->id) }}'; 
                                            modalTitle = 'Xóa phiếu mượn'; 
                                            modalMessage = 'Bạn có chắc chắn muốn xóa phiếu #{{ $phieu->ma_phieu ?? 'PM-'.$phieu->id }} không? Thao tác này không thể hoàn tác.';
                                        "
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hủy phiếu">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-16 text-center text-slate-500">
                            Bạn chưa có lịch sử mượn thiết bị nào hoặc không tìm thấy kết quả.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($phieuMuons->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 bg-white rounded-b-xl">
            {{ $phieuMuons->links() }}
        </div>
        @endif

    </div>
    @include('components.delete-modal')
</div>
@endsection