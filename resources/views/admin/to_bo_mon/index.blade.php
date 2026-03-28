@extends('layouts.master')

@section('page_title', 'Danh sách Tổ bộ môn')

@section('content')
<div x-data="deleteModalApp()" class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Tổ bộ môn</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý danh sách các khoa, phòng ban trong trường học.</p>
        </div>
        <a href="{{ route('admin.to-bo-mon.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition-colors flex items-center gap-2">
            <i class="fa-solid fa-plus text-sm"></i>
            Thêm Tổ Mới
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

    <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden flex flex-col">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/50">
            <form action="{{ route('admin.to-bo-mon.index') }}" method="GET" class="relative max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Tìm kiếm tên tổ hoặc mô tả..." 
                       class="w-full pl-10 pr-10 py-2.5 bg-white border border-slate-300 hover:border-slate-400 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-colors text-sm text-slate-800">
                @if(!empty($search))
                    <a href="{{ route('admin.to-bo-mon.index') }}" class="absolute right-3 top-3 text-slate-400 hover:text-red-500 transition-colors">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-[13px] font-bold uppercase tracking-wide border-b border-slate-200">
                        <th class="px-6 py-4 w-1/3">Tên Tổ Bộ Môn</th>
                        <th class="px-6 py-4">Mô tả chi tiết</th>
                        <th class="px-6 py-4 text-center w-32">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($toBoMons as $tbm)
                        <tr class="hover:bg-slate-50/70 transition-colors group">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $tbm->ten_to }}</td>
                            <td class="px-6 py-4 text-slate-600 truncate max-w-md" title="{{ $tbm->mo_ta }}">
                                {{ $tbm->mo_ta ?: '—' }}
                            </td>
                            <td class="px-6 py-4 text-center space-x-1">
                                <a href="{{ route('admin.to-bo-mon.edit', $tbm->id) }}" class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" title="Sửa">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button @click="openDeleteModal('{{ route('admin.to-bo-mon.destroy', $tbm->id) }}')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fa-solid fa-folder-open text-2xl text-slate-300"></i>
                                </div>
                                <p class="text-slate-500 font-medium text-sm">Không tìm thấy tổ bộ môn nào.</p>
                                @if(!empty($search))
                                    <p class="text-slate-400 text-xs mt-1">Thử sử dụng từ khóa khác xem sao.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($toBoMons->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $toBoMons->links() }}
            </div>
        @endif
    </div>

    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showDeleteModal" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showDeleteModal = false"></div>
            
            <div x-show="showDeleteModal" x-transition.scale.origin.center class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full border border-slate-200">
                <div class="px-6 pt-6 pb-5 text-center">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-red-100 mb-4">
                        <i class="fa-solid fa-triangle-exclamation text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Xác nhận xóa</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Bạn có chắc chắn muốn xóa tổ bộ môn này? Các người dùng và thiết bị thuộc tổ này có thể bị ảnh hưởng.</p>
                </div>
                <div class="px-6 py-4 bg-slate-50 flex flex-row-reverse gap-3 border-t border-slate-200">
                    <form :action="deleteUrl" method="POST" class="w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex justify-center px-5 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors shadow-sm">Xóa vĩnh viễn</button>
                    </form>
                    <button type="button" @click="showDeleteModal = false" class="w-full sm:w-auto px-5 py-2 bg-white border border-slate-300 text-slate-700 text-sm font-semibold rounded-lg hover:bg-slate-50 transition-colors">Hủy bỏ</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function deleteModalApp() {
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