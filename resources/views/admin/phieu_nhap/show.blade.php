@extends('layouts.master')

@section('page_title', 'Chi tiết Phiếu Nhập')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center no-print">
        <a href="{{ route('admin.phieu_nhap.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors shadow-sm inline-block">
            &larr; Quay lại danh sách
        </a>
        <button onclick="window.print()" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm inline-block">
            In phiếu nhập
        </button>
    </div>

    <div class="bg-white border border-slate-200 p-8 sm:p-12 shadow-sm rounded-xl print:border-none print:shadow-none print:p-0 print:rounded-none">
        
        <div class="flex justify-between items-start mb-8 text-[15px] text-slate-900">
            <div class="text-center">
                <p class="font-semibold">SỞ GIÁO DỤC VÀ ĐÀO TẠO</p>
                <p class="font-bold border-b-2 border-slate-900 pb-0.5 inline-block">TRƯỜNG THPT Võ Thành Trinh</p>
            </div>
            <div class="text-center">
                <p class="font-bold">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</p>
                <p class="font-semibold border-b-2 border-slate-900 pb-0.5 inline-block">Độc lập - Tự do - Hạnh phúc</p>
            </div>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-slate-900 uppercase">Phiếu Nhập Thiết Bị Dạy Học</h1>
            <p class="text-sm text-slate-700 mt-1">Số: PN-{{ str_pad($phieuNhap->id, 4, '0', STR_PAD_LEFT) }}</p>
            <p class="text-sm text-slate-700">Ngày lập trên hệ thống: {{ $phieuNhap->created_at->format('d/m/Y') }}</p>
        </div>

        <div class="mb-6 text-[15px] text-slate-900 leading-loose">
            <p><span class="font-semibold">Người lập phiếu:</span> {{ $phieuNhap->nguoiDung->ten ?? '......................................................................' }}</p>
            <p><span class="font-semibold">Tổ chuyên môn nhận:</span> {{ $phieuNhap->toBoMon->ten_to ?? '......................................................................' }}</p>
            <p><span class="font-semibold">Ngày nhập kho thực tế:</span> {{ \Carbon\Carbon::parse($phieuNhap->ngay_nhap)->format('d/m/Y') }}</p>
            <p><span class="font-semibold">Nguồn gốc nhập:</span> {{ $phieuNhap->ghi_chu ?: '................................................................................................................' }}</p>
        </div>

        <div class="mb-8">
            <p class="font-semibold text-slate-900 mb-2 text-[15px]">Danh sách thiết bị tiếp nhận:</p>
            <table class="w-full text-left border-collapse border border-slate-900">
                <thead>
                    <tr class="bg-slate-100 text-slate-900 text-[14px]">
                        <th class="border border-slate-900 px-3 py-2 text-center w-12">STT</th>
                        <th class="border border-slate-900 px-3 py-2 text-center w-28">Mã TB</th>
                        <th class="border border-slate-900 px-3 py-2 text-center">Tên thiết bị tài sản</th>
                        <th class="border border-slate-900 px-3 py-2 text-center w-32">Phân loại</th>
                        <th class="border border-slate-900 px-3 py-2 text-center w-20">ĐVT</th>
                        <th class="border border-slate-900 px-3 py-2 text-center w-28">Nước SX</th>
                        <th class="border border-slate-900 px-3 py-2 text-center w-32">Đơn giá</th>
                    </tr>
                </thead>
                <tbody class="text-slate-900 text-[15px]">
                    @forelse($phieuNhap->thietBis as $index => $tb)
                    <tr>
                        <td class="border border-slate-900 px-3 py-2 text-center">{{ $index + 1 }}</td>
                        <td class="border border-slate-900 px-3 py-2 font-mono text-center">{{ $tb->ma_thiet_bi }}</td>
                        <td class="border border-slate-900 px-3 py-2">{{ $tb->ten_thiet_bi }}</td>
                        <td class="border border-slate-900 px-3 py-2 text-center">{{ $tb->phan_loai->label() }}</td>
                        
                        <td class="border border-slate-900 px-3 py-2 text-center">
                            {{ \App\Enums\DonViTinhEnum::tryFrom($tb->pivot->don_vi_tinh)?->label() ?? 'Cái' }}
                        </td>
                        
                        <td class="border border-slate-900 px-3 py-2 text-center">
                            {{ $tb->pivot->nuoc_san_xuat ?: '---' }}
                        </td>
                        
                        <td class="border border-slate-900 px-3 py-2 text-right font-semibold">
                            {{ number_format($tb->pivot->don_gia ?? 0, 0, ',', '.') }} đ
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="border border-slate-900 px-3 py-6 text-center text-slate-600 italic">Chưa có thiết bị nào trong danh sách.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-start pt-4 text-center text-slate-900">
            <div class="w-1/2">
                <p class="font-bold mb-1">Đại diện Tổ chuyên môn</p>
                <p class="text-[13px] italic mb-24">(Người nhận - Ký & ghi rõ họ tên)</p>
            </div>
            <div class="w-1/2">
                <p class="text-[14px] italic mb-1">An Giang, ngày ...... tháng ...... năm 202...</p>
                <p class="font-bold mb-1">Người lập phiếu</p>
                <p class="text-[13px] italic mb-24">(Người giao - Ký & ghi rõ họ tên)</p>
                <p class="font-semibold">{{ $phieuNhap->nguoiDung->ten ?? '' }}</p>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS Tối ưu riêng cho in ấn */
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm; /* Căn lề chuẩn văn bản */
        }
        body {
            background-color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endsection