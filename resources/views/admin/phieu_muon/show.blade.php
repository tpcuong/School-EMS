@extends('layouts.master')

@section('page_title', 'Chi tiết Phiếu Mượn')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex justify-between items-center no-print">
        <a href="{{ route('admin.phieu_muon.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors shadow-sm inline-block">
            &larr; Quay lại danh sách
        </a>
        <button onclick="window.print()" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm inline-block">
            <i class="fa-solid fa-print mr-1"></i> In phiếu mượn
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
            <h1 class="text-2xl font-bold text-slate-900 uppercase">Phiếu Mượn Thiết Bị Dạy Học</h1>
            <p class="text-sm text-slate-700 mt-1">Số: <span class="font-bold">{{ $phieuMuon->ma_phieu ?? 'PM-'.str_pad($phieuMuon->id, 4, '0', STR_PAD_LEFT) }}</span></p>
            <p class="text-sm text-slate-700">Trạng thái phiếu: 
                <span class="font-bold italic">
                    {{ $phieuMuon->trang_thai->value == 'cho_duyet' ? 'Chờ duyệt' : 
                      ($phieuMuon->trang_thai->value == 'da_duyet' ? 'Đang mượn' : 
                      ($phieuMuon->trang_thai->value == 'da_tra' ? 'Đã trả' : 'Từ chối/Hủy')) }}
                </span>
            </p>
        </div>

        <div class="mb-6 text-[15px] text-slate-900 leading-loose">
            <p><span class="font-semibold">Họ tên giáo viên mượn:</span> {{ $phieuMuon->nguoiMuon->ten ?? '......................................................................' }}</p>
            <p><span class="font-semibold">Nguồn mượn:</span> 
                @if($phieuMuon->to_bo_mon_id == 1 || empty($phieuMuon->to_bo_mon_id))
                    Kho dùng chung toàn trường
                @else
                    {{ $phieuMuon->toBoMon->ten_to ?? '......................................................................' }}
                @endif
            </p>
            <div class="flex gap-10">
                <p><span class="font-semibold">Ngày mượn:</span> {{ \Carbon\Carbon::parse($phieuMuon->ngay_muon)->format('d/m/Y') }}</p>
                <p><span class="font-semibold">Ngày trả:</span> {{ $phieuMuon->ngay_tra ? \Carbon\Carbon::parse($phieuMuon->ngay_tra)->format('d/m/Y') : '..............................' }}</p>
            </div>
            <p><span class="font-semibold">Tên bài dạy:</span> {{ $phieuMuon->thietBis->first()->pivot->ly_do ?? '................................................................................................................' }}</p>
        </div>

        <div class="mb-8">
            <p class="font-semibold text-slate-900 mb-2 text-[15px]">Danh sách thiết bị mượn:</p>
            <table class="w-full text-left border-collapse border border-slate-900 text-[13px]">
                <thead>
                    <tr class="bg-slate-50 text-slate-900 text-[14px]">
                        <th class="border border-slate-900 px-2 py-2 text-center w-10">STT</th>
                        <th class="border border-slate-900 px-2 py-2 text-center w-24">Mã TB</th>
                        <th class="border border-slate-900 px-2 py-2 text-center">Tên thiết bị tài sản</th>
                        <th class="border border-slate-900 px-2 py-2 text-center w-16">ĐVT</th>
                        <th class="border border-slate-900 px-2 py-2 text-center w-24">Loại thiết bị</th>
                        <th class="border border-slate-900 px-2 py-2 text-center w-24">Tình trạng</th>
                        <th class="border border-slate-900 px-2 py-2 text-center w-24">Ký nhận</th>
                    </tr>
                </thead>
                <tbody class="text-slate-900">
                    @forelse($phieuMuon->thietBis as $index => $tb)
                    <tr>
                        <td class="border border-slate-900 px-2 py-2 text-center">{{ $index + 1 }}</td>
                        <td class="border border-slate-900 px-2 py-2 font-mono text-center text-[12px]">{{ $tb->ma_thiet_bi }}</td>
                        <td class="border border-slate-900 px-2 py-2">{{ $tb->ten_thiet_bi }}</td>
                        
                        <td class="border border-slate-900 px-2 py-2 text-center">{{ $tb->don_vi_tinh?->label() ?? '---' }}</td>
                        <!-- Cột Nước SX đã đổi thành Loại thiết bị -->
                        <td class="border border-slate-900 px-2 py-2 text-center">{{ $tb->phan_loai?->label() ?? '---' }}</td>
                        
                        <td class="border border-slate-900 px-2 py-2 text-center font-medium">Tốt</td>
                        <td class="border border-slate-900 px-2 py-2 text-center"></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="border border-slate-900 px-3 py-6 text-center text-slate-600 italic">Không có dữ liệu thiết bị.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <p class="text-[13px] italic mt-2">* Cán bộ/Giáo viên mượn thiết bị chịu trách nhiệm bảo quản và hoàn trả đúng thời hạn, đúng tình trạng ban đầu.</p>
        </div>

        <div class="flex justify-between items-start pt-4 text-center text-slate-900 mt-8 page-break-inside-avoid">
            
            <div class="w-1/3">
                <p class="text-[14px] italic mb-1 invisible">Spacer</p>
                <p class="font-bold mb-1">Người duyệt</p>
                <p class="text-[13px] italic mb-24">(Ký & ghi rõ họ tên)</p>
                <p class="font-semibold">{{ $phieuMuon->nguoiDuyet->ten ?? '' }}</p>
            </div>          
            
            <div class="w-1/3">
                <p class="text-[14px] italic mb-1">An Giang, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</p>
                <p class="font-bold mb-1">Giáo viên mượn</p>
                <p class="text-[13px] italic mb-24">(Người nhận - Ký & ghi rõ họ tên)</p>
                <p class="font-semibold">{{ $phieuMuon->nguoiMuon->ten ?? '' }}</p>
            </div>
            
        </div>
    </div>
</div>
@endsection