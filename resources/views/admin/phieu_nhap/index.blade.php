@extends('layouts.master')

@section('page_title', 'Phiếu Nhập Kho')

@section('content')
<div x-data="crudModal()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Phiếu Nhập Kho</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý lịch sử đưa thiết bị mới vào hệ thống.</p>
        </div>
        @if(Auth::user()->vai_tro->value === 'admin')
        <a href="{{ route('admin.phieu_nhap.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <i class="fa-solid fa-plus text-sm"></i> Lập Phiếu Nhập
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-5 py-4 rounded-xl border border-emerald-200 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.phieu_nhap.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm mã phiếu hoặc người lập..." class="w-full pl-10 pr-4 py-2 mt-1 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400"></i>
            </div>

            <div class="sm:w-48">
                <select name="to_bo_mon_id" class="w-full px-4 py-2 mt-1 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Tất cả các tổ --</option>
                    @foreach($toBoMons as $tbm)
                        <option value="{{ $tbm->id }}" {{ request('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>
                            {{ $tbm->ten_to }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:w-36 relative">
                <span class="absolute text-[10px] uppercase font-bold text-slate-400 -top-2 left-3 bg-white px-1">Từ ngày</span>
                <input type="date" name="tu_ngay" value="{{ request('tu_ngay') }}" class="w-full px-4 py-2 mt-1 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm text-slate-700">
            </div>

            <div class="sm:w-36 relative">
                <span class="absolute text-[10px] uppercase font-bold text-slate-400 -top-2 left-3 bg-white px-1">Đến ngày</span>
                <input type="date" name="den_ngay" value="{{ request('den_ngay') }}" class="w-full px-4 py-2 mt-1 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm text-slate-700">
            </div>

            <div class="flex gap-2 items-end">
                <button type="submit" class="px-5 py-2 mt-1 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                @if(request('search') || request('to_bo_mon_id') || request('tu_ngay') || request('den_ngay'))
                <a href="{{ route('admin.phieu_nhap.index') }}" class="px-4 py-2 mt-1 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
                @endif
            </div>
            <a href="{{ route('admin.phieu_nhap.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center mt-1">
                    <i class="fa-solid fa-rotate-right"></i>
            </a>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50">Mã Phiếu</th>
                        <th class="px-6 py-4 bg-slate-50">Người Lập</th>
                        <th class="px-6 py-4 bg-slate-50">Tổ Nhận</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Ngày Nhập</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Số lượng TB</th>
                        <th class="px-6 py-4 text-right bg-slate-50">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($phieuNhaps as $pn)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4 font-mono font-bold text-slate-600">#PN-{{ str_pad($pn->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $pn->nguoiDung->ten ?? '—' }}</td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ $pn->toBoMon->ten_to ?? '—' }}</td>
                            <td class="px-6 py-4 text-center font-medium">{{ \Carbon\Carbon::parse($pn->ngay_nhap)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                                    {{ $pn->thietBis->count() }} thiết bị
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                <a href="{{ route('admin.phieu_nhap.show', $pn->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" title="Xem chi tiết">
                                    <i class="fa-regular fa-eye text-sm"></i>
                                </a>
                                @if(Auth::user()->vai_tro->value === 'admin')
                                <a href="{{ route('admin.phieu_nhap.edit', $pn->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors inline-flex items-center justify-center" title="Sửa phiếu">
                                    <i class="fa-solid fa-pen-to-square text-sm"></i>
                                </a>
                                <button @click="openDeleteModal('{{ route('admin.phieu_nhap.destroy', $pn->id) }}', 'Xóa phiếu nhập', 'Bạn có chắc chắn muốn xóa phiếu nhập này? Các thiết bị sẽ bị gỡ khỏi phiếu.')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                                @endif                           
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                    <i class="fa-solid fa-file-invoice text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-slate-500 font-medium text-sm">Không tìm thấy phiếu nhập kho nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($phieuNhaps->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">

                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500 font-medium">
                        Hiển thị từ <span class="font-bold text-slate-800">{{ $phieuNhaps->firstItem() }}</span> 
                        đến <span class="font-bold text-slate-800">{{ $phieuNhaps->lastItem() }}</span> 
                        trong <span class="font-bold text-blue-600">{{ $phieuNhaps->total() }}</span> kết quả
                    </p>
                </div>


                <div class="flex items-center gap-1.5 flex-wrap justify-center">
       
                    @if ($phieuNhaps->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $phieuNhaps->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    @php
                        $currentPage = $phieuNhaps->currentPage();
                        $lastPage = $phieuNhaps->lastPage();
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
                            <a href="{{ $phieuNhaps->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                {{ $link }}
                            </a>
                        @endif
                    @endforeach

                    @if ($phieuNhaps->hasMorePages())
                        <a href="{{ $phieuNhaps->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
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