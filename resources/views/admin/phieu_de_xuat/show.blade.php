@extends('layouts.master')

@section('page_title', 'Chi tiết Phiếu Đề Xuất')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div>
        <a href="{{ route('admin.phieu_de_xuat.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
            <h1 class="text-xl font-bold text-slate-800">
                Phiếu Đề Xuất #PĐX-{{ str_pad($phieu->id, 4, '0', STR_PAD_LEFT) }}
            </h1>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium bg-white border border-slate-200 text-slate-600 shadow-sm">
                <i class="fa-regular fa-calendar"></i> 
                Ngày lập: {{ \Carbon\Carbon::parse($phieu->ngay_lap)->format('d/m/Y') }}
            </span>
        </div>

        <div class="p-6 sm:p-8 border-b border-slate-100">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">Người đề xuất</p>
                    <p class="text-base font-bold text-slate-900">{{ $phieu->nguoiDung->ten ?? 'Không xác định' }}</p>
                    
                </div>
                <div>
                    <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tổ chuyên môn</p>
                    <p class="text-base font-bold text-slate-900">{{ $phieu->toBoMon->ten_to ?? 'Chưa phân công' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <h3 class="text-[13px] font-bold text-slate-800 uppercase tracking-wider mb-4">Nội dung đề xuất chi tiết:</h3>
            <div class="bg-slate-50 p-5 sm:p-6 rounded-xl border border-slate-100 text-slate-800 leading-relaxed whitespace-pre-wrap text-[15px]">
{{ $phieu->ghi_chu_de_xuat }}
            </div>
        </div>

    </div>
</div>
@endsection