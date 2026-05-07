@extends('layouts.master')

@section('page_title', 'Danh sách Tổ bộ môn')

@section('content')
<div x-data="crudModal()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Tổ bộ môn</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý danh sách các khoa, phòng ban trong trường học.</p>
        </div>
        <a href="{{ route('admin.to_bo_mon.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <i class="fa-solid fa-plus text-sm"></i> Thêm Tổ Mới
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-5 py-4 rounded-xl border border-emerald-200 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 text-red-700 px-5 py-4 rounded-xl border border-red-200 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.to_bo_mon.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Tìm kiếm tên tổ hoặc mô tả..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                <a href="{{ route('admin.to_bo_mon.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50 w-1/3">Tên Tổ Bộ Môn</th>
                        <th class="px-6 py-4 bg-slate-50">Mô tả chi tiết</th>
                        <th class="px-6 py-4 text-center bg-slate-50 w-32">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($toBoMons as $tbm)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $tbm->ten_to }}</td>
                            <td class="px-6 py-4 text-slate-600 truncate max-w-md" title="{{ $tbm->mo_ta }}">
                                {{ $tbm->mo_ta ?: '—' }}
                            </td>
                            <td class="px-6 py-4 text-center space-x-1">
                                <a href="{{ route('admin.to_bo_mon.edit', $tbm->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" title="Sửa">
                                    <i class="fa-solid fa-pen-to-square text-sm"></i>
                                </a>
                                <button type="button" @click="openDeleteModal('{{ route('admin.to_bo_mon.destroy', $tbm->id) }}', 'Xác nhận xóa', 'Bạn có chắc chắn muốn xóa tổ bộ môn này?')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                    <i class="fa-solid fa-folder-open text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-slate-500 font-medium text-sm">Không tìm thấy tổ bộ môn nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($toBoMons->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                
                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500 font-medium">
                        Hiển thị từ <span class="font-bold text-slate-800">{{ $toBoMons->firstItem() }}</span> 
                        đến <span class="font-bold text-slate-800">{{ $toBoMons->lastItem() }}</span> 
                        trong <span class="font-bold text-blue-600">{{ $toBoMons->total() }}</span> kết quả
                    </p>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap justify-center">
                    
                    @if ($toBoMons->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $toBoMons->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    @php
                        $currentPage = $toBoMons->currentPage();
                        $lastPage = $toBoMons->lastPage();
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
                            <a href="{{ $toBoMons->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                {{ $link }}
                            </a>
                        @endif
                    @endforeach

                    @if ($toBoMons->hasMorePages())
                        <a href="{{ $toBoMons->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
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
            modalTitle: 'Xác nhận xóa',
            modalMessage: 'Bạn có chắc chắn muốn xóa dữ liệu này?',
            openDeleteModal(url, title, message) {
                this.deleteUrl = url;
                if(title) this.modalTitle = title;
                if(message) this.modalMessage = message;
                this.showDeleteModal = true;
            }
        }
    }
</script>
@endsection