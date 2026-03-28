@extends('layouts.master')

@section('page_title', 'Quản lý Người dùng')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ showDeleteModal: false, deleteUrl: '', nguoiDungTen: '' }">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Người dùng</h1>
            <p class="text-sm text-slate-500 mt-1">Cấp phát tài khoản và phân quyền cho cán bộ, giáo viên trong trường.</p>
        </div>
        <a href="{{ route('admin.nguoi-dung.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
            <i class="fa-solid fa-user-plus"></i> Tạo Tài Khoản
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

    <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/50">
            <form action="{{ route('admin.nguoi-dung.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tên hoặc email..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                </div>
                
                <select name="vai_tro" onchange="this.form.submit()" class="sm:w-56 px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    <option value="">-- Tất cả vai trò --</option>
                    @foreach(\App\Enums\VaiTroEnum::cases() as $vt)
                        <option value="{{ $vt->value }}" {{ request('vai_tro') == $vt->value ? 'selected' : '' }}>
                            {{ match($vt->value) { 'admin' => 'Admin Quản trị', 'can_bo_thiet_bi' => 'Cán bộ Thiết bị', 'giao_vien' => 'Giáo viên', default => $vt->value } }}
                        </option>
                    @endforeach
                </select>
                
                <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg font-semibold text-sm transition-colors hidden sm:block shadow-sm">
                    Lọc dữ liệu
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-[13px] font-bold uppercase tracking-wide border-b border-slate-200">
                    <th class="px-6 py-4">Tài khoản & Người dùng</th>
                        <th class="px-6 py-4 text-center">Số điện thoại</th>
                        <th class="px-6 py-4 text-center">Vai trò</th>
                        <th class="px-6 py-4">Tổ Bộ Môn</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($nguoiDungs as $nd)
                        <tr class="hover:bg-slate-50/70 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg uppercase border border-blue-200 shadow-sm shrink-0">
                                        {{ mb_substr($nd->ten, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $nd->ten }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $nd->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $nd->so_dien_thoai ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center text-slate-900 font-medium">
                                @if($nd->vai_tro->value === 'admin')
                                    Admin Quản trị
                                @elseif($nd->vai_tro->value === 'can_bo_thiet_bi')
                                    Cán bộ Thiết bị
                                @else
                                    Giáo viên
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $nd->toBoMon->ten_to ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.nguoi-dung.show', $nd->id) }}" title="Xem chi tiết" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.nguoi-dung.edit', $nd->id) }}" title="Chỉnh sửa" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    @if($nd->id !== Auth::id())
                                    <button @click="showDeleteModal = true; deleteUrl = '{{ route('admin.nguoi-dung.destroy', $nd->id) }}'; nguoiDungTen = '{{ addslashes($nd->ten) }}'" title="Xóa tài khoản" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                    @else
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-300 cursor-not-allowed" title="Không thể tự xóa tài khoản của mình">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-users-slash text-4xl text-slate-300 mb-3"></i>
                                    <p class="text-sm">Không tìm thấy tài khoản người dùng nào.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($nguoiDungs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-white rounded-b-3xl flex items-center justify-between">
                <div class="flex-1 flex justify-start">
                    @if ($nguoiDungs->onFirstPage())
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-200 bg-slate-50 text-slate-400 text-sm font-semibold rounded-xl cursor-not-allowed">
                            <i class="fa-solid fa-arrow-left"></i> Trước
                        </span>
                    @else
                        <a href="{{ $nguoiDungs->previousPageUrl() }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-blue-600 text-sm font-semibold rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-arrow-left"></i> Trước
                        </a>
                    @endif
                </div>
                <div class="hidden sm:block text-center">
                    <p class="text-sm text-slate-500 font-medium bg-slate-50 px-4 py-2 rounded-lg border border-slate-100">
                        Trang <span class="font-bold text-slate-900">{{ $nguoiDungs->currentPage() }}</span> / {{ $nguoiDungs->lastPage() }}                     
                    </p>
                </div>
                <div class="flex-1 flex justify-end">
                    @if ($nguoiDungs->hasMorePages())
                        <a href="{{ $nguoiDungs->nextPageUrl() }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 hover:text-blue-600 text-sm font-semibold rounded-xl shadow-sm transition-colors">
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
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Xác nhận xóa tài khoản</h3>
                    <p class="text-sm text-slate-500">Bạn có chắc chắn muốn xóa tài khoản <strong x-text="nguoiDungTen"></strong>? Hành động này không thể hoàn tác.</p>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-3 border-t border-slate-100">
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
@endsection
