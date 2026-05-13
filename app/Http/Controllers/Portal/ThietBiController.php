<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use App\Enums\PhanLoaiThietBiEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThietBiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $toBoMonId = $user->to_bo_mon_id;
        $search = $request->input('search');
        $locPhanLoai = $request->input('phan_loai');
        $locToBoMon = $request->input('to_bo_mon_id');

        // array_filter loại null/rỗng để whereIn không nhận id không hợp lệ
        $toBoMons = ToBoMon::whereIn('id', array_filter([1, $toBoMonId]))->get();

        $thietBis = ThietBi::with('toBoMon')
            ->where(function ($q) use ($toBoMonId) {
                if ($toBoMonId) {
                    $q->where('to_bo_mon_id', $toBoMonId);
                }

                // orWhere(1) để luôn mở thêm thiết bị từ kho dùng chung
                $q->orWhere('to_bo_mon_id', 1);
            })
            ->where('trang_thai', \App\Enums\TrangThaiThietBiEnum::SAN_SANG->value)
            ->when($search, function ($query, $search) {
                // Gom search theo tên hoặc mã vào cùng một nhóm where
                $query->where(function ($q) use ($search) {
                    $q->where('ten_thiet_bi', 'like', "%{$search}%")
                        ->orWhere('ma_thiet_bi', 'like', "%{$search}%");
                });
            })
            ->when($locPhanLoai, function ($query, $locPhanLoai) {
                $query->where('phan_loai', $locPhanLoai);
            })
            ->when($locToBoMon, function ($query, $locToBoMon) {
                $query->where('to_bo_mon_id', $locToBoMon);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('portal.thiet_bi.index', compact('thietBis', 'search', 'locPhanLoai', 'toBoMons', 'locToBoMon'));
    }
}
