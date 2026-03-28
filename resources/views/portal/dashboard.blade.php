@extends('layouts.portal')

@section('title', 'Bảng điều khiển - Giáo viên')

@php
    use App\Models\ThietBi;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $thietBis = collect();
    
    if ($user->to_bo_mon_id) {
        $thietBis = ThietBi::where('to_bo_mon_id', $user->to_bo_mon_id)
            ->latest()
            ->take(5)
            ->get();
    }
@endphp

@section('content')
<div class="space-y-8">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">
                Xin chào, <span class="text-blue-600">{{ $user->ten ?? 'Thầy/Cô' }}</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1.5 font-medium">Bạn có thể quản lý và đăng ký mượn thiết bị phục vụ công tác giảng dạy tại đây.</p>
        </div>
        <div class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-xl shadow-sm">
            <i class="fa-regular fa-calendar text-blue-500"></i> {{ \Carbon\Carbon::now()->format('d/m/Y') }}
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="relative bg-blue-600 rounded-3xl p-6 sm:p-8 flex flex-col justify-between overflow-hidden group shadow-lg shadow-blue-500/30 transition-transform duration-300 hover:-translate-y-1">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-500"></div>
            <div class="absolute right-4 bottom-16 text-white/5 text-8xl transform group-hover:scale-110 group-hover:-rotate-3 transition-all duration-700 pointer-events-none">
                <i class="fa-solid fa-boxes-packing"></i>
            </div>

            <div class="relative z-10 flex-1">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-inner">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2 tracking-tight">Mượn Thiết Bị</h3>
                <p class="text-blue-100 text-sm leading-relaxed mb-8">
                    Đăng ký mượn máy chiếu, dụng cụ thí nghiệm cho tiết học sắp tới một cách nhanh chóng.
                </p>
            </div>
            
            <a href="{{ route('portal.phieu-muon.create') ?? '#' }}" class="relative z-10 w-full bg-white text-blue-600 font-bold py-3.5 px-4 rounded-xl text-center shadow-sm hover:shadow-md hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                Tạo Phiếu Ngay <i class="fa-solid fa-arrow-right text-sm"></i>
            </a>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 hover:-translate-y-1 group">
            <div class="flex-1">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </div>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm font-bold">
                        3
                    </span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">Giỏ Mượn Đồ</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-8">
                    Thiết bị bạn đã chọn nhưng chưa gửi yêu cầu duyệt. Hãy kiểm tra lại nhé.
                </p>
            </div>
            
            <a href="{{ route('portal.phieu-muon.create') ?? '#' }}" class="w-full bg-slate-50 text-slate-700 font-semibold py-3.5 px-4 rounded-xl text-center border border-slate-200/80 hover:bg-slate-100 hover:text-emerald-600 hover:border-emerald-200 transition-all">
                Xem Giỏ Hàng
            </a>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 hover:-translate-y-1 group">
            <div class="flex-1">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 text-2xl mb-6 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 tracking-tight">Lịch Sử Hoạt Động</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-8">
                    Theo dõi tình trạng phiếu chờ duyệt, đang mượn hoặc đã hoàn trả.
                </p>
            </div>
            
            <a href="{{ route('portal.phieu-muon.history') ?? '#' }}" class="w-full bg-slate-50 text-slate-700 font-semibold py-3.5 px-4 rounded-xl text-center border border-slate-200/80 hover:bg-slate-100 hover:text-amber-600 hover:border-amber-200 transition-all">
                Tra Cứu Lịch Sử
            </a>
        </div>

    </div>

    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                </i> Thiết bị của {{ $user->toBoMon->ten_to ?? 'bạn' }}
            </h3>
            <a href="{{ route('portal.thiet_bi.index') }}" class="text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors">
                Xem toàn bộ kho
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[700px]">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[12px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="px-6 py-4">Mã TB</th>
                        <th class="px-6 py-4">Tên Thiết Bị</th>
                        <th class="px-6 py-4">Phân Loại</th>
                        <th class="px-6 py-4 text-center">Trạng Thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($thietBis as $tb)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $tb->ma_thiet_bi }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $tb->ten_thiet_bi }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $tb->phan_loai->label() }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($tb->trang_thai->value === 'san_sang')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sẵn sàng
                                </span>
                            @elseif($tb->trang_thai->value === 'dang_muon')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Đang mượn
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Hư hỏng
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                            @if(!$user->to_bo_mon_id)
                                Bạn chưa được phân công vào Tổ bộ môn nào.
                            @else
                                Tổ của bạn hiện chưa có thiết bị nào trong hệ thống.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection