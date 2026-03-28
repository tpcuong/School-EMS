@extends('layouts.master')

@section('page_title', 'Tạo Tài Khoản Mới')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ role: '{{ old('vai_tro', 'giao_vien') }}' }">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tạo Tài Khoản Mới</h1>
            <p class="text-sm text-slate-500 mt-1">Cấp phát tài khoản và phân quyền cho cán bộ, giáo viên.</p>
        </div>
        <a href="{{ route('admin.nguoi-dung.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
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

    <form action="{{ route('admin.nguoi-dung.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-shield-halved text-blue-500 text-lg"></i>
                    <h3 class="font-semibold text-blue-900 text-base">
                        Quy định phân quyền
                    </h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed mb-4">
                    Hệ thống phân chia 3 cấp độ quyền hạn để đảm bảo bảo mật và hiệu quả quản lý:
                </p>
                <ul class="text-sm text-blue-800 space-y-2 mb-4 list-disc list-inside">
                    <li><strong>Admin:</strong> Toàn quyền hệ thống, không cần gán tổ bộ môn.</li>
                    <li><strong>Cán bộ thiết bị:</strong> Quản lý kho,xem nhập/xuất, duyệt phiếu mượn.</li>
                    <li><strong>Giáo viên:</strong> Xem danh mục, lập phiếu mượn thiết bị.</li>
                </ul>
                <div class="mt-4 text-xs text-blue-700 bg-blue-100 border border-blue-200 rounded-lg px-3 py-2">
                    <i class="fa-solid fa-lightbulb text-amber-500 mr-1"></i> Mẹo: Hãy đặt mật khẩu mặc định (VD: 123456) và yêu cầu người dùng đổi lại khi đăng nhập.
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">
            <div class="p-6 sm:p-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Họ và Tên <span class="text-red-500">*</span></label>
                        <input type="text" name="ten" value="{{ old('ten') }}" required placeholder="Nhập họ và tên người dùng"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email đăng nhập <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Nhập email đăng nhập"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" placeholder="Nhập số điện thoại"
                               class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mật khẩu <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" name="password" required placeholder="Tối thiểu 6 ký tự"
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
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tổ bộ môn <span class="text-red-500">*</span></label>
                        <select name="to_bo_mon_id" :required="role !== 'admin'" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors">
                            <option value="">-- Chọn tổ bộ môn trực thuộc --</option>
                            @foreach($toBoMons as $tbm)
                                <option value="{{ $tbm->id }}" {{ old('to_bo_mon_id') == $tbm->id ? 'selected' : '' }}>{{ $tbm->ten_to }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-circle-info mr-1"></i> Bắt buộc phải chọn đối với Giáo viên và Cán bộ thiết bị để phân luồng quản lý.</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.nguoi-dung.index') }}" class="px-5 py-2 text-slate-600 bg-white border border-slate-300 text-sm font-semibold rounded-lg hover:bg-slate-100 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-user-check"></i> Tạo Tài Khoản
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection