<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuDeXuat;
use App\Models\ToBoMon;
use Illuminate\Http\Request;

class PhieuDeXuatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $locToBoMon = $request->input('to_bo_mon_id');
        $locNgayLap = $request->input('ngay_lap');

        // ĐỒNG BỘ: Chuyển sang dùng when() cho gọn và dễ đọc
        $phieuDeXuats = PhieuDeXuat::with(['nguoiDung', 'toBoMon'])
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->whereHas('nguoiDung', function($sq) use ($search) {
                        $sq->where('ten', 'like', "%{$search}%");
                    })->orWhere('ghi_chu_de_xuat', 'like', "%{$search}%");
                });
            })
            ->when($locToBoMon, function($query, $locToBoMon) {
                $query->where('to_bo_mon_id', $locToBoMon);
            })
            ->when($locNgayLap, function($query, $locNgayLap) {
                $query->whereDate('ngay_lap', $locNgayLap);
            })
            ->orderByDesc('id') // Đổi latest thành orderByDesc cho đồng bộ
            ->paginate(15)
            ->withQueryString();
        
        $toBoMons = ToBoMon::orderBy('ten_to')->get();

        return view('admin.phieu_de_xuat.index', compact('phieuDeXuats', 'toBoMons', 'search', 'locToBoMon', 'locNgayLap'));
    }

    public function show(string $id) 
    {
        $phieu = PhieuDeXuat::with(['nguoiDung', 'toBoMon'])->findOrFail($id);
        return view('admin.phieu_de_xuat.show', compact('phieu'));
    }
}