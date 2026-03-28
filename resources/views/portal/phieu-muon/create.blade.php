@extends('layouts.portal')

@section('title', 'Giỏ mượn & Phiếu mượn - Giáo viên')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">
                Giỏ thiết bị ({{ count($cart) }})
            </h1>
            <p class="text-sm text-slate-500 mt-1">Kiểm tra và hoàn tất phiếu mượn</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('portal.thiet-bi.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-colors inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Thêm thiết bị
            </a>
        </div>
    </div>

    @if(empty($cart))
    <!-- Empty Cart -->
    <div class="text-center py-20 border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50">
        <i class="fa-solid fa-basket-shopping text-6xl text-slate-400 mb-6"></i>
        <h3 class="text-2xl font-bold text-slate-700 mb-2">Giỏ hàng trống</h3>
        <p class="text-slate-500 mb-8 max-w-md mx-auto">Thêm thiết bị từ danh sách để bắt đầu tạo phiếu mượn.</p>
        <a href="{{ route('portal.thiet-bi.index') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-blue-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:bg-blue-700 transition-all">
            <i class="fa-solid fa-shop"></i>
            Duyệt thiết bị
        </a>
    </div>
    @else
    <!-- Cart Items -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart List -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-blue-500"></i>
                    Danh sách thiết bị
                </h3>
                <div class="space-y-4 max-h-96 overflow-y-auto">
                    @foreach($thietBis as $tb)
                    <div class="flex group hover:bg-slate-50 rounded-xl p-4 transition-all">
                        <div class="w-16 h-16 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl flex items-center justify-center flex-shrink-0 mr-4">
                            <i class="fa-solid fa-microscope text-2xl text-slate-400"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between mb-1">
                                <h4 class="font-bold text-slate-900 line-clamp-1">{{ $tb->ten_thiet_bi }}</h4>
                                <span class="font-mono text-sm bg-emerald-100 text-emerald-800 px-2 py-1 rounded-full">x{{ $cart[$tb->id] ?? 1 }}</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-slate-500 mb-2">
                                <span class="font-mono">{{ $tb->ma_thiet_bi }}</span>
                                <span>{{ $tb->phan_loai->label() ?? '-' }}</span>
                            </div>
                        </div>
                        <button onclick="removeFromCart({{ $tb->id }})" class="p-2 ml-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors opacity-0 group-hover:opacity-100">
                            <i class="fa-solid fa-trash text-sm"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="space-y-6">
            <!-- Summary Card -->
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-2xl border border-emerald-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-emerald-900 mb-4">Tóm tắt phiếu mượn</h3>
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span>Tổng thiết bị:</span>
                        <span class="font-bold text-slate-900">{{ count($thietBis) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Tổng số lượng:</span>
                        <span class="font-bold text-slate-900">{{ array_sum(array_values($cart)) }}</span>
                    </div>
                </div>
                @if($thietBis->count() > 5)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-6">
                    <i class="fa-solid fa-circle-info text-amber-500 mr-2"></i>
                    <span class="text-xs text-amber-800">Phiếu mượn nhiều thiết bị sẽ cần duyệt lâu hơn</span>
                </div>
                @endif
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('portal.phieu-muon.store') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Ngày mượn <span class="text-red-500">*</span></label>
                    <input type="date" name="ngay_muon" required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all" 
                           value="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Ngày trả dự kiến <span class="text-red-500">*</span></label>
                    <input type="date" name="ngay_tra" required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all"
                           value="{{ \Carbon\Carbon::tomorrow()->addDays(3)->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Lý do mượn <span class="text-red-500">*</span></label>
                    <textarea name="ly_do" required rows="4" placeholder="Mô tả tiết học, số lượng học sinh, mục đích sử dụng..." 
                              class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm resize-vertical transition-all"></textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-3 text-lg">
                    <i class="fa-solid fa-paper-plane"></i>
                    Gửi phiếu mượn
                </button>
            </form>
        </div>
    </div>
    @endif
</div>

<script>
function removeFromCart(id) {
    let cart = JSON.parse(localStorage.getItem('cart') || '{}');
    delete cart[id];
    localStorage.setItem('cart', JSON.stringify(cart));
    location.reload(); // Simple reload for demo
}
</script>
@endsection

