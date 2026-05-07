<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - School EMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-emerald-50/50 min-h-screen flex items-center justify-center p-4 antialiased" x-data="{ loading: false, remember: false }">
    <div class="w-full max-w-md space-y-8">
        <div class="text-center">
            <div class="mx-auto w-24 h-24 bg-blue-500 rounded-3xl shadow-2xl flex items-center justify-center mb-8">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-black bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent mb-2">
                School EMS
            </h1>
            <p class="text-slate-600 font-semibold text-lg">Hệ thống quản lý thiết bị trường học</p>
        </div>

        <div class="bg-white/70 backdrop-blur-xl rounded-3xl shadow-2xl border border-slate-200/50 p-10 space-y-6">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-6" x-on:submit="loading = true">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-900 mb-3">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email" id="email" name="email" required 
                               class="w-full pl-12 pr-5 py-5 border-2 border-slate-200 rounded-2xl bg-slate-50/50 text-lg placeholder-slate-500 focus:ring-4 focus:ring-blue-500/30 focus:border-blue-500 transition-all shadow-sm hover:shadow-md @error('email') border-red-400 ring-2 ring-red-200 @enderror"
                               placeholder="Nhập email của bạn" value="{{ old('email') }}" autocomplete="email">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-900 mb-3">Mật khẩu</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required 
                               class="w-full pl-12 pr-5 py-5 border-2 border-slate-200 rounded-2xl bg-slate-50/50 text-lg placeholder-slate-500 focus:ring-4 focus:ring-blue-500/30 focus:border-blue-500 transition-all shadow-sm hover:shadow-md"
                               placeholder="Nhập mật khẩu" autocomplete="current-password">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" x-model="remember" class="w-5 h-5 rounded-lg border-slate-300 text-emerald-600 focus:ring-emerald-500 shadow-sm">
                        <span class="ml-3 text-sm font-semibold text-slate-700">Ghi nhớ đăng nhập</span>
                    </label>
                    <button type="button" onclick="document.getElementById('forgotModal').classList.remove('hidden')" class="text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-all">
                        Quên mật khẩu?
                    </button>
                </div>

                <button type="submit" 
                        :disabled="loading"
                        class="w-full bg-blue-500 hover:bg-blue-600 disabled:from-slate-400 disabled:to-slate-500 text-white font-black text-xl py-6 px-8 rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center space-x-3 transform @error('email') animate-pulse @enderror">
                    <svg x-show="!loading" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    <svg x-show="loading" class="w-7 h-7 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span x-text="loading ? 'Đang đăng nhập...' : 'Đăng nhập'"></span>
                </button>
            </form>
        </div>
        <div id="forgotModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                
                <div class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('forgotModal').classList.add('hidden')"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="relative z-10 inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-sm sm:w-full sm:p-6 border border-slate-100">
                    <div>
                        <div class="flex items-center justify-center w-14 h-14 mx-auto bg-blue-50 rounded-full border border-blue-100 shadow-inner">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        
                        <div class="mt-4 text-center sm:mt-5">
                            <h3 class="text-xl font-bold leading-6 text-slate-900 tracking-tight" id="modal-title">Khôi phục mật khẩu</h3>
                            <div class="mt-3">
                                <p class="text-sm text-slate-500 leading-relaxed">
                                    Vì lý do bảo mật dữ liệu của nhà trường, hệ thống không hỗ trợ tự đặt lại mật khẩu từ xa. <br><br>
                                    Thầy/Cô vui lòng liên hệ <strong class="text-slate-800">Quản trị viên</strong> hoặc <strong class="text-slate-800">Cán bộ phụ trách hệ thống</strong> để được cấp lại mật khẩu mới.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 sm:mt-7">
                        <button type="button" onclick="document.getElementById('forgotModal').classList.add('hidden')" class="inline-flex justify-center w-full px-4 py-3 text-sm font-bold text-white transition-all bg-blue-600 border border-transparent rounded-xl shadow-lg hover:shadow-blue-500/30 hover:bg-blue-700 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Đã hiểu
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center text-xs text-slate-500 space-y-1">
            <p>&copy; 2026 School EMS. Hệ thống quản lý thiết bị trường học.</p>
        </div>
    </div>
    
</body>
</html>