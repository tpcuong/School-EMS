@extends('layouts.master')

@section('content')
<div x-data="crudPhieuNhap()" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Phiếu Nhập Kho</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý lịch sử đưa thiết bị mới vào hệ thống.</p>
        </div>
        
        @if(Auth::user()->vai_tro->value === 'admin')
        <a href="{{ route('admin.phieu-nhap.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center gap-2 transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus text-sm"></i>
            Lập Phiếu Nhập
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 flex items-center gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white border border-slate-200/60 shadow-sm rounded-2xl overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <form action="{{ route('admin.phieu-nhap.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
                
                <div class="sm:w-56">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tổ bộ môn</label>
                    <select name="to_bo_mon_id" class="w-full px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm font-medium text-slate-700">
                        <option value="">-- Tất cả các tổ --</option>
                        @foreach($toBoMons as $tbm)
                            <option value="{{ $tbm->id }}" {{ request('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>
                                {{ $tbm->ten_to }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:w-40">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Từ ngày</label>
                    <input type="date" name="tu_ngay" value="{{ request('tu_ngay') }}" class="w-full px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm font-medium text-slate-700">
                </div>

                <div class="sm:w-40">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Đến ngày</label>
                    <input type="date" name="den_ngay" value="{{ request('den_ngay') }}" class="w-full px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm font-medium text-slate-700">
                </div>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit" class="flex-1 sm:flex-none px-6 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-sm transition-colors shadow-sm">
                        <i class="fa-solid fa-filter mr-1"></i> Lọc
                    </button>
                    
                    @if(request('to_bo_mon_id') || request('tu_ngay') || request('den_ngay'))
                        <a href="{{ route('admin.phieu-nhap.index') }}" class="flex-1 sm:flex-none px-4 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 font-semibold rounded-xl text-sm transition-colors text-center" title="Xóa bộ lọc">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-white text-slate-500 text-[12px] font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="px-6 py-4">Mã Phiếu</th>
                        <th class="px-6 py-4">Người Lập</th>
                        <th class="px-6 py-4">Tổ Nhận</th>
                        <th class="px-6 py-4 text-center">Ngày Nhập</th>
                        <th class="px-6 py-4 text-center">Số lượng TB</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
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
                                <a href="{{ route('admin.phieu-nhap.show', $pn->id) }}" 
                                   class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors inline-flex items-center justify-center" 
                                   title="Xem chi tiết">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>
                                @if(Auth::user()->vai_tro->value === 'admin')
                                <a href="{{ route('admin.phieu-nhap.edit', $pn->id) }}" 
                                class="w-8 h-8 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors inline-flex items-center justify-center" 
                                title="Sửa phiếu">
                                    <i class="fa-solid fa-pen text-sm"></i>
                                </a>
                                <button @click="openDeleteModal('{{ route('admin.phieu-nhap.destroy', $pn->id) }}')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center" title="Xóa">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                                @endif                           
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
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
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $phieuNhaps->links() }}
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
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Xác nhận xóa phiếu</h3>
                    <p class="text-sm text-slate-500">Bạn có chắc chắn muốn xóa phiếu nhập này? Các thiết bị liên quan sẽ bị gỡ khỏi phiếu.</p>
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

<script>
    function crudPhieuNhap() {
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