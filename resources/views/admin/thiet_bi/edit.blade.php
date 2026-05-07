@extends('layouts.master')

@section('page_title', 'Chỉnh sửa Thiết Bị')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Cập nhật Thiết Bị</h1>
            <p class="text-sm text-slate-500 mt-1">Chỉnh sửa thông tin mã: <span class="font-mono text-blue-600 font-bold">{{ $thietBi->ma_thiet_bi }}</span></p>
        </div>
        <a href="{{ route('admin.thiet_bi.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i> Trở về
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 text-red-700 px-5 py-4 rounded-xl border border-red-200 flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
            <div>
                <span class="text-sm font-bold block mb-1">Có lỗi xảy ra:</span>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.thiet_bi.update', $thietBi->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')
        
        <div class="lg:col-span-4">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-lightbulb text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">
                        Quy tắc mã hóa thiết bị
                    </h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Mã định danh giúp quản lý vòng đời thiết bị hiệu quả. 
                    Tất cả mã phải <strong>viết hoa, không dấu</strong> và tuân theo cấu trúc chuẩn:
                </p>
                <div class="bg-white border border-blue-100 rounded-lg p-3 mb-4">
                    <p class="text-sm font-mono text-blue-700 text-center tracking-wide">
                        [MÃ TỔ] - [SỐ THỨ TỰ] - [MÃ LOẠI]
                    </p>
                </div>         
                <div class="mt-4 text-xs text-blue-700 bg-blue-100 border border-blue-200 rounded-lg px-3 py-2">
                    Tuân thủ quy tắc giúp hệ thống dễ tìm kiếm, thống kê và mở rộng trong tương lai.
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-6">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tên thiết bị <span class="text-red-500">*</span></label>
                        <input type="text" name="ten_thiet_bi" value="{{ old('ten_thiet_bi', $thietBi->ten_thiet_bi) }}" required placeholder="Ví dụ: Máy chiếu định hướng Epson..."
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5 flex justify-between">
                            <span>Mã định danh <span class="text-red-500">*</span></span>
                        </label>
                        <input type="text" name="ma_thiet_bi" value="{{ old('ma_thiet_bi', $thietBi->ma_thiet_bi) }}" required placeholder="Mã thiết bị là duy nhất"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phân loại <span class="text-red-500">*</span></label>
                        <select name="phan_loai" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chọn phân loại --</option>
                            @foreach(\App\Enums\PhanLoaiThietBiEnum::cases() as $pl)
                                <option value="{{ $pl->value }}" {{ old('phan_loai', $thietBi->phan_loai->value) == $pl->value ? 'selected' : '' }}>
                                    {{ $pl->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn quản lý <span class="text-red-500">*</span></label>
                        <select name="to_bo_mon_id" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chỉ định Tổ/Phòng ban sở hữu --</option>
                            @foreach($toBoMons as $tbm)
                                <option value="{{ $tbm->id }}" {{ old('to_bo_mon_id', $thietBi->to_bo_mon_id) == $tbm->id ? 'selected' : '' }}>
                                    {{ $tbm->ten_to }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Đơn vị tính <span class="text-red-500">*</span></label>
                        <select name="don_vi_tinh" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chọn ĐVT --</option>
                            @foreach($donViTinhs as $dvt)
                                <option value="{{ $dvt->value }}" {{ old('don_vi_tinh', $thietBi->don_vi_tinh?->value) == $dvt->value ? 'selected' : '' }}>
                                    {{ $dvt->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nước sản xuất</label>
                        <input type="text" name="nuoc_san_xuat" value="{{ old('nuoc_san_xuat', $thietBi->nuoc_san_xuat) }}" placeholder="Ví dụ: Việt Nam, Nhật Bản..."
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>
                </div>

                <hr class="border-slate-100">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Tình trạng vật lý <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        @foreach(\App\Enums\TrangThaiThietBiEnum::cases() as $status)
                        <label class="relative cursor-pointer h-full">
                            <input type="radio" name="trang_thai" value="{{ $status->value }}" {{ old('trang_thai', $thietBi->trang_thai->value) == $status->value ? 'checked' : '' }} class="peer sr-only">
                            <div class="px-4 py-3 border border-slate-200 rounded-lg bg-white hover:bg-slate-50 peer-checked:border-blue-500 peer-checked:bg-blue-50/50 peer-checked:ring-1 peer-checked:ring-blue-500 transition-all flex items-center justify-center text-center h-full shadow-sm">
                                <span class="font-semibold text-sm text-slate-700 peer-checked:text-blue-700">{{ $status->label() }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.thiet_bi.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    Lưu Thay Đổi
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection