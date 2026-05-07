@extends('layouts.master')

@section('page_title', 'Thống kê Tổng quan')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto h-full flex flex-col relative">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Thống kê Tổng quan</h1>
            <p class="text-sm text-slate-500 mt-1">Theo dõi hoạt động thiết bị, nhập kho và mượn trả hàng tháng • Kỳ báo cáo: <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($tuNgayStr)->format('d/m/Y') }}</span> đến <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($denNgayStr)->format('d/m/Y') }}</span>
                @if(isset($toBoMonId) && $toBoMonId != '')
                    @php 
                        $tenTo = collect($danhSachTo)->firstWhere('id', $toBoMonId)->ten_to ?? ''; 
                    @endphp
                    <span class="font-bold text-blue-600 ml-1"> • {{ $tenTo }}</span>
                @endif
            </p>
        </div>
        <div class="flex gap-2 no-print">
            <a href="{{ route('admin.bao_cao.show', ['tu_ngay' => $tuNgayStr, 'den_ngay' => $denNgayStr, 'to_bo_mon_id' => $toBoMonId ?? '']) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-semibold rounded-xl shadow-sm hover:shadow-md transition-all text-sm">
                <i class="fa-solid fa-print"></i> Xem bản in A4
            </a>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm no-print">
        <form action="{{ route('admin.bao_cao.index') }}" method="GET" class="flex flex-col lg:flex-row items-center gap-4 w-full">
            
            <div class="relative w-full lg:w-64">
                <i class="fa-solid fa-layer-group absolute left-4 top-3.5 text-slate-400 z-10 pointer-events-none"></i>
                <select name="to_bo_mon_id" onchange="this.form.submit()" class="w-full pl-11 pr-8 py-2.5 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-medium text-slate-700 cursor-pointer appearance-none">
                    <option value="">-- Toàn trường --</option>
                    @if(isset($danhSachTo))
                        @foreach($danhSachTo as $to)
                            <option value="{{ $to->id }}" {{ (isset($toBoMonId) && $toBoMonId == $to->id) ? 'selected' : '' }}>{{ $to->ten_to }}</option>
                        @endforeach
                    @endif
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-3.5 text-slate-400 z-10 pointer-events-none text-xs"></i>
            </div>

            <div class="flex flex-1 items-center gap-3 w-full">
                <div class="relative flex-1">
                    <i class="fa-solid fa-calendar-days absolute left-4 top-3.5 text-slate-400 z-10 pointer-events-none"></i>
                    <input type="date" name="tu_ngay" value="{{ $tuNgayStr }}" class="w-full pl-11 pr-4 py-2.5 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-medium text-slate-700 cursor-pointer">
                </div>
                
                <span class="text-slate-400 text-sm font-medium whitespace-nowrap">đến</span>
                
                <div class="relative flex-1">
                    <i class="fa-solid fa-calendar-days absolute left-4 top-3.5 text-slate-400 z-10 pointer-events-none"></i>
                    <input type="date" name="den_ngay" value="{{ $denNgayStr }}" class="w-full pl-11 pr-4 py-2.5 border border-slate-200 bg-slate-50 hover:bg-white rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-medium text-slate-700 cursor-pointer">
                </div>
            </div>
            
            <button type="submit" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-sm shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2 w-full sm:w-auto whitespace-nowrap">
                <i class="fa-solid fa-magnifying-glass"></i> Cập nhật
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
        <div class="group bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl border border-blue-200/50 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2 bg-blue-100 px-2 py-1 inline-block rounded-full">Tổng thiết bị</p>
                    <h3 class="text-3xl font-black text-blue-600 leading-tight mb-1">{{ number_format($thongKe['thiet_bi'] ?? 0) }}</h3>
                    <p class="text-sm text-blue-700 font-medium">hiện có trong kho</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/80 backdrop-blur-sm shadow-lg flex items-center justify-center text-blue-600 text-xl group-hover:scale-110 transition-all">
                    <i class="fa-solid fa-microscope"></i>
                </div>
            </div>
        </div>

        <div class="group bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl border border-indigo-200/50 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-2 bg-indigo-100 px-2 py-1 inline-block rounded-full">Lượt nhập kho</p>
                    <h3 class="text-3xl font-black text-indigo-600 leading-tight mb-1">{{ number_format($thongKe['phieu_nhap'] ?? 0) }}</h3>
                    <p class="text-sm text-indigo-700 font-medium">phiếu trong kỳ</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/80 backdrop-blur-sm shadow-lg flex items-center justify-center text-indigo-600 text-xl group-hover:scale-110 transition-all">
                    <i class="fa-solid fa-file-import"></i>
                </div>
            </div>
        </div>

        <div class="group bg-gradient-to-br from-amber-50 to-amber-100 p-6 rounded-2xl border border-amber-200/50 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-2 bg-amber-100 px-2 py-1 inline-block rounded-full">Lượt mượn trả</p>
                    <h3 class="text-3xl font-black text-amber-600 leading-tight mb-1">{{ number_format($thongKe['phieu_muon'] ?? 0) }}</h3>
                    <p class="text-sm text-amber-700 font-medium">giao dịch trong kỳ</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/80 backdrop-blur-sm shadow-lg flex items-center justify-center text-amber-600 text-xl group-hover:scale-110 transition-all">
                    <i class="fa-solid fa-cart-flatbed"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col h-[340px]">
            <div class="mb-4">
                <h3 class="font-bold text-base text-slate-800 mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-blue-600"></i> Tần suất mượn thiết bị
                </h3>
                <p class="text-xs text-slate-500">Thống kê số lượt thiết bị được mượn theo ngày trong kỳ</p>
            </div>
            <div class="flex-1 relative min-h-0">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col h-[340px]">
            <div class="mb-2 text-center">
                <h3 class="font-bold text-base text-slate-800 mb-1 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-circle-dashed text-emerald-600"></i> Tình trạng tài sản
                </h3>
                <p class="text-xs text-slate-500">Tỷ lệ phân bổ thiết bị theo trạng thái hiện tại</p>
            </div>
            
            <div class="flex-1 relative flex justify-center items-center min-h-0">
                <canvas id="doughnutChart"></canvas>
            </div>
            
            <div class="flex flex-wrap justify-center gap-x-4 gap-y-2 mt-4 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm"></span> Sẵn sàng
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shadow-sm"></span> Đang mượn
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-sm"></span> Hư hỏng
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-500 shadow-sm"></span> Thanh lý
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mt-2">
        <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-blue-600">
                <i class="fa-solid fa-table-list"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-800">Tóm tắt dữ liệu</h3>
                <p class="text-xs text-slate-500 mt-0.5">Bảng thống kê nhanh các chỉ số chính trong kỳ báo cáo</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 uppercase text-[11px] font-bold tracking-widest">
                        <th class="px-6 py-4 text-left">Chỉ số thống kê</th>
                        <th class="px-6 py-4 text-right">Số lượng</th>
                        <th class="px-6 py-4 text-right">Tăng trưởng</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-800">Tổng thiết bị hiện có</td>
                        <td class="px-6 py-4 text-right font-black text-xl text-blue-600">{{ number_format($thongKe['thiet_bi'] ?? 0) }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px] rounded-lg font-bold shadow-sm">
                                <i class="fa-solid fa-arrow-trend-up text-emerald-500"></i> Dữ liệu mới
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-800">Phiếu nhập kho trong kỳ</td>
                        <td class="px-6 py-4 text-right font-black text-xl text-indigo-600">{{ number_format($thongKe['phieu_nhap'] ?? 0) }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-50 border border-slate-200 text-slate-600 text-[11px] rounded-lg font-bold shadow-sm">
                                <i class="fa-solid fa-minus text-slate-400"></i> Ổn định
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-800">Phiếu mượn trả trong kỳ</td>
                        <td class="px-6 py-4 text-right font-black text-xl text-amber-600">{{ number_format($thongKe['phieu_muon'] ?? 0) }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 border border-amber-100 text-amber-700 text-[11px] rounded-lg font-bold shadow-sm">
                                <i class="fa-solid fa-bolt text-amber-500"></i> Hoạt động
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#64748b';

        // --- 1. BIỂU ĐỒ CỘT (Bar Chart) ---
        const barCtx = document.getElementById('barChart').getContext('2d');
        const labelsChart1 = {!! json_encode($labelsChart1 ?? []) !!};
        const dataChart1 = {!! json_encode($dataChart1 ?? []) !!};
        
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: labelsChart1,
                datasets: [{
                    label: 'Số lượt mượn',
                    data: dataChart1,
                    backgroundColor: '#3b82f6',
                    borderRadius: 4,
                    barPercentage: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { padding: 10, cornerRadius: 8 } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, border: { dash: [4, 4] }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // --- 2. BIỂU ĐỒ TRÒN (Doughnut Chart) ---
        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        const dataChart2 = {!! json_encode($dataChart2 ?? [0,0,0,0]) !!};
        
        const totalData = dataChart2.reduce((a, b) => a + b, 0);
        const chartColors = totalData > 0 ? ['#10b981', '#f59e0b', '#ef4444', '#64748b'] : ['#e2e8f0', '#e2e8f0', '#e2e8f0', '#e2e8f0'];

        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Sẵn sàng', 'Đang mượn', 'Hư hỏng', 'Cần thanh lý'],
                datasets: [{
                    data: totalData > 0 ? dataChart2 : [1], 
                    backgroundColor: chartColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: totalData > 0 ? 5 : 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: { 
                    legend: { display: false },
                    tooltip: { 
                        enabled: totalData > 0,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.parsed;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection