@extends('layouts.master')

@section('page_title', 'Danh sách Thiết bị')

@section('content')
<div x-data="crudModal()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Thiết bị</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý danh mục máy móc, thiết bị theo từng tổ bộ môn.</p>
        </div>
        @if(auth()->user()->vai_tro->value === 'admin')
        <a href="{{ route('admin.thiet_bi.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <i class="fa-solid fa-plus text-sm"></i> Thêm Thiết Bị
        </a>
        @endif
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
        <form action="{{ route('admin.thiet_bi.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm mã hoặc tên thiết bị..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
            </div>
            
            <div class="sm:w-40">
                <select name="phan_loai" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Loại thiết bị --</option>
                    @foreach(App\Enums\PhanLoaiThietBiEnum::cases() as $pl)
                        <option value="{{ $pl->value }}" {{ request('phan_loai') == $pl->value ? 'selected' : '' }}>
                            {{ $pl->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:w-48">
                <select name="to_bo_mon_id" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Tổ bộ môn --</option>
                    @foreach($toBoMons as $tbm)
                        <option value="{{ $tbm->id }}" {{ request('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>
                            {{ $tbm->ten_to }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                <a href="{{ route('admin.thiet_bi.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[1000px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50">Mã TB</th>
                        <th class="px-6 py-4 bg-slate-50">Tên Thiết Bị</th>
                        <!-- Thêm cột Loại thiết bị -->
                        <th class="px-6 py-4 bg-slate-50">Loại Thiết Bị</th>
                        <th class="px-6 py-4 bg-slate-50">Nước SX</th> 
                        <th class="px-4 py-4 text-center bg-slate-50">ĐVT</th> 
                        <th class="px-6 py-4 bg-slate-50">Tổ Bộ Môn</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Trạng Thái</th>
                        <th class="px-6 py-4 text-right bg-slate-50">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($thietBis as $tb)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4 font-mono font-bold text-slate-500">{{ $tb->ma_thiet_bi }}</td>
                            
                            <!-- Bỏ div chứa phân loại ở Tên thiết bị -->
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $tb->ten_thiet_bi }}
                            </td>
                            
                            <!-- Thêm td cho Loại thiết bị -->
                            <td class="px-6 py-4 font-medium text-slate-600">
                                {{ $tb->phan_loai?->label() ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $tb->nuoc_san_xuat ?? '—' }}</td>
                            
                            <td class="px-4 py-4 text-center">
                                <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-600 rounded-lg text-[11px] font-bold">
                                    {{ $tb->don_vi_tinh?->label() ?? '—' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-600">{{ $tb->toBoMon->ten_to ?? '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $tb->trang_thai->color() }}">
                                    <i class="fa-solid fa-circle text-[8px] opacity-70"></i> {{ $tb->trang_thai->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                @if(auth()->user()->vai_tro->value === 'admin')
                                    <a href="{{ route('admin.thiet_bi.edit', $tb->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" title="Sửa">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </a>
                                    <button type="button" @click="openDeleteModal('{{ route('admin.thiet_bi.destroy', $tb->id) }}', 'Xóa thiết bị', 'Bạn có chắc chắn muốn xóa thiết bị này khỏi hệ thống?')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                @else
                                    <span class="w-8 h-8 rounded-lg text-slate-300 inline-flex items-center justify-center cursor-not-allowed" title="Chỉ Admin mới có quyền thao tác">
                                        <i class="fa-solid fa-lock text-sm"></i>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <!-- Đổi colspan thành 8 -->
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                    <i class="fa-solid fa-box-open text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-slate-500 font-medium text-sm">Không tìm thấy thiết bị nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($thietBis->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">

                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500 font-medium">
                        Hiển thị từ <span class="font-bold text-slate-800">{{ $thietBis->firstItem() }}</span> 
                        đến <span class="font-bold text-slate-800">{{ $thietBis->lastItem() }}</span> 
                        trong <span class="font-bold text-blue-600">{{ $thietBis->total() }}</span> kết quả
                    </p>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap justify-center">

                    @if ($thietBis->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $thietBis->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    @php
                        $currentPage = $thietBis->currentPage();
                        $lastPage = $thietBis->lastPage();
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
                            <a href="{{ $thietBis->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                {{ $link }}
                            </a>
                        @endif
                    @endforeach

                    @if ($thietBis->hasMorePages())
                        <a href="{{ $thietBis->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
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