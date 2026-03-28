<div x-data="{ cartCount: {{ count(session('cart', [])) }} }" class="ml-auto">
    <a href="{{ route('portal.phieu-muon.create') }}" class="relative p-2 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all group">
        <i class="fa-solid fa-shopping-cart text-xl"></i>
        <span class="absolute -top-1 -right-1 flex items-center justify-center w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg min-w-[24px]">
            {{ count(session('cart', [])) }}
        </span>
    </a>
</div>

