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
                <a href="{{ url('/admin/dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-house w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Dashboard</span>
                </a>
            </div>

            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kho & Thiết bị</p>
            </div>
            
            <div class="px-3 space-y-1">
                @if(Auth::user()->vai_tro->value === 'admin')
                <a href="{{ url('/admin/to-bo-mon') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/to-bo-mon*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-layer-group w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/to-bo-mon*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Tổ bộ môn</span>
                </a>
                @endif
                
                <a href="{{ url('/admin/thiet-bi') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/thiet-bi*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-microscope w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/thiet-bi*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Thiết bị</span>
                </a>
                
                <a href="{{ url('/admin/phieu-nhap') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/phieu-nhap*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-file-import w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/phieu-nhap*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Phiếu nhập</span>
                </a>
            </div>

            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Mượn & Trả</p>
            </div>
            
            <div class="px-3">
                <a href="{{ url('/admin/phieu-muon') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/phieu-muon*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-cart-flatbed w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/phieu-muon*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Phiếu Mượn - Trả</span>
                </a>
            </div>

            @if(Auth::user()->vai_tro->value === 'admin')
            <div class="px-7 py-3 mt-2">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Hệ Thống</p>
            </div>
            
            <div class="px-3">
                <a href="{{ url('/admin/nguoi-dung') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('admin/nguoi-dung*') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users-gear w-6 text-center text-[18px] transition-transform group-hover:-translate-y-0.5 {{ request()->is('admin/nguoi-dung*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                    <span class="ml-2 font-semibold text-[14px]">Người dùng</span>
                </a>
            </div>
            @endif

        </nav>

        <div class="p-4 border-t border-white/5">
            <form method="POST" action="{{ route('logout') ?? '#' }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-3 rounded-xl text-red-400 bg-red-500/10 hover:bg-red-500 hover:text-white transition-all duration-200 group font-semibold text-[14px]">
                    <i class="fa-solid fa-right-from-bracket mr-2 transition-transform group-hover:-translate-x-1"></i>
                    Đăng xuất
                </button>
            </form>
        </div>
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

                <div class="flex items-center gap-3 cursor-pointer group">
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
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center border-2 border-blue-100 group-hover:border-blue-300 transition-colors overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->ten ?? 'U') }}&background=eff6ff&color=2563eb&bold=true" alt="Avatar" class="w-full h-full object-cover">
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