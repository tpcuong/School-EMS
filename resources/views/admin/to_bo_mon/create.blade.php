@extends('layouts.master')

@section('page_title', 'Thêm Tổ Bộ Môn')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Thêm Tổ Bộ Môn Mới</h1>
            <p class="text-sm text-slate-500 mt-1">Tạo mới một khoa, phòng ban hoặc tổ chuyên môn.</p>
        </div>
        <a href="{{ route('admin.to-bo-mon.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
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

    <form action="{{ route('admin.to-bo-mon.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        
        <div class="lg:col-span-4">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-users text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">
                        Thông tin Tổ bộ môn
                    </h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Tổ bộ môn (hoặc phòng ban) là đơn vị cơ sở quan trọng trong hệ thống để quản lý nhân sự và tài sản.
                </p>
                <div class="mt-4 text-xs text-blue-700 bg-blue-100 border border-blue-200 rounded-lg px-3 py-2">
                    <i class="fa-solid fa-lightbulb text-amber-500 mr-1"></i> Mẹo: Đặt tên tổ ngắn gọn, rõ ràng (VD: "Tổ Toán - Tin", "Tổ Tự nhiên") để hiển thị đẹp mắt trên các báo cáo và phiếu in.
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-6">
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tên Tổ bộ môn / Phòng ban <span class="text-red-500">*</span></label>
                        <input type="text" name="ten_to" value="{{ old('ten_to') }}" required placeholder="Ví dụ: Tổ Toán - Tin"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả chi tiết</label>
                        <textarea name="mo_ta" rows="4" placeholder="Ghi chú thêm về nhiệm vụ, vị trí phòng ban (không bắt buộc)..."
                                  class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors resize-none">{{ old('mo_ta') }}</textarea>
                    </div>
                </div>

            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.to-bo-mon.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Tạo Tổ Mới
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection