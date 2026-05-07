@extends(Auth::user()->vai_tro->value === 'giao_vien' ? 'layouts.portal' : 'layouts.master')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="max-w-5xl mx-auto pb-16 space-y-6" x-data="{ showPasswordModal: false }">
    
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Hồ sơ cá nhân</h1>
            <p class="text-sm text-slate-500 mt-1">Quản lý thông tin liên hệ và bảo mật tài khoản của bạn.</p>
        </div>

        @php
            $dashboardRoute = Auth::user()->vai_tro->value === 'giao_vien' ? route('portal.dashboard') : route('admin.dashboard');
        @endphp
        <a href="{{ $dashboardRoute }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm hover:bg-slate-50 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Trở về Bảng điều khiển
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl shadow-sm flex gap-3 items-center">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl shadow-sm flex gap-3 items-start">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 text-lg"></i>
            <ul class="list-disc list-inside text-sm font-medium space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 flex flex-col items-center">
            <div class="relative mb-5 mt-2">
                <div class="w-24 h-24 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-4xl font-black shadow-inner border border-blue-100">
                    {{ mb_substr(Auth::user()->ten ?? 'U', 0, 1) }}
                </div>
                <div class="absolute bottom-1 right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full" title="Đang hoạt động"></div>
            </div>

            <h2 class="text-xl font-bold text-slate-900 text-center">{{ Auth::user()->ten ?? 'Chưa cập nhật' }}</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6 text-center">{{ Auth::user()->email ?? '---' }}</p>

            <div class="w-full space-y-0 text-sm mb-8">
                <div class="flex justify-between items-center py-3 border-b border-slate-100">
                    <span class="text-slate-500 flex items-center gap-2.5 font-medium"><i class="fa-solid fa-user text-slate-400 w-4 text-center"></i> Vai trò:</span>
                    <span class="font-bold text-slate-800">
                        @if(Auth::user()->vai_tro->value === 'admin')
                            Quản trị viên
                        @elseif(Auth::user()->vai_tro->value === 'can_bo_thiet_bi')
                            Cán bộ Thiết bị
                        @else
                            Giáo viên
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-100">
                    <span class="text-slate-500 flex items-center gap-2.5 font-medium"><i class="fa-solid fa-users-rectangle text-slate-400 w-4 text-center"></i> Tổ bộ môn:</span>
                    <span class="font-bold text-slate-800">{{ Auth::user()->toBoMon->ten_to ?? 'Chưa phân công' }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-100">
                    <span class="text-slate-500 flex items-center gap-2.5 font-medium"><i class="fa-regular fa-calendar text-slate-400 w-4 text-center"></i> Tham gia:</span>
                    <span class="font-bold text-slate-800">{{ Auth::user()->created_at ? Auth::user()->created_at->format('d/m/Y') : '---' }}</span>
                </div>
            </div>

            <button type="button" @click="showPasswordModal = true" class="w-full py-2.5 px-4 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-slate-700 font-semibold hover:bg-slate-50 transition-colors flex items-center justify-center gap-2 text-sm shadow-sm mt-auto">
                <i class="fa-solid fa-lock text-slate-400"></i> Đổi mật khẩu đăng nhập
            </button>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            
            <div class="px-6 sm:px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2.5">
                <div class="w-7 h-7 rounded bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fa-regular fa-address-card text-sm"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Thông tin cá nhân</h3>
            </div>
            
            <form action="{{ route('profile.update') }}" method="POST" class="flex-1 flex flex-col p-6 sm:p-8">
                @csrf
                @method('PUT')
                
                <div class="space-y-6 flex-1">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Họ và tên giáo viên <span class="text-blue-500">*</span></label>
                        <input type="text" value="{{ Auth::user()->ten }}" disabled class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-medium cursor-not-allowed shadow-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Địa chỉ Email đăng nhập <span class="text-blue-500">*</span></label>
                            <input type="text" value="{{ Auth::user()->email }}" disabled class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-medium cursor-not-allowed shadow-sm">
                        </div>

                        <div>
                            <label for="so_dien_thoai" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Số điện thoại liên hệ</label>
                            <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="{{ Auth::user()->so_dien_thoai }}" placeholder="Nhập số điện thoại..." class="w-full px-4 py-3 bg-white border border-slate-300 hover:border-blue-400 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 font-medium transition-all shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-6 border-t border-slate-100">
                    <p class="text-[12px] text-slate-500 italic font-medium">
                        * Liên hệ Quản trị viên nếu bạn cần thay đổi Tổ bộ môn.
                    </p>
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm transition-all shadow-sm shadow-blue-600/20 flex items-center justify-center gap-2">
                        <i class="fa-regular fa-floppy-disk"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>

    </div>

    <div x-show="showPasswordModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showPasswordModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showPasswordModal = false"></div>
            
            <div x-show="showPasswordModal" class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-slate-200">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-900">Thay đổi mật khẩu</h3>
                    <button type="button" @click="showPasswordModal = false" class="text-slate-400 hover:text-slate-600 bg-white rounded-lg p-1 transition-colors">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="px-6 py-6 space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" required class="w-full px-4 py-2.5 bg-white border border-slate-300 hover:border-amber-400 rounded-xl focus:ring-4 focus:ring-amber-500/20 outline-none text-sm shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mật khẩu mới</label>
                            <input type="password" name="password" required class="w-full px-4 py-2.5 bg-white border border-slate-300 hover:border-amber-400 rounded-xl focus:ring-4 focus:ring-amber-500/20 outline-none text-sm shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nhập lại mật khẩu mới</label>
                            <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 bg-white border border-slate-300 hover:border-amber-400 rounded-xl focus:ring-4 focus:ring-amber-500/20 outline-none text-sm shadow-sm">
                        </div>
                    </div>
                    <div class="bg-slate-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-3 border-t border-slate-100">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-sm transition-colors shadow-sm">Xác nhận đổi</button>
                        <button type="button" @click="showPasswordModal = false" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl text-sm">Hủy</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection