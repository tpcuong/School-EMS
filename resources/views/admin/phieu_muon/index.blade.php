@extends('layouts.master')

@section('page_title', 'Quản lý Phiếu mượn')

@section('content')
<div x-data="crudModal()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Mượn / Trả</h1>
            <p class="text-sm text-slate-500 mt-1">Theo dõi, xét duyệt và quản lý các yêu cầu mượn thiết bị.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-5 py-4 rounded-xl border border-emerald-200 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.phieu_muon.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo mã phiếu hoặc tên giáo viên..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
            </div>
            
            <div class="sm:w-56">
                <select name="trang_thai" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="cho_duyet" {{ request('trang_thai') == 'cho_duyet' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="da_duyet" {{ request('trang_thai') == 'da_duyet' ? 'selected' : '' }}>Đang mượn</option>
                    <option value="da_tra" {{ request('trang_thai') == 'da_tra' ? 'selected' : '' }}>Đã trả</option>
                    <option value="tu_choi" {{ request('trang_thai') == 'tu_choi' ? 'selected' : '' }}>Từ chối</option>
                </select>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                <a href="{{ route('admin.phieu_muon.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[900px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50">Mã Phiếu</th>
                        <th class="px-6 py-4 bg-slate-50">Người Mượn</th>
                        <th class="px-6 py-4 bg-slate-50">Tổ Bộ Môn</th>
                        <th class="px-6 py-4 bg-slate-50">Ngày Mượn</th>
                        <th class="px-6 py-4 bg-slate-50">Ngày Trả</th> 
                        <th class="px-6 py-4 bg-slate-50">Trạng Thái</th>
                        <th class="px-6 py-4 text-right bg-slate-50">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($phieuMuons as $pm)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $pm->ma_phieu ?? '#PM-'.$pm->id }}</td>
                            <td class="px-6 py-4"><p class="font-bold text-slate-900">{{ $pm->nguoiMuon->ten ?? 'Không xác định' }}</p></td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ $pm->toBoMon->ten_to ?? '---' }}</td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ \Carbon\Carbon::parse($pm->ngay_muon)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ $pm->ngay_tra ? \Carbon\Carbon::parse($pm->ngay_tra)->format('d/m/Y') : '---' }}</td>
                            <td class="px-6 py-4">
                                @if($pm->trang_thai->value === 'cho_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Chờ duyệt
                                    </span>
                                @elseif($pm->trang_thai->value === 'da_duyet')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> Đang mượn
                                    </span>
                                @elseif($pm->trang_thai->value === 'da_tra')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Đã trả
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Từ chối/Hủy
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                
                                @if($pm->trang_thai->value === 'cho_duyet')
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.phieu_muon.show', $pm->id) }}" title="Xem chi tiết" class="w-8 h-8 rounded-lg flex items-center justify-center text-blue-600 bg-blue-50 border border-blue-200 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                            <i class="fa-regular fa-eye text-sm font-bold"></i>
                                        </a>

                                        @if(Auth::user()->vai_tro->value === 'admin' || Auth::user()->can('duyetPhieu', $pm))
                                            <form action="{{ route('admin.phieu_muon.duyet', $pm->id) }}" method="POST" class="m-0">
                                                @csrf @method('PATCH') <input type="hidden" name="action" value="approve">
                                                <button type="submit" title="Duyệt phiếu" class="w-8 h-8 rounded-lg flex items-center justify-center text-emerald-600 bg-emerald-50 border border-emerald-200 hover:bg-emerald-500 hover:text-white transition-all shadow-sm">
                                                    <i class="fa-solid fa-check text-sm font-bold"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.phieu_muon.duyet', $pm->id) }}" method="POST" class="m-0">
                                                @csrf @method('PATCH') <input type="hidden" name="action" value="reject">
                                                <button type="submit" title="Từ chối phiếu" class="w-8 h-8 rounded-lg flex items-center justify-center text-red-600 bg-red-50 border border-red-200 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                                    <i class="fa-solid fa-xmark text-sm font-bold"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.phieu_muon.show', $pm->id) }}" title="Xem chi tiết" class="w-8 h-8 rounded-lg flex items-center justify-center text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                            <i class="fa-regular fa-eye text-sm"></i>
                                        </a>
                                        @if(Auth::user()->vai_tro->value === 'admin' || Auth::user()->can('update', $pm))
                                            <a href="{{ route('admin.phieu_muon.edit', $pm->id) }}" title="Chỉnh sửa" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition-colors">
                                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                                            </a>
                                        @endif
                                        @if(Auth::user()->vai_tro->value === 'admin' || Auth::user()->can('delete', $pm))
                                            <button type="button" @click="openDeleteModal('{{ route('admin.phieu_muon.destroy', $pm->id) }}', 'Xóa phiếu mượn', 'Dữ liệu phiếu mượn này sẽ bị xóa vĩnh viễn.')" title="Xóa phiếu" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                    <i class="fa-solid fa-file-invoice text-3xl text-slate-300"></i>
                                </div>
                                <h3 class="text-slate-800 font-bold mb-1">Không có dữ liệu</h3>
                                <p class="text-slate-500 text-sm">Chưa có phiếu mượn nào khớp với điều kiện lọc.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($phieuMuons->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500 font-medium">
                        Hiển thị từ <span class="font-bold text-slate-800">{{ $phieuMuons->firstItem() }}</span> 
                        đến <span class="font-bold text-slate-800">{{ $phieuMuons->lastItem() }}</span> 
                        trong <span class="font-bold text-blue-600">{{ $phieuMuons->total() }}</span> kết quả
                    </p>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap justify-center">
                    @if ($phieuMuons->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $phieuMuons->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    @php
                        $currentPage = $phieuMuons->currentPage();
                        $lastPage = $phieuMuons->lastPage();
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
                            <a href="{{ $phieuMuons->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                {{ $link }}
                            </a>
                        @endif
                    @endforeach

                    @if ($phieuMuons->hasMorePages())
                        <a href="{{ $phieuMuons->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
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

    @include('components.delete-modal')
</div>

<script>
    function crudModal() {
        return {
            showDeleteModal: false,
            deleteUrl: '',
            modalTitle: '',
            modalMessage: '',
            openDeleteModal(url, title, message) {
                this.deleteUrl = url;
                this.modalTitle = title;
                this.modalMessage = message;
                this.showDeleteModal = true;
            }
        }
    }
</script>
@endsection