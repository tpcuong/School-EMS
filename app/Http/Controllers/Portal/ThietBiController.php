<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ThietBi;
use App\Enums\PhanLoaiThietBiEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThietBiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $toBoMonId = $user->to_bo_mon_id;

        // Lấy thiết bị của Tổ bộ môn HOẶC thiết bị chung (to_bo_mon_id = 1)
        $query = ThietBi::with('toBoMon')->where(function ($q) use ($toBoMonId) {
            if ($toBoMonId) {
                $q->where('to_bo_mon_id', $toBoMonId);
            }
            // Sửa thành id = 1 thay vì orWhereNull
            $q->orWhere('to_bo_mon_id', 1);
        });

        // Tìm kiếm theo tên hoặc mã
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ten_thiet_bi', 'like', "%{$search}%")
                  ->orWhere('ma_thiet_bi', 'like', "%{$search}%");
            });
        }

        // Lọc theo phân loại
        if ($phanLoai = $request->input('phan_loai')) {
            $query->where('phan_loai', $phanLoai);
        }

        // Tự động phân trang và giữ lại tham số URL khi chuyển trang
        $thietBis = $query->latest()->paginate(12)->withQueryString();

        return view('portal.thiet_bi.index', compact('thietBis'));
    }
}