<div x-show="showResetModal" 
     style="display: none;" 
     class="fixed inset-0 z-[100] flex items-center justify-center p-4">
     
    <div x-show="showResetModal" 
         x-transition.opacity.duration.300ms
         @click="showResetModal = false"
         class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm cursor-pointer"></div>

    <div x-show="showResetModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0 scale-90 translate-y-4" 
         x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
         x-transition:leave-end="opacity-0 scale-90 translate-y-4" 
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center z-10">
        
        <div class="mx-auto flex items-center justify-center w-14 h-14 rounded-full bg-amber-50 mb-4">
            <i class="fa-solid fa-rotate-left text-amber-500 text-2xl"></i>
        </div>

        <h3 class="text-lg font-bold text-slate-900" x-text="resetTitle"></h3>
        <p class="mt-2 mb-6 text-sm font-medium text-slate-500 leading-relaxed" x-text="resetMessage"></p>

        <div class="flex items-center justify-center gap-3">
            <button type="button" @click="showResetModal = false" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors">
                Hủy bỏ
            </button>
            <form :action="resetUrl" method="POST" class="m-0">
                @csrf
                <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-amber-500 rounded-xl hover:bg-amber-600 shadow-sm transition-colors">
                    Reset mật khẩu
                </button>
            </form>
        </div>
    </div>
</div>