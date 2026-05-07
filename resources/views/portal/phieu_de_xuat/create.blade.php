@extends('layouts.portal')

@section('title', 'Tạo phiếu đề xuất mới')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Tạo đề xuất mới</h1>
        <p class="text-sm text-slate-500 mt-1">Gửi yêu cầu mua sắm, bổ sung hoặc sửa chữa thiết bị dạy học.</p>
    </div>

    <form action="{{ route('portal.phieu_de_xuat.store') }}" method="POST">
        @csrf

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl mb-6 shadow-sm flex gap-3 items-start">
                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            
            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row gap-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div class="flex-1">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Người đề xuất</label>
                        <div class="text-sm font-bold text-slate-700">{{ Auth::user()->ten }}</div>
                    </div>
                    <div class="flex-1">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tổ chuyên môn</label>
                        <div class="text-sm font-bold text-slate-700">{{ Auth::user()->toBoMon->ten_to ?? 'Chưa cập nhật' }}</div>
                    </div>
                    <div class="flex-1">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Ngày lập</label>
                        <div class="text-sm font-bold text-slate-700">{{ now()->format('d/m/Y') }}</div>
                    </div>
                </div>

                <div>
                    <label for="ghi_chu_de_xuat" class="block text-sm font-bold text-slate-700 mb-2">
                        Nội dung chi tiết đề xuất <span class="text-red-500">*</span>
                    </label>
                    <textarea id="ghi_chu_de_xuat" name="ghi_chu_de_xuat" rows="6" required
                              placeholder="Ví dụ: Đề xuất mua bổ sung 05 kính hiển vi cho phòng thực hành Sinh học vì số lượng hiện tại không đủ cho học sinh..."
                              class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm text-slate-800 transition-colors resize-y leading-relaxed"></textarea>
                    <p class="text-xs text-slate-400 mt-2 font-medium">Tối đa 1000 ký tự. Vui lòng ghi rõ tên thiết bị, số lượng và lý do đề xuất.</p>
                </div>
            </div>

            <div class="bg-slate-50 px-6 sm:px-8 py-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('portal.phieu_de_xuat.history') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-200 rounded-lg transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm inline-flex items-center gap-2">
                    <i class="fa-regular fa-paper-plane"></i> Gửi đề xuất
                </button>
            </div>

        </div>
    </form>
</div>
@endsection