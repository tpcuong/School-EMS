<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School EMS - Giáo viên')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50/50 text-slate-800 flex flex-col min-h-screen">

    <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center gap-8">
                    <a href="{{ route('portal.dashboard') ?? '#' }}" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="font-bold text-xl text-slate-900 tracking-tight hidden sm:block">School EMS</span>
                    </a>

                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('portal.dashboard') ?? '#' }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('portal.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Bảng điều khiển
                        </a>
                        <a href="{{ route('portal.phieu-muon.create') ?? '#' }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('portal.phieu-muon.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Đăng ký mượn
                        </a>
                        <a href="{{ route('portal.phieu-muon.history') ?? '#' }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('portal.phieu-muon.history') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Lịch sử
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('portal.phieu-muon.create') ?? '#' }}" class="relative p-2 text-slate-500 hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-basket-shopping text-xl"></i>
                        <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 rounded-full border-2 border-white text-[9px] font-bold text-white flex items-center justify-center">3</span>
                    </a>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 p-1 rounded-full hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-200">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-bold text-slate-800">{{ auth()->user()->ten ?? 'Giáo viên' }}</p>
                                <p class="text-[11px] font-medium text-slate-500">{{ auth()->user()->toBoMon->ten_to ?? 'Chưa có tổ' }}</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm border border-blue-200">
                                {{ substr(auth()->user()->ten ?? 'G', 0, 1) }}
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 mr-1 hidden sm:block"></i>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100" 
                             x-transition:enter-start="transform opacity-0 scale-95" 
                             x-transition:enter-end="transform opacity-100 scale-100" 
                             x-transition:leave="transition ease-in duration-75" 
                             x-transition:leave-start="transform opacity-100 scale-100" 
                             x-transition:leave-end="transform opacity-0 scale-95" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 z-50" style="display: none;">
                            
                            <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                                <p class="text-sm font-bold text-slate-800">{{ auth()->user()->ten ?? 'Giáo viên' }}</p>
                                <p class="text-xs text-slate-500">{{ auth()->user()->toBoMon->ten_to ?? 'Chưa có tổ' }}</p>
                            </div>

                            <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium">
                                <i class="fa-regular fa-user w-5"></i> Hồ sơ cá nhân
                            </a>
                            
                            <form method="POST" action="{{ route('logout') ?? '#' }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm text-slate-500 font-medium">
            &copy; {{ date('Y') }} Hệ thống Quản lý Thiết bị Trường học.
        </div>
    </footer>

</body>
</html>