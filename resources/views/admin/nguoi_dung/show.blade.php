@extends('layouts.master')

@section('page_title', 'Hồ sơ Người dùng')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Hồ sơ Người dùng</h1>
            <p class="text-sm text-slate-500 mt-1">Xem chi tiết thông tin và quyền hạn của tài khoản.</p>
        </div>
        <a href="{{ route('admin.nguoi-dung.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i> Trở về
        </a>
    </div>

    <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
        
        <div class="p-6 sm:p-8 border-b border-slate-100 bg-gradient-to-b from-slate-50/50 to-white flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <div class="relative shrink-0">
                <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-black text-4xl uppercase border-4 border-white shadow-md">
                    {{ mb_substr($nguoiDung->ten, 0, 1) }}
                </div>
            </div>

            <div class="text-center sm:text-left flex-1 mt-2 sm:mt-0">
                <h2 class="text-2xl font-bold text-slate-900">{{ $nguoiDung->ten }}</h2>
                <p class="text-slate-500 text-base mt-1 flex items-center justify-center sm:justify-start gap-2">
                    <i class="fa-regular fa-envelope"></i> {{ $nguoiDung->email }}
                </p>

                <div class="mt-4 flex flex-wrap justify-center sm:justify-start gap-2">
                    @if($nguoiDung->vai_tro->value === 'admin')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-purple-50 text-purple-700 border border-purple-200 shadow-sm">
                            <i class="fa-solid fa-shield-halved"></i> Admin Quản trị
                        </span>
                    @elseif($nguoiDung->vai_tro->value === 'can_bo_thiet_bi')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-sm">
                            <i class="fa-solid fa-boxes-stacked"></i> Cán bộ Thiết bị
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-slate-100 text-slate-700 border border-slate-200 shadow-sm">
                            <i class="fa-solid fa-chalkboard-user"></i> Giáo viên
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-6 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-address-card text-blue-500 text-sm"></i> Thông tin chi tiết
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-6">
                <div class="bg-slate-50/70 rounded-xl p-4 border border-slate-100">
                    <p class="text-sm font-semibold text-slate-500 flex items-center gap-2 mb-1.5">
                        <i class="fa-solid fa-users text-slate-400"></i> Tổ bộ môn công tác
                    </p>
                    <p class="font-bold text-slate-900 text-base ml-6">
                        {{ $nguoiDung->toBoMon->ten_to ?? 'Không thuộc tổ nào (Toàn trường)' }}
                    </p>
                </div>

                <div class="bg-slate-50/70 rounded-xl p-4 border border-slate-100">
                    <p class="text-sm font-semibold text-slate-500 flex items-center gap-2 mb-1.5">
                        <i class="fa-solid fa-phone text-slate-400"></i> Số điện thoại liên hệ
                    </p>
                    <p class="font-bold text-slate-900 text-base ml-6">
                        {{ $nguoiDung->so_dien_thoai ?? 'Chưa cập nhật' }}
                    </p>
                </div>

                <div class="bg-slate-50/70 rounded-xl p-4 border border-slate-100">
                    <p class="text-sm font-semibold text-slate-500 flex items-center gap-2 mb-1.5">
                        <i class="fa-solid fa-calendar-plus text-slate-400"></i> Ngày tạo tài khoản
                    </p>
                    <p class="font-bold text-slate-900 text-base ml-6">
                        {{ $nguoiDung->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="bg-slate-50/70 rounded-xl p-4 border border-slate-100">
                    <p class="text-sm font-semibold text-slate-500 flex items-center gap-2 mb-1.5">
                        <i class="fa-solid fa-clock-rotate-left text-slate-400"></i> Lần cập nhật cuối
                    </p>
                    <p class="font-bold text-slate-900 text-base ml-6">
                        {{ $nguoiDung->updated_at ? $nguoiDung->updated_at->format('d/m/Y H:i') : $nguoiDung->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
            <a href="{{ route('admin.nguoi-dung.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                Đóng
            </a>
            <a href="{{ route('admin.nguoi-dung.edit', $nguoiDung->id) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Cập nhật Thông Tin
            </a>
        </div>
    </div>
</div>
@endsection