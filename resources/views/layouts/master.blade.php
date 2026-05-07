<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - School EMS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }
        .sidebar-scroll:hover::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800 flex">

    <aside class="w-[260px] bg-slate-900 fixed inset-y-0 left-0 z-40 flex flex-col transition-all duration-300 h-screen shadow-2xl shadow-slate-900/20">
        
        <div class="h-[76px] flex items-center px-6 border-b border-white/5">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center shadow-lg shadow-blue-500/30 mr-3">
                <i class="fa-solid fa-graduation-cap text-white text-sm"></i>
            </div>
            <h1 class="text-white font-bold text-lg tracking-wide">
                School <span class="text-blue-400 font-extrabold">EMS</span>
            </h1>
        </div>

        <nav class="flex-1 py-6 sidebar-scroll overflow-y-auto overflow-x-hidden space-y-1">
            
            <div class="px-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-house w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Dashboard</span>
                </a>
            </div>

            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kho & Thiết bị</p>
            </div>
            
            <div class="px-3 space-y-1">
                @if(Auth::user()->vai_tro->value === 'admin')
                <a href="{{ route('admin.to_bo_mon.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.to_bo_mon.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-layer-group w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.to_bo_mon.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Tổ bộ môn</span>
                </a>
                @endif
                
                <a href="{{ route('admin.thiet_bi.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.thiet_bi.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-microscope w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.thiet_bi.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Thiết bị</span>
                </a>
                
                <a href="{{ route('admin.phieu_nhap.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.phieu_nhap.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-file-import w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.phieu_nhap.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Phiếu nhập</span>
                </a>
            </div>

            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Mượn & Trả</p>
            </div>
            
            <div class="px-3 space-y-1">
                <a href="{{ route('admin.phieu_muon.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.phieu_muon.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-cart-flatbed w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.phieu_muon.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Phiếu Mượn - Trả</span>
                </a>

                @if(Auth::user()->vai_tro->value === 'admin')
                <a href="{{ route('admin.phieu_de_xuat.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.phieu_de_xuat.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-clipboard-list w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.phieu_de_xuat.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Phiếu đề xuất</span>
                </a>
                @endif
            </div>

            
            @if(Auth::user()->vai_tro->value === 'admin')
            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Phân Tích & Báo Cáo</p>
            </div>
            
            <div class="px-3 space-y-1">
                <a href="{{ route('admin.bao_cao.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.bao_cao.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.bao_cao.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Thống kê & Báo cáo</span>
                </a>
            </div>
            @endif

            @if(Auth::user()->vai_tro->value === 'admin')
            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Hệ Thống</p>
            </div>
            
            <div class="px-3 space-y-1">
                <a href="{{ route('admin.nguoi_dung.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.nguoi_dung.*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users-gear w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->routeIs('admin.nguoi_dung.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Quản lý người dùng</span>
                </a>
            </div>
            @endif

        </nav>
    </aside>

    <div class="flex-1 ml-[260px] min-h-screen flex flex-col relative">
        <header class="h-[76px] bg-white/80 backdrop-blur-md flex items-center justify-between px-8 shadow-sm border-b border-slate-200/60 sticky top-0 z-30">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">@yield('page_title', 'Hệ thống quản lý thiết bị')</h2>
                <p class="text-xs font-medium text-slate-500 mt-0.5">Trường THPT Võ Thành Trinh</p>
            </div>
            
            <div class="flex items-center gap-5">
                <button class="relative p-2 text-slate-400 hover:text-blue-600 transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-1 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <div class="h-8 w-px bg-slate-200"></div>

                <div x-data="{ open: false }" class="relative">
                    <div @click="open = !open" class="flex items-center gap-2 cursor-pointer group">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors">
                                {{ Auth::user()->ten ?? 'Tài khoản' }}
                            </p>
                            <p class="text-[11px] font-medium text-slate-500">
                                @if(Auth::user()->vai_tro->value === 'admin')
                                    Quản trị viên
                                @else
                                    Cán bộ Thiết bị
                                @endif
                            </p>
                        </div>
                        <div class="w-10 h-10 ml-1 rounded-full bg-blue-50 flex items-center justify-center border-2 border-blue-100 group-hover:border-blue-300 transition-colors overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->ten ?? 'U') }}&background=eff6ff&color=2563eb&bold=true" alt="Avatar" class="w-full h-full object-cover">
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 group-hover:text-blue-500 transition-colors ml-1"></i>
                    </div>

                    <div x-show="open" @click.away="open = false" 
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        class="absolute right-0 mt-4 w-56 bg-white border border-slate-200 shadow-xl rounded-2xl py-2 z-50" style="display: none;">
                        
                        <div class="px-4 py-3 border-b border-slate-100 mb-1 bg-slate-50/50">
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->ten ?? 'Tài khoản' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>

                        <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium transition-colors">                            
                            <i class="fa-regular fa-id-badge w-4 text-center"></i> Hồ sơ cá nhân
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 font-bold transition-colors">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i> Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6 md:p-8 flex-1 bg-slate-50">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>