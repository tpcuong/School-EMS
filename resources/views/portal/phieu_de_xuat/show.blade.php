@extends('layouts.portal')

@section('title', 'Chi tiết đề xuất')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center">
        <a href="{{ route('portal.phieu_de_xuat.history') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        
        <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-xl font-bold text-slate-800">
                Phiếu Đề Xuất #PĐX-{{ str_pad($phieuDeXuat->id, 4, '0', STR_PAD_LEFT) }}
            </h2>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-600 font-medium">
                <i class="fa-regular fa-calendar"></i> Ngày lập: {{ $phieuDeXuat->ngay_lap ? \Carbon\Carbon::parse($phieuDeXuat->ngay_lap)->format('d/m/Y') : '---' }}
            </div>
        </div>

        <div class="p-8 border-b border-slate-100 bg-white">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Người đề xuất</p>
                    <p class="text-[15px] font-semibold text-slate-900">{{ Auth::user()->ten ?? '---' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Tổ chuyên môn</p>
                    <p class="text-[15px] font-semibold text-slate-900">{{ Auth::user()->toBoMon->ten_to ?? '---' }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <p class="text-[11px] font-bold text-slate-800 uppercase tracking-widest mb-4">Nội dung đề xuất chi tiết:</p>
            <div class="p-6 bg-slate-50 border border-slate-100 rounded-xl text-slate-700 leading-relaxed whitespace-pre-wrap text-[15px]">
                {{ $phieuDeXuat->ghi_chu_de_xuat }}
            </div>
        </div>

    </div>
</div>
@endsection