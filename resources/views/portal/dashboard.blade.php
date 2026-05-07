@extends('layouts.portal')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    
    <!-- HEADER TỔNG QUAN -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-4">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-indigo-100 text-blue-600 rounded-[1.5rem] flex items-center justify-center text-2xl font-black shadow-inner border border-white">
                {{ mb_substr(auth()->user()->ten ?? 'G', 0, 1) }}
            </div>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">
                    Xin chào, <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">{{ auth()->user()->ten ?? 'Thầy/Cô' }}</span>
                </h1>
                <p class="text-slate-500 text-sm mt-1.5 font-medium flex items-center gap-2">
                    <span class="relative flex h-2.5 w-2.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    SchoolEMS - Sẵn sàng cho ngày làm việc mới!
                </p>
            </div>
        </div>

        <div class="bg-white/60 backdrop-blur-md px-6 py-3.5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-calendar-day text-lg"></i>
            </div>
            <div class="text-left">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-0.5">Hôm nay</span>
                <span class="text-sm font-black text-slate-800">{{ now()->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>

    <!-- BENTO GRID SYSTEM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- THẺ CHÍNH (HERO CALL-TO-ACTION) -->
        <div class="lg:col-span-6 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 rounded-[2rem] p-8 sm:p-10 text-white shadow-2xl shadow-blue-900/20 relative overflow-hidden group">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-400/30 blur-3xl rounded-full group-hover:bg-blue-400/40 transition-colors duration-700"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-500/30 blur-3xl rounded-full"></div>
            
            <div class="absolute bottom-6 right-6 text-white/10 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-700">
                <i class="fa-solid fa-boxes-stacked text-8xl sm:text-[10rem]"></i>
            </div>
            
            <div class="relative z-10 h-full flex flex-col justify-between items-start">
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur-md text-blue-50 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6">
                        <i class="fa-solid fa-bolt text-amber-300"></i> Phím tắt
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black mb-4 leading-tight tracking-tight text-white">Đăng ký mượn<br>Thiết bị & Dụng cụ</h2>
                    <p class="text-blue-100/90 text-sm mb-8 leading-relaxed max-w-sm font-medium">
                        Duyệt nhanh kho thiết bị của tổ chuyên môn và kho dùng chung toàn trường để chuẩn bị cho bài giảng.
                    </p>
                </div>
                
                <a href="{{ route('portal.phieu_muon.create') }}" class="group/btn inline-flex items-center justify-center bg-white text-blue-700 px-7 py-4 rounded-2xl font-black text-sm shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:shadow-[0_8px_30px_rgba(255,255,255,0.2)] hover:bg-blue-50 transition-all duration-300 hover:-translate-y-1">
                    <i class="fa-solid fa-plus mr-3 group-hover/btn:rotate-90 transition-transform duration-300"></i> Tạo Phiếu Mượn
                </a>
            </div>
        </div>

        <!-- CÁC THẺ THỐNG KÊ & CHỨC NĂNG PHỤ -->
        <div class="lg:col-span-6 grid grid-cols-2 gap-4 sm:gap-6">
            
            <!-- Kho Tổ + Dùng chung -->
            <div class="bg-white border border-slate-200/60 p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col relative overflow-hidden group">
                <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-100 text-slate-600 rounded-2xl border border-slate-200 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid fa-cubes text-2xl"></i>
                </div>
                <div class="mt-auto">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Thiết bị khả dụng</p>
                    <p class="text-lg font-black text-slate-800 truncate" title="Bao gồm Tổ {{ auth()->user()->toBoMon->ten_to ?? '' }} và Dùng chung">
                        Thiết bị sẳn sàng
                    </p>
                </div>
                <div class="absolute top-6 right-6 text-right">
                    <span class="block text-4xl font-black text-blue-600 tracking-tighter">{{ $tongThietBi ?? 0 }}</span>
                </div>
            </div>

            <!-- Phiếu Chờ -->
            <div class="bg-white border border-slate-200/60 p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col relative overflow-hidden group">
                <div class="w-14 h-14 bg-gradient-to-br from-amber-50 to-orange-50 text-amber-500 rounded-2xl border border-amber-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-12 transition-transform duration-300">
                    <i class="fa-solid fa-file-circle-question text-2xl"></i>
                </div>
                <div class="mt-auto">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Phiếu của tôi</p>
                    <p class="text-lg font-black text-slate-800">Đang chờ duyệt</p>
                </div>
                <div class="absolute top-6 right-6 text-right">
                    <span class="block text-4xl font-black text-amber-500 tracking-tighter">{{ $phieuCho ?? 0 }}</span> 
                </div>
            </div>

            <!-- Nút Lịch Sử Mượn -->
            <a href="{{ route('portal.phieu_muon.history') }}" class="bg-slate-900 p-6 rounded-[2rem] shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-between col-span-2 sm:col-span-1 group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-slate-800 rounded-full blur-xl group-hover:bg-blue-500/30 transition-colors"></div>
                <div class="relative z-10 flex flex-col gap-4 w-full">
                    <div class="w-12 h-12 bg-slate-800 text-slate-300 rounded-2xl flex items-center justify-center border border-slate-700">
                        <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                    </div>
                    <div class="flex items-end justify-between w-full">
                        <div>
                            <span class="font-black text-white block text-lg tracking-tight">Lịch sử mượn</span>
                            <span class="text-xs text-slate-400 mt-1 block font-medium">Tiến độ phê duyệt</span>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-500 group-hover:text-white transition-colors bg-slate-800 w-8 h-8 flex items-center justify-center rounded-full"></i>
                    </div>
                </div>
            </a>

            <!-- Nút Tạo Đề Xuất -->
            <a href="{{ route('portal.phieu_de_xuat.create') }}" class="bg-white border border-slate-200/60 p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-between col-span-2 sm:col-span-1 group">
                <div class="flex flex-col gap-4 w-full">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center border border-emerald-100">
                        <i class="fa-solid fa-file-signature text-xl"></i>
                    </div>
                    <div class="flex items-end justify-between w-full">
                        <div>
                            <span class="font-black text-slate-800 block text-lg tracking-tight">Tạo đề xuất</span>
                            <span class="text-xs text-slate-500 mt-1 block font-medium">Mua sắm, sửa chữa</span>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-300 group-hover:text-emerald-500 transition-colors bg-slate-50 group-hover:bg-emerald-50 w-8 h-8 flex items-center justify-center rounded-full"></i>
                    </div>
                </div>
            </a>

        </div>
    </div>

    <!-- BẢNG THIẾT BỊ ĐẦY ĐỦ THÔNG TIN -->
    <div class="bg-white border border-slate-200/60 rounded-[2rem] overflow-hidden shadow-sm flex flex-col">
        <div class="px-8 py-6 bg-white border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50/80 text-blue-600 flex items-center justify-center border border-blue-100/50">
                    <i class="fa-solid fa-list-ul"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-800 text-lg tracking-tight">Thiết bị khả dụng</h3>
                    <p class="text-xs text-slate-500 mt-0.5 font-medium">Các thiết bị thuộc Tổ chuyên môn và Kho dùng chung</p>
                </div>
            </div>
            <a href="{{ route('portal.thiet_bi.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-slate-50 text-slate-600 text-xs font-black uppercase tracking-wider rounded-xl border border-slate-200 hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all">
                Xem toàn bộ kho <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap min-w-[900px]">
                <thead>
                    <tr class="bg-slate-50/30 text-slate-400 text-[11px] font-black uppercase tracking-widest border-b border-slate-100">
                        <th class="px-6 py-4 w-28">Mã số</th>
                        <th class="px-6 py-4">Tên thiết bị</th>
                        <th class="px-6 py-4 text-center">Phân loại</th>
                        <th class="px-6 py-4 text-center">ĐVT</th> 
                        <th class="px-6 py-4 text-center">Nước SX</th>
                        <th class="px-6 py-4 text-center">Nguồn kho</th>
                        <th class="px-6 py-4 text-right w-36">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($thietBis as $tb)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">{{ $tb->ma_thiet_bi }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800 text-[14px]">{{ $tb->ten_thiet_bi }}</td>
                        
                        <td class="px-6 py-4 text-center font-medium text-slate-500">{{ $tb->phan_loai?->label() ?? '---' }}</td>
                        <td class="px-6 py-4 text-center font-medium text-slate-500">{{ $tb->don_vi_tinh?->label() ?? '---' }}</td>
                        <td class="px-6 py-4 text-center font-medium text-slate-500">{{ $tb->nuoc_san_xuat ?: '---' }}</td>
                        
                        <td class="px-6 py-4 text-center">
                            @if($tb->to_bo_mon_id == 1)
                                <span class="font-bold text-slate-600">Dùng chung</span>
                            @else
                                <span class="font-bold text-slate-600">{{ $tb->toBoMon->ten_to ?? 'Tổ' }}</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
                            @if(($tb->trang_thai?->value ?? '') === 'san_sang')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sẵn sàng
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-black bg-slate-50 text-slate-500 border border-slate-200/50">
                                    <i class="fa-solid fa-lock text-[10px]"></i> Đang mượn
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-20 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-[1.5rem] flex items-center justify-center mx-auto mb-5 border border-slate-100 shadow-sm">
                                <i class="fa-solid fa-box-open text-4xl text-slate-300"></i>
                            </div>
                            <h4 class="text-lg font-black text-slate-800 mb-1.5">Chưa có thiết bị nào</h4>
                            <p class="text-sm font-medium text-slate-500">Vui lòng liên hệ bộ phận quản trị thiết bị để được hỗ trợ.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection