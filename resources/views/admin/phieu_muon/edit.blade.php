@extends('layouts.master')

@section('page_title', 'Chỉnh sửa Phiếu Mượn')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="dynamicPhieuMuonEdit()">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Chỉnh sửa Phiếu Mượn #{{ $phieuMuon->ma_phieu ?? 'PM-'.str_pad($phieuMuon->id, 4, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-sm text-slate-500 mt-1">Cập nhật trạng thái, thời gian và danh sách thiết bị mượn.</p>
        </div>
        <a href="{{ route('admin.phieu_muon.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i> Trở về
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 px-5 py-4 rounded-xl border border-red-200 flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
            <div>
                <span class="text-sm font-bold block mb-1">Kiểm tra lại dữ liệu:</span>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.phieu_muon.update', $phieuMuon->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')
        
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-circle-info text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">Thông tin cập nhật</h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Cán bộ thiết bị có thể thay đổi <strong>trạng thái phiếu</strong>, cập nhật <strong>ngày trả</strong>. 
                    Tuy nhiên, <strong>không thể thay đổi thông tin phiếu mượn</strong> để đảm bảo tính toàn vẹn dữ liệu.
                </p>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                    <h3 class="font-semibold text-amber-900 text-base">Chú ý</h3>
                </div>
                <p class="text-sm text-amber-800 leading-relaxed">
                    Thay đổi trạng thái sang "Đã trả" sẽ tự động giải phóng toàn bộ thiết bị trong phiếu về trạng thái "Sẵn sàng".
                </p>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4 pb-2 border-b border-slate-100">
                        1. Thông tin chung & Trạng thái
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giáo viên mượn</label>
                            <input type="text" value="{{ $phieuMuon->nguoiMuon->ten ?? '---' }}" disabled class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-500 font-medium cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn</label>
                            <input type="text" value="{{ $phieuMuon->toBoMon->ten_to ?? '---' }}" disabled class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-500 font-medium cursor-not-allowed">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Trạng thái phiếu mượn <span class="text-red-500">*</span></label>
                            <select name="trang_thai" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-900 font-medium transition-colors">
                                <option value="cho_duyet" {{ $phieuMuon->trang_thai->value == 'cho_duyet' ? 'selected' : '' }}>Chờ duyệt</option>
                                <option value="da_duyet" {{ $phieuMuon->trang_thai->value == 'da_duyet' ? 'selected' : '' }}>Đang mượn</option>
                                <option value="da_tra" {{ $phieuMuon->trang_thai->value == 'da_tra' ? 'selected' : '' }}>Đã trả thiết bị</option>
                                <option value="tu_choi" {{ $phieuMuon->trang_thai->value == 'tu_choi' ? 'selected' : '' }}>Từ chối / Hủy</option>
                            </select>
                        </div>

                        <div>
                          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ngày mượn <span class="text-red-500">*</span></label>
                          <input type="date" name="ngay_muon" value="{{ old('ngay_muon', \Carbon\Carbon::parse($phieuMuon->ngay_muon)->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800">
                        </div>
                        <div>
                          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ngày trả</label>
                          <input type="date" name="ngay_tra" value="{{ old('ngay_tra', $phieuMuon->ngay_tra ? \Carbon\Carbon::parse($phieuMuon->ngay_tra)->format('Y-m-d') : '') }}" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800">
                        </div>

                        <div class="md:col-span-2">
                          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tên bài dạy / Lý do mượn</label>
                          <input type="text" name="ly_do" value="{{ old('ly_do', $phieuMuon->thietBis->first()->pivot->ly_do ?? '') }}" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800" placeholder="Ví dụ: Dạy thực hành bài 5...">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            2. Danh sách thiết bị mượn
                        </h3>
                        <span class="text-sm text-slate-500 bg-slate-100 px-3 py-1 rounded-full"><span x-text="rows.length"></span> thiết bị</span>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap min-w-[700px]">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 text-[12px] font-bold uppercase tracking-wider border-b border-slate-200">
                                    <th class="px-4 py-3 w-12 text-center">STT</th>
                                    <th class="px-4 py-3 w-32">Mã TB</th>
                                    <th class="px-4 py-3">Tên thiết bị</th>
                                    <th class="px-4 py-3 text-center">Phân loại</th>
                                    <th class="px-4 py-3 text-center w-24">ĐVT</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <template x-for="(row, index) in rows" :key="row.id">
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-4 py-3 text-center font-bold text-slate-400" x-text="index + 1"></td>
                                        <td class="px-4 py-3">
                                            <input type="hidden" name="thiet_bi_ids[]" :value="row.id">
                                            <span class="font-mono text-xs font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded border border-slate-200" x-text="row.ma"></span>
                                        </td>                                                                  
                                        <td class="px-4 py-3 font-bold text-slate-800" x-text="row.ten"></td>
                                        <td class="px-4 py-3 text-center font-medium text-slate-500" x-text="row.loai"></td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="text-[11px] font-bold text-slate-500 bg-white border border-slate-200 px-2 py-1 rounded shadow-sm" x-text="row.dvt"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="px-6 py-5 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.phieu_muon.index') }}" class="px-5 py-2.5 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-xl hover:bg-slate-100 transition-colors shadow-sm">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-blue-500/20 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Cập nhật phiếu mượn
                </button>
            </div>
            
        </div>
    </form>
</div>

<script>
    function dynamicPhieuMuonEdit() {
        return {
            // Khởi tạo data thiết bị với đầy đủ các cột thông tin
            rows: [
                @foreach($phieuMuon->thietBis as $tb)
                { 
                    id: {{ $tb->id }}, 
                    ma: '{{ $tb->ma_thiet_bi }}', 
                    ten: '{{ $tb->ten_thiet_bi }}', 
                    loai: '{{ $tb->phan_loai?->label() ?? '---' }}',
                    dvt: '{{ $tb->don_vi_tinh?->label() ?? '---' }}'
                },
                @endforeach
            ]
        }
    }
</script>
@endsection