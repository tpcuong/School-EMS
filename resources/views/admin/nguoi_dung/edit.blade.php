@extends('layouts.master')

@section('page_title', 'Cập nhật Tài Khoản')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ role: '{{ old('vai_tro', $nguoiDung->vai_tro->value) }}' }">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Cập nhật Tài Khoản</h1>
            <p class="text-sm text-slate-500 mt-1">Chỉnh sửa thông tin và phân quyền cho: <span class="font-bold text-blue-600">{{ $nguoiDung->ten }}</span></p>
        </div>
        <a href="{{ route('admin.nguoi_dung.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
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
    @if(session('error'))
        <div class="bg-red-50 text-red-700 px-5 py-4 rounded-xl border border-red-200 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.nguoi_dung.update', $nguoiDung->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf 
        @method('PUT')
        
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-user-pen text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">
                        Thông tin cập nhật
                    </h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Bạn có thể thay đổi thông tin cá nhân, tổ bộ môn trực thuộc hoặc cấp lại quyền cho tài khoản này.
                </p>
                <div class="mt-4 text-xs text-blue-700 bg-blue-100 border border-blue-200 rounded-lg px-3 py-2 space-y-1.5">
                    <p><i class="fa-solid fa-key text-blue-500 w-4"></i> <strong>Đổi mật khẩu:</strong> Nhập mật khẩu mới nếu muốn thay đổi. Hãy <strong>bỏ trống</strong> ô mật khẩu nếu muốn giữ nguyên mật khẩu cũ.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Họ và Tên <span class="text-red-500">*</span></label>
                        <input type="text" name="ten" value="{{ old('ten', $nguoiDung->ten) }}" required placeholder="Nhập họ và tên người dùng"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email đăng nhập <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $nguoiDung->email) }}" required placeholder="Nhập email đăng nhập"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $nguoiDung->so_dien_thoai) }}" placeholder="Nhập số điện thoại"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mật khẩu mới</label>
                        <div class="relative">
                            <input type="password" name="password" placeholder="Bỏ trống nếu không đổi"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Vai trò hệ thống <span class="text-red-500">*</span></label>
                        <select name="vai_tro" x-model="role" required class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="giao_vien">Giáo viên</option>
                            <option value="can_bo_thiet_bi">Cán bộ Thiết bị</option>
                            <option value="admin">Admin Quản trị</option>
                        </select>
                    </div>

                    <div class="md:col-span-2" x-show="role !== 'admin'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn trực thuộc <span class="text-red-500">*</span></label>
                        <select name="to_bo_mon_id" :required="role !== 'admin'" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chọn tổ bộ môn --</option>
                            @foreach($toBoMons as $tbm)
                                <option value="{{ $tbm->id }}" {{ old('to_bo_mon_id', $nguoiDung->to_bo_mon_id) == $tbm->id ? 'selected' : '' }}>{{ $tbm->ten_to }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-circle-info mr-1"></i> Bắt buộc phải chọn đối với Giáo viên và Cán bộ thiết bị để phân luồng quản lý.</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.nguoi_dung.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu Thay Đổi
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection