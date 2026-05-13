<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use App\Models\NguoiDung;
use App\Models\PhieuMuon;
use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\VaiTroEnum;
use App\Enums\TrangThaiPhieuMuonEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->vai_tro === VaiTroEnum::ADMIN;
        $tbmId = $user->to_bo_mon_id;

        $tbQuery = ThietBi::query();

        if (!$isAdmin) {
            $tbQuery->where('to_bo_mon_id', $tbmId);
        }

        
        $tongThietBi = (clone $tbQuery)->count();
        $thietBiMoi = (clone $tbQuery)->whereMonth('created_at', now()->month)->count();
        $thietBiDangMuon = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::DANG_MUON)->count();
        $thietBiHuHong = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::HU_HONG)->count();
        $thietBiDangSua = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::DANG_SUA)->count();
        $thietBiCanThanhLy = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::CAN_THANH_LY)->count();

        $tongCanBaoTri = $thietBiHuHong + $thietBiDangSua + $thietBiCanThanhLy;

        $tongToBoMon = $isAdmin ? ToBoMon::count() : 1;

        $gvQuery = NguoiDung::where('vai_tro', VaiTroEnum::GIAO_VIEN);
        $cbQuery = NguoiDung::where('vai_tro', VaiTroEnum::CAN_BO_THIET_BI);
        
        if (!$isAdmin) {
            $gvQuery->where('to_bo_mon_id', $tbmId);
            $cbQuery->where('to_bo_mon_id', $tbmId);
        }

        $tongGiaoVien = $gvQuery->count();
        $tongCanBo = $cbQuery->count();

        $pmQuery = PhieuMuon::query();

        if (!$isAdmin) {
            $pmQuery->where('to_bo_mon_id', $tbmId);
        }

        $tongPhieuMuon = (clone $pmQuery)->count();
        $phieuChoDuyet = (clone $pmQuery)->where('trang_thai', TrangThaiPhieuMuonEnum::CHO_DUYET)->count();
        $phieuMuonGanDay = PhieuMuon::with(['nguoiMuon', 'toBoMon'])
            ->when(!$isAdmin, function($q) use ($tbmId) {
                return $q->where('to_bo_mon_id', $tbmId);
            })
            ->latest()
            ->take(5)
            ->get();

        if ($isAdmin) {
            $bieuDoTieuDe = "Phân bổ Thiết bị theo Tổ";
            $bieuDoPhu = "Số lượng thiết bị đã cấp phát cho 5 tổ lớn nhất";

            // withCount tạo sẵn cột thiet_bis_count để không phải tự đếm bằng vòng lặp
            $bieuDoData = ToBoMon::withCount('thietBis')
                ->orderByDesc('thiet_bis_count')
                ->take(5)
                ->get()
                ->map(function($item) use ($tongThietBi) {
                    return (object)[
                        'label' => $item->ten_to,
                        'count' => $item->thiet_bis_count,
                        'percent' => $tongThietBi > 0 ? ($item->thiet_bis_count / $tongThietBi) * 100 : 0,
                    ];
                });
        } else {
            $bieuDoTieuDe = "Cơ cấu Thiết bị của Tổ";
            $bieuDoPhu = "Thống kê theo từng loại thiết bị đang quản lý";

            // Map từ Enum -> object chart, rồi filter/sort lại collection trước khi trả ra view
            $bieuDoData = collect(PhanLoaiThietBiEnum::cases())
                ->map(function($enum) use ($tbmId, $tongThietBi) {
                    $count = ThietBi::where('to_bo_mon_id', $tbmId)->where('phan_loai', $enum)->count();

                    return (object)[
                        'label' => $enum->label(),
                        'count' => $count,
                        'percent' => $tongThietBi > 0 ? ($count / $tongThietBi) * 100 : 0,
                    ];
                })
                ->filter(fn($item) => $item->count > 0)
                ->sortByDesc('count')
                ->values();
        }

        $colors = ['bg-blue-500', 'bg-emerald-500', 'bg-amber-500', 'bg-purple-500', 'bg-red-500'];

        return view('admin.dashboard', compact(
            'isAdmin', 'tongThietBi', 'thietBiMoi', 'thietBiDangMuon',
            'thietBiHuHong', 'thietBiDangSua', 'thietBiCanThanhLy', 'tongCanBaoTri',
            'tongToBoMon', 'tongGiaoVien', 'tongCanBo',
            'tongPhieuMuon', 'phieuChoDuyet', 'phieuMuonGanDay',
            'bieuDoTieuDe', 'bieuDoPhu', 'bieuDoData', 'colors'
        ));
    }
}
