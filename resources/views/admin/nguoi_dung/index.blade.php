@extends('layouts.master')

@section('page_title', 'Quản lý Người dùng')

@section('content')
<div class="space-y-6" x-data="crudModal()">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Người dùng</h1>
            <p class="text-sm text-slate-500 mt-1">Cấp phát tài khoản và phân quyền cho cán bộ, giáo viên trong trường.</p>
        </div>
        <a href="{{ route('admin.nguoi_dung.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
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

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.nguoi_dung.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tên hoặc email..." class="w-full pl-10 pr-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400"></i>
            </div>
            
            <div class="sm:w-56">
                <select name="vai_tro" class="w-full px-4 py-2 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm text-slate-700">
                    <option value="">-- Tất cả vai trò --</option>
                    @foreach(\App\Enums\VaiTroEnum::cases() as $vt)
                        <option value="{{ $vt->value }}" {{ request('vai_tro') == $vt->value ? 'selected' : '' }}>
                            {{ match($vt->value) { 'admin' => 'Admin Quản trị', 'can_bo_thiet_bi' => 'Cán bộ Thiết bị', 'giao_vien' => 'Giáo viên', default => $vt->value } }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium rounded-xl text-sm transition-colors shadow-sm w-full sm:w-auto">
                    Lọc
                </button>
                <a href="{{ route('admin.nguoi_dung.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-200 transition-colors flex items-center">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        <div class="overflow-x-auto overflow-y-auto max-h-[calc(100vh-310px)]">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead class="sticky top-0 z-10 shadow-[0_1px_0_0_#e2e8f0]">
                    <tr class="text-slate-500 text-[12px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 bg-slate-50">Tài khoản & Người dùng</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Số điện thoại</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Vai trò</th>
                        <th class="px-6 py-4 bg-slate-50">Tổ Bộ Môn</th>
                        <th class="px-6 py-4 text-center bg-slate-50">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($nguoiDungs as $nd)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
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
                            <td class="px-6 py-4 text-center">{{ $nd->so_dien_thoai ?? '—' }}</td>
                            <td class="px-6 py-4 text-center font-medium text-slate-900">
                                @if($nd->vai_tro->value === 'admin')
                                    Admin Quản trị
                                @elseif($nd->vai_tro->value === 'can_bo_thiet_bi')
                                    Cán bộ Thiết bị
                                @else
                                    Giáo viên
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">{{ $nd->toBoMon->ten_to ?? '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('admin.nguoi_dung.show', $nd->id) }}" title="Xem chi tiết" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors">
                                        <i class="fa-regular fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('admin.nguoi_dung.edit', $nd->id) }}" title="Chỉnh sửa" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                    </a>
                                    
                                    @if($nd->id !== Auth::id())
                                    <button @click="openDeleteModal('{{ route('admin.nguoi_dung.destroy', $nd->id) }}', 'Xóa tài khoản', 'Bạn có chắc chắn muốn xóa tài khoản {{ addslashes($nd->ten) }}?')" title="Xóa tài khoản" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                    @else
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-300 cursor-not-allowed" title="Không thể tự xóa tài khoản của mình">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </span>
                                    @endif
                                    @if($nd->id !== Auth::id())
                                        <button type="button" 
                                            @click="openResetModal('{{ route('admin.nguoi_dung.reset_password', $nd->id) }}', 'Reset Mật Khẩu', `Bạn có chắc chắn muốn đưa mật khẩu của tài khoản {{ $nd->ten }} về mặc định: 123456?`)" 
                                            title="Reset mật khẩu về 123456" 
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors">
                                            <i class="fa-solid fa-rotate-left text-sm"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                        <i class="fa-solid fa-users-slash text-2xl text-slate-300"></i>
                                    </div>
                                    <p class="text-sm font-medium">Không tìm thấy tài khoản người dùng nào.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($nguoiDungs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                
                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500 font-medium">
                        Hiển thị từ <span class="font-bold text-slate-800">{{ $nguoiDungs->firstItem() }}</span> 
                        đến <span class="font-bold text-slate-800">{{ $nguoiDungs->lastItem() }}</span> 
                        trong <span class="font-bold text-blue-600">{{ $nguoiDungs->total() }}</span> kết quả
                    </p>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap justify-center">
                    
                    @if ($nguoiDungs->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $nguoiDungs->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    @php
                        $currentPage = $nguoiDungs->currentPage();
                        $lastPage = $nguoiDungs->lastPage();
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
                            <a href="{{ $nguoiDungs->url($link) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-transparent text-slate-600 font-semibold hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                {{ $link }}
                            </a>
                        @endif
                    @endforeach

                    @if ($nguoiDungs->hasMorePages())
                        <a href="{{ $nguoiDungs->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-blue-600 transition-all shadow-sm">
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
    @include('components.reset-password-modal')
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
            },

            showResetModal: false,
            resetUrl: '',
            resetTitle: '',
            resetMessage: '',
            openResetModal(url, title, message) {
                this.resetUrl = url;
                this.resetTitle = title;
                this.resetMessage = message;
                this.showResetModal = true;
            }
        }
    }
</script>
@endsection