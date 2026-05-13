@extends('layouts.portal')

@section('title', 'Danh sách phiếu đề xuất')

@section('content')
<div class="max-w-7xl mx-auto space-y-4" 
     x-data="{ 
        showDeleteModal: false, 
        deleteUrl: '', 
        modalTitle: '', 
        modalMessage: '' 
     }">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Danh sách đề xuất</h1>
            <p class="text-sm text-slate-500 mt-1">Lịch sử các đề xuất mua sắm, sửa chữa thiết bị của bạn.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50 hover:text-blue-600 transition-colors shadow-sm">
                Trở về
            </a>
            <a href="{{ route('portal.phieu_de_xuat.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus"></i> Tạo đề xuất mới
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl shadow-sm text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="px-5 py-4 w-28">Mã ĐX</th>
                        <th class="px-5 py-4 w-32">Ngày lập</th>
                        <th class="px-5 py-4">Nội dung đề xuất</th>
                        <th class="px-5 py-4 text-right w-24">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($phieuDeXuats as $phieu)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        
                        <td class="px-5 py-4 font-bold text-slate-800">
                            #DX-{{ $phieu->id }}
                        </td>

                        <td class="px-5 py-4 text-slate-700 font-medium">
                            {{ $phieu->ngay_lap?->format('d/m/Y') ?? '---' }}
                        </td>

                        <td class="px-5 py-4 text-slate-600 font-medium whitespace-normal leading-relaxed min-w-[300px]">
                            {{ $phieu->ghi_chu_de_xuat }}
                        </td>

                        <td class="px-5 py-4 text-right">
                            <div class="flex justify-end items-center gap-1.5">
                                <a href="{{ route('portal.phieu_de_xuat.show', $phieu->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-50 text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-colors" title="Xem chi tiết">
                                    <i class="fa-regular fa-eye text-sm"></i>
                                </a>
                                
                                <button type="button" 
                                    @click="
                                        showDeleteModal = true; 
                                        deleteUrl = '{{ route('portal.phieu_de_xuat.destroy', $phieu->id) }}'; 
                                        modalTitle = 'Xóa đề xuất'; 
                                        modalMessage = 'Bạn có chắc chắn muốn xóa đề xuất #DX-{{ $phieu->id }} không? Thao tác này không thể hoàn tác.';
                                    "
                                    class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-colors" 
                                    title="Xóa đề xuất">
                                    <i class="fa-regular fa-trash-can text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-16 text-center text-slate-500 bg-slate-50/30">
                            Bạn chưa có đề xuất nào. <a href="{{ route('portal.phieu_de_xuat.create') }}" class="text-blue-600 hover:underline font-semibold">Tạo đề xuất ngay</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($phieuDeXuats->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 bg-white">
            {{ $phieuDeXuats->links() }}
        </div>
        @endif

    </div>
    @include('components.delete-modal')

</div>
@endsection