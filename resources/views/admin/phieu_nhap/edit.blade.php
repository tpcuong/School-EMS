@extends('layouts.master')

@section('page_title', 'Chỉnh sửa Phiếu Nhập')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="dynamicPhieuNhapEdit()">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Chỉnh sửa Phiếu Nhập #PN-{{ str_pad($phieuNhap->id, 4, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-sm text-slate-500 mt-1">Cập nhật thông tin chứng từ và danh sách thiết bị kèm theo.</p>
        </div>
        <a href="{{ route('admin.phieu-nhap.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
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

    <form action="{{ route('admin.phieu-nhap.update', $phieuNhap->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')
        
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-circle-info text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">
                        Thông tin cập nhật
                    </h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Bạn có thể thay đổi tổ tiếp nhận, ngày nhập hoặc chỉnh sửa trực tiếp danh sách các thiết bị thuộc phiếu này.
                </p>
                <div class="text-xs text-blue-700 bg-blue-100 border border-blue-200 rounded-lg px-3 py-2">
                    Mã thiết bị thêm mới vẫn phải tuân thủ quy tắc và không được trùng lặp.
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                    <h3 class="font-semibold text-amber-900 text-base">
                        Lưu ý khi xóa thiết bị
                    </h3>
                </div>
                <p class="text-sm text-amber-800 leading-relaxed">
                    Nếu bạn xóa một dòng thiết bị <strong>đã lưu trước đó</strong>, khi bấm Cập nhật, hệ thống sẽ gỡ thiết bị đó khỏi phiếu và <strong>xóa hoàn toàn khỏi kho</strong> (trừ trường hợp thiết bị đã được mang đi mượn).
                </p>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4 pb-2 border-b border-slate-100">
                        1. Thông tin phiếu nhập
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn tiếp nhận <span class="text-red-500">*</span></label>
                            <select name="to_bo_mon_id" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                <option value="">-- Chọn tổ nhận --</option>
                                @foreach($toBoMons as $tbm)
                                    <option value="{{ $tbm->id }}" {{ old('to_bo_mon_id', $phieuNhap->to_bo_mon_id) == $tbm->id ? 'selected' : '' }}>{{ $tbm->ten_to }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ngày nhập kho <span class="text-red-500">*</span></label>
                            <input type="date" name="ngay_nhap" value="{{ old('ngay_nhap', \Carbon\Carbon::parse($phieuNhap->ngay_nhap)->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ghi chú phiếu</label>
                            <textarea name="ghi_chu" rows="2" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors resize-none" placeholder="Ví dụ: Nhập theo dự án mua sắm quý 1...">{{ old('ghi_chu', $phieuNhap->ghi_chu) }}</textarea>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            2. Danh sách thiết bị
                        </h3>
                        <button type="button" @click="addRow()" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-600 text-sm font-semibold rounded-lg transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Thêm dòng
                        </button>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap min-w-[700px]">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 text-[13px] font-bold border-b border-slate-200">
                                    <th class="px-4 py-3 w-12 text-center">#</th>
                                    <th class="px-4 py-3 w-1/4">Mã Thiết Bị <span class="text-red-500">*</span></th>
                                    <th class="px-4 py-3 w-1/3">Tên Thiết Bị <span class="text-red-500">*</span></th>
                                    <th class="px-4 py-3 w-1/4">Phân Loại <span class="text-red-500">*</span></th>
                                    <th class="px-4 py-3 w-12 text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(row, index) in rows" :key="row.uid">
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-4 py-3 text-center text-sm font-bold text-slate-400" x-text="index + 1"></td>
                                        
                                        <td class="px-4 py-3">
                                            <template x-if="row.db_id">
                                                <input type="hidden" :name="`devices[${index}][db_id]`" x-model="row.db_id">
                                            </template>
                                            
                                            <input type="text" :name="`devices[${index}][ma_thiet_bi]`" x-model="row.ma" required placeholder="Nhập mã thiết bị..."
                                                   class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                        </td>
                                        
                                        <td class="px-4 py-3">
                                            <input type="text" :name="`devices[${index}][ten_thiet_bi]`" x-model="row.ten" required placeholder="Nhập tên thiết bị..."
                                                   class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                        </td>
                                        
                                        <td class="px-4 py-3">
                                            <select :name="`devices[${index}][phan_loai]`" x-model="row.loai" required
                                                    class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                                <option value="">-- Chọn loại --</option>
                                                @foreach($phanLoais as $pl)
                                                    <option value="{{ $pl->value }}">{{ $pl->label() }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        
                                        <td class="px-4 py-3 text-center">
                                            <button type="button" @click="removeRow(index)" x-show="rows.length > 1" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.phieu-nhap.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Cập nhật phiếu
                </button>
            </div>
            
        </div>
    </form>
</div>

<script>
    function dynamicPhieuNhapEdit() {
        return {
            // Khởi tạo data nạp từ Backend (những thiết bị đã có trong phiếu)
            rows: [
                @foreach($phieuNhap->thietBis as $tb)
                { 
                    uid: {{ $tb->id }}, 
                    db_id: {{ $tb->id }}, // Cờ đánh dấu thiết bị đã có trong DB
                    ma: '{{ $tb->ma_thiet_bi }}', 
                    ten: '{{ $tb->ten_thiet_bi }}', 
                    loai: '{{ $tb->phan_loai->value }}' 
                },
                @endforeach
            ],
            
            addRow() {
                // uid chỉ dùng cho Alpinejs render, db_id null nghĩa là thiết bị mới thêm
                this.rows.push({ uid: Date.now() + Math.random(), db_id: null, ma: '', ten: '', loai: '' });
            },
            
            removeRow(index) {
                if(this.rows.length > 1) this.rows.splice(index, 1);
            }
        }
    }
</script>
@endsection