<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThietBi;
use App\Models\PhieuMuon;
use App\Models\PhieuNhap;
use App\Models\ToBoMon;
use App\Enums\TrangThaiThietBiEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->vai_tro->value !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập chức năng Thống kê của Quản trị viên.');
        }

        $tuNgayStr  = $request->input('tu_ngay', now()->startOfMonth()->format('Y-m-d'));
        $denNgayStr = $request->input('den_ngay', now()->endOfMonth()->format('Y-m-d'));
        $toBoMonId  = $request->input('to_bo_mon_id'); 

        $tuNgay  = Carbon::parse($tuNgayStr)->startOfDay();
        $denNgay = Carbon::parse($denNgayStr)->endOfDay();

        $tbQuery = ThietBi::query();
        $pmQuery = PhieuMuon::query();
        $pnQuery = PhieuNhap::query(); // ĐÃ THÊM: Tạo query cho Phiếu Nhập

        // Nếu Admin chọn 1 tổ cụ thể, lọc tất cả theo tổ đó
        if ($toBoMonId) {
            $tbQuery->where('to_bo_mon_id', $toBoMonId);
            $pmQuery->where('to_bo_mon_id', $toBoMonId);
            $pnQuery->where('to_bo_mon_id', $toBoMonId); 
        }

        $thongKe = [
            'thiet_bi'   => (clone $tbQuery)->count(),
            'phieu_nhap' => (clone $pnQuery)->whereBetween('created_at', [$tuNgay, $denNgay])->count(), // ĐÃ FIX: Dùng pnQuery đã lọc
            'phieu_muon' => (clone $pmQuery)->whereBetween('ngay_muon', [$tuNgay, $denNgay])->count(),
        ];

        $phieuMuonsChart = (clone $pmQuery)->whereBetween('ngay_muon', [$tuNgay, $denNgay])
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->ngay_muon)->format('Y-m-d');
            });

        $labelsChart1 = [];
        $dataChart1 = [];
        $period = CarbonPeriod::create($tuNgay, $denNgay);
        foreach ($period as $date) {
            $dateString = $date->format('Y-m-d');
            $labelsChart1[] = $date->format('d/m');
            $dataChart1[] = isset($phieuMuonsChart[$dateString]) ? $phieuMuonsChart[$dateString]->count() : 0;
        }

        $tbSanSang = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::SAN_SANG)->count();
        $tbDangMuon = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::DANG_MUON)->count();
        $tbHuHong = (clone $tbQuery)->whereIn('trang_thai', [
            TrangThaiThietBiEnum::HU_HONG, 
            TrangThaiThietBiEnum::DANG_SUA
        ])->count();
        $tbThanhLy = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::CAN_THANH_LY)->count();
        
        $dataChart2 = [$tbSanSang, $tbDangMuon, $tbHuHong, $tbThanhLy];
        
        $danhSachTo = ToBoMon::all();

        return view('admin.report.index', compact(
            'tuNgayStr', 'denNgayStr', 'thongKe',
            'labelsChart1', 'dataChart1', 'dataChart2', 'danhSachTo', 'toBoMonId'
        ));
    }

    public function show(Request $request)
    {
        $user = Auth::user();
        if ($user->vai_tro->value !== 'admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $tuNgayStr  = $request->input('tu_ngay', now()->startOfMonth()->format('Y-m-d'));
        $denNgayStr = $request->input('den_ngay', now()->endOfMonth()->format('Y-m-d'));
        $toBoMonId  = $request->input('to_bo_mon_id'); 

        $tuNgay  = Carbon::parse($tuNgayStr)->startOfDay();
        $denNgay = Carbon::parse($denNgayStr)->endOfDay();

        $tbQuery = ThietBi::query();
        $pmQuery = PhieuMuon::with('nguoiMuon');
        $pnQuery = PhieuNhap::with('thietBis'); // Lấy kèm các thiết bị nằm trong phiếu nhập

        // Lọc dữ liệu cho bản in
        if ($toBoMonId) {
            $toBoMon = ToBoMon::find($toBoMonId);
            $tbQuery->where('to_bo_mon_id', $toBoMonId);
            $pmQuery->where('to_bo_mon_id', $toBoMonId);
            $pnQuery->where('to_bo_mon_id', $toBoMonId);
        } else {
            $toBoMon = (object)['ten_to' => 'Toàn Trường (Tất cả Tổ chuyên môn)'];
        }

        // 1. Lấy danh sách thiết bị có vấn đề
        $thietBis = $tbQuery->whereIn('trang_thai', [
                TrangThaiThietBiEnum::HU_HONG,
                TrangThaiThietBiEnum::DANG_SUA,
                TrangThaiThietBiEnum::CAN_THANH_LY
            ])->get();

        // 2. Lấy danh sách phiếu nhập kho trong kỳ
        $phieuNhaps = $pnQuery->whereBetween('created_at', [$tuNgay, $denNgay])->get();

        // 3. Lấy danh sách phiếu mượn trả trong kỳ
        $phieuMuons = $pmQuery->whereBetween('ngay_muon', [$tuNgay, $denNgay])->get();

        return view('admin.report.show', compact('toBoMon', 'tuNgayStr', 'denNgayStr', 'thietBis', 'phieuNhaps', 'phieuMuons'));
    }
}