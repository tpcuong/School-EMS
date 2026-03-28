@extends('layouts.master')

@section('page_title', 'Danh sách Thiết bị')

@section('content')
<div x-data="crudThietBi()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Thiết bị</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý danh mục máy móc, thiết bị theo từng tổ bộ môn.</p>
        </div>
        
        @if(auth()->user()->vai_tro->value === 'admin')
        <a href="{{ route('admin.thiet-bi.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center gap-2 transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus text-sm"></i>
            Thêm Thiết Bị
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 text-red-700 px-4 py-3 rounded-xl border border-red-100 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white border border-slate-200/60 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        
        <div class="p-4 border-b border-slate-100 bg-white">
            <form action="{{ route('admin.thiet-bi.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm mã hoặc tên thiết bị..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700 placeholder:text-slate-400">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
                </div>
                
                <div class="sm:w-48">
                    <select name="phan_loai" onchange="this.form.submit()" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                        <option value="">-- Tất cả Loại thiết bị --</option>
                        @foreach(App\Enums\PhanLoaiThietBiEnum::cases() as $pl)
                            <option value="{{ $pl->value }}" {{ request('phan_loai') == $pl->value ? 'selected' : '' }}>
                                {{ $pl->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:w-56">
                    <select name="to_bo_mon_id" onchange="this.form.submit()" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                        <option value="">-- Tất cả Tổ bộ môn --</option>
                        @foreach($toBoMons as $tbm)
                            <option value="{{ $tbm->id }}" {{ request('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>
                                {{ $tbm->ten_to }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors hidden sm:block shadow-sm">
                    Lọc
                </button>
            </form>
        </div>

        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[12px] font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="px-6 py-4">Mã TB</th>
                        <th class="px-6 py-4">Tên Thiết Bị</th>
                        <th class="px-6 py-4">Phân Loại</th>
                        <th class="px-6 py-4">Tổ Bộ Môn</th>
                        <th class="px-6 py-4 text-center">Trạng Thái</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($thietBis as $tb)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4 font-mono font-bold text-slate-500">{{ $tb->ma_thiet_bi }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $tb->ten_thiet_bi }}</td>
                            
                            <td class="px-6 py-4 text-slate-600 font-medium">
                                {{ $tb->phan_loai->label() }}
                            </td>
                            
                            <td class="px-6 py-4 font-medium text-slate-600">
                                {{ $tb->toBoMon->ten_to ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($tb->trang_thai->value === 'san_sang')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                        <i class="fa-solid fa-circle text-[8px] text-emerald-500"></i> Sẵn sàng
                                    </span>
                                @elseif($tb->trang_thai->value === 'dang_muon')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                                        <i class="fa-solid fa-circle text-[8px] text-amber-500"></i> Đang mượn
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-100 text-red-700">
                                        <i class="fa-solid fa-circle text-[8px] text-red-500"></i> Hư hỏng
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                @if(auth()->user()->vai_tro->value === 'admin')
                                    <a href="{{ route('admin.thiet-bi.edit', $tb->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" title="Sửa">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </a>
                                    <button type="button" @click="openDeleteModal('{{ route('admin.thiet-bi.destroy', $tb->id) }}')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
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
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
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

    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
            <div x-show="showDeleteModal" x-transition.opacity class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="showDeleteModal = false"></div>
            
            <div x-show="showDeleteModal" x-transition.scale.origin.center class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200">
                <div class="bg-white px-6 pt-6 pb-5 text-center">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                        <i class="fa-solid fa-triangle-exclamation text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Xác nhận xóa thiết bị</h3>
                    <p class="text-sm text-slate-500">Bạn có chắc chắn muốn xóa thiết bị này khỏi hệ thống?</p>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-3 border-t border-slate-100">
                    <form :action="deleteUrl" method="POST" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex justify-center px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors shadow-sm">Xóa vĩnh viễn</button>
                    </form>
                    <button type="button" @click="showDeleteModal = false" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-300 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-50 transition-colors">Hủy bỏ</button>
                </div>
            </div>
        </div>
    </div>
</div> 

<script>
    function crudThietBi() {
        return {
            showDeleteModal: false,
            deleteUrl: '',
            openDeleteModal(url) {
                this.deleteUrl = url;
                this.showDeleteModal = true;
            }
        }
    }
</script>
@endsection