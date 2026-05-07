<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PhieuMuon;
use App\Enums\TrangThaiPhieuMuonEnum;
use App\Enums\TrangThaiThietBiEnum; // BỔ SUNG IMPORT NÀY
use App\Models\ThietBi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class PortalController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Đếm số phiếu đang chờ duyệt của user hiện tại
        $phieuCho = PhieuMuon::where('nguoi_muon_id', $user->id)
            ->where('trang_thai', TrangThaiPhieuMuonEnum::CHO_DUYET->value)
            ->count();

        // Lọc thiết bị: Thuộc Tổ/Dùng chung VÀ phải đang ở trạng thái "Sẵn sàng"
        $thietBiQuery = ThietBi::whereIn('to_bo_mon_id', [$user->to_bo_mon_id, 1])
            ->where('trang_thai', TrangThaiThietBiEnum::SAN_SANG->value);

        $tongThietBi = $thietBiQuery->count();

        $thietBis = (clone $thietBiQuery)
            ->with('toBoMon')
            ->orderByDesc('id')
            ->take(10) 
            ->get();

        return view('portal.dashboard', compact('thietBis', 'phieuCho', 'tongThietBi'));
    }
}