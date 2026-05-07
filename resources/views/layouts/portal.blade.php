<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School EMS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 flex flex-col min-h-screen">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="text-lg font-bold tracking-tight text-slate-800 hidden sm:block">School <span class="text-blue-600">EMS</span></span>
                    </a>

                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('portal.dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('portal.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i class="fa-solid fa-chart-pie mr-1.5 opacity-70"></i> Tổng quan
                        </a>
                        <a href="{{ route('portal.thiet_bi.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('portal.thiet_bi.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i class="fa-solid fa-boxes-stacked mr-1.5 opacity-70"></i> Kho thiết bị
                        </a>
                        <a href="{{ route('portal.phieu_muon.history') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('portal.phieu_muon.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i class="fa-solid fa-clipboard-list mr-1.5 opacity-70"></i> Lịch sử phiếu mượn
                        </a>
                        <a href="{{ route('portal.phieu_de_xuat.history') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('portal.phieu_de_xuat.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i class="fa-solid fa-file-signature mr-1.5 opacity-70"></i> Đề xuất
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="h-5 w-px bg-slate-200 hidden sm:block"></div>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 group focus:outline-none">
                            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center border border-blue-100 group-hover:border-blue-300 transition-colors overflow-hidden shadow-sm">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->ten ?? 'G') }}&background=eff6ff&color=2563eb&bold=true" alt="Avatar" class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-bold text-slate-700 hidden sm:block group-hover:text-blue-600 transition-colors">{{ auth()->user()->ten ?? 'Giáo viên' }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 hidden sm:block"></i>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                            x-transition.opacity.duration.200ms
                            class="absolute right-0 mt-3 w-56 bg-white border border-slate-200 shadow-lg rounded-2xl py-2 z-50" style="display: none;">
                            
                            <div class="px-4 py-3 border-b border-slate-100 mb-1">
                                <p class="text-sm font-bold text-slate-800">{{ auth()->user()->ten ?? 'Giáo viên' }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email ?? '' }}</p>
                            </div>

                            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium transition-colors">
                                <i class="fa-regular fa-id-badge w-4 text-center"></i> Hồ sơ cá nhân
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 py-8 w-full">
        @yield('content')
    </main>

</body>
</html>