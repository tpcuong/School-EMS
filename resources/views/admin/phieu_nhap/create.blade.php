@extends('layouts.master')

@section('page_title', 'Lập Phiếu Nhập Kho')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="phieuNhapDynamicForm()">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Lập Phiếu Nhập Kho & Thêm Thiết Bị</h1>
            <p class="text-sm text-slate-500 mt-1">Nhập trực tiếp danh sách các thiết bị mới mua/được cấp vào hệ thống.</p>
        </div>
        <a href="{{ route('admin.phieu_nhap.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i> Trở về
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 px-5 py-4 rounded-xl border border-red-200 flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
            <div>
                <span class="text-sm font-bold block mb-1">Có lỗi xảy ra, vui lòng kiểm tra lại:</span>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.phieu_nhap.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-4 pb-2 border-b border-slate-100">
                    <i class="fa-solid fa-file-invoice text-blue-600"></i> 1. Thông tin Chứng từ
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn nhận <span class="text-red-500">*</span></label>
                        <select name="to_bo_mon_id" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chọn tổ bộ môn --</option>
                            @foreach($toBoMons as $tbm)
                                <option value="{{ $tbm->id }}" {{ old('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>{{ $tbm->ten_to }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ngày nhập <span class="text-red-500">*</span></label>
                        <input type="date" name="ngay_nhap" value="{{ old('ngay_nhap', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nguồn gốc / Ghi chú thêm</label>
                    <textarea name="ghi_chu" rows="3" class="w-full px-4 py-3 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors resize-y" placeholder="Ghi rõ nguồn gốc, quyết định, hóa đơn chứng từ hoặc lý do nhập kho vào đây...">{{ old('ghi_chu') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-blue-600"></i> 2. Khai báo Thiết bị mới
                    </h3>
                    <button type="button" @click="addDevice()" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition-colors flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-plus"></i> Thêm dòng
                    </button>
                </div>

                <div class="border border-slate-200 rounded-xl overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap min-w-[1150px]">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 text-[13px] font-bold border-b border-slate-200">
                                <th class="px-4 py-3 w-10 text-center">#</th>
                                <th class="px-4 py-3 w-36">Mã Thiết Bị <span class="text-red-500">*</span></th>
                                <th class="px-4 py-3 min-w-[200px]">Tên Thiết Bị <span class="text-red-500">*</span></th>
                                <th class="px-4 py-3 w-44">Phân Loại <span class="text-red-500">*</span></th>
                                <th class="px-4 py-3 w-28">ĐVT <span class="text-red-500">*</span></th>
                                <th class="px-4 py-3 w-36">Nước SX</th>
                                <th class="px-4 py-3 w-40">Đơn giá</th>
                                <th class="px-4 py-3 w-12 text-center">Xóa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(device, index) in devices" :key="device.id">
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-4 py-3 text-center text-sm font-bold text-slate-400" x-text="index + 1"></td>
                                    
                                    <td class="px-4 py-3">
                                        <input type="text" :name="`devices[${index}][ma_thiet_bi]`" x-model="device.ma_thiet_bi" required placeholder="Mã..."
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                    </td>
                                    
                                    <td class="px-4 py-3">
                                        <input type="text" :name="`devices[${index}][ten_thiet_bi]`" x-model="device.ten_thiet_bi" required placeholder="Tên thiết bị..."
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                    </td>
                                    
                                    <td class="px-4 py-3">
                                        <select :name="`devices[${index}][phan_loai]`" x-model="device.phan_loai" required
                                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                            <option value="">- Chọn -</option>
                                            @foreach($phanLoais as $pl)
                                                <option value="{{ $pl->value }}">{{ $pl->label() }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="px-4 py-3">
                                        <select :name="`devices[${index}][don_vi_tinh]`" x-model="device.don_vi_tinh" required
                                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                            @foreach($donViTinhs as $dvt)
                                                <option value="{{ $dvt->value }}">{{ $dvt->label() }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="px-4 py-3">
                                        <input type="text" :name="`devices[${index}][nuoc_san_xuat]`" x-model="device.nuoc_san_xuat" placeholder="Việt Nam"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="relative">
                                            <input type="number" :name="`devices[${index}][don_gia]`" x-model="device.don_gia" min="0" placeholder="0"
                                                class="w-full pl-3 pr-8 py-2 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors text-right font-semibold text-blue-700">
                                            <span class="absolute right-3 top-2 text-sm text-slate-400 font-bold">đ</span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" @click="removeDevice(index)" x-show="devices.length > 1" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center justify-center">
                                            <i class="fa-solid fa-xmark text-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.phieu_nhap.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors shadow-sm">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-md transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-check"></i> Hoàn tất nhập kho
                </button>
            </div>
            
        </div>
    </form>
</div>

<script>
    function phieuNhapDynamicForm() {
        return {
            devices: [
                { id: Date.now(), ma_thiet_bi: '', ten_thiet_bi: '', phan_loai: '', don_vi_tinh: 'cai', nuoc_san_xuat: '', don_gia: '' }
            ],

            addDevice() {
                this.devices.push({
                    id: Date.now(),
                    ma_thiet_bi: '',
                    ten_thiet_bi: '',
                    phan_loai: '',
                    don_vi_tinh: 'cai',
                    nuoc_san_xuat: '',
                    don_gia: ''
                });
            },

            removeDevice(index) {
                if(this.devices.length > 1) {
                    this.devices.splice(index, 1);
                }
            }
        }
    }
</script>
@endsection