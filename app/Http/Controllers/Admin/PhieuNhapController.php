<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuNhap;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\TrangThaiThietBiEnum;
use App\Enums\DonViTinhEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Enum;

class PhieuNhapController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $locToBoMon = $request->input('to_bo_mon_id');
        $tuNgay = $request->input('tu_ngay');
        $denNgay = $request->input('den_ngay');

        $phieuNhaps = PhieuNhap::with(['nguoiDung', 'toBoMon', 'thietBis'])
            ->when($search, function ($query, $search) {
                $idSearch = preg_replace('/[^0-9]/', '', $search);

                $query->where(function($q) use ($search, $idSearch) {
                    if (!empty($idSearch)) {
                        $q->where('id', $idSearch);
                    }

                    $q->orWhereHas('nguoiDung', function($qNd) use ($search) {
                        $qNd->where('ten', 'like', "%{$search}%");
                    })
                    ->orWhere('ghi_chu', 'like', "%{$search}%");
                });
            })
            ->when($locToBoMon, function ($query, $locToBoMon) {
                $query->where('to_bo_mon_id', $locToBoMon);
            })
            ->when($tuNgay, function ($query, $tuNgay) {
                $query->whereDate('ngay_nhap', '>=', $tuNgay);
            })
            ->when($denNgay, function ($query, $denNgay) {
                $query->whereDate('ngay_nhap', '<=', $denNgay);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $toBoMons = ToBoMon::orderBy('ten_to')->get();

        return view('admin.phieu_nhap.index', compact('phieuNhaps', 'toBoMons', 'search'));
    }

    public function create()
    {
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        $phanLoais = PhanLoaiThietBiEnum::cases();
        $donViTinhs = DonViTinhEnum::cases();

        return view('admin.phieu_nhap.create', compact('toBoMons', 'phanLoais', 'donViTinhs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'ngay_nhap' => 'required|date',
            'ghi_chu' => 'nullable|string',
            'devices' => 'required|array|min:1',
            'devices.*.ma_thiet_bi' => 'required|string|distinct|unique:thiet_bi,ma_thiet_bi',
            'devices.*.ten_thiet_bi' => 'required|string|max:255',
            'devices.*.phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'devices.*.don_vi_tinh' => ['required', new Enum(DonViTinhEnum::class)],
            'devices.*.nuoc_san_xuat' => 'nullable|string|max:100',
            'devices.*.don_gia' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $phieuNhap = PhieuNhap::create([
                'nguoi_dung_id' => Auth::id(),
                'to_bo_mon_id' => $validated['to_bo_mon_id'],
                'ngay_nhap' => $validated['ngay_nhap'],
                'ghi_chu' => $validated['ghi_chu'],
            ]);

            $pivotData = [];

            foreach ($validated['devices'] as $device) {
                $newDevice = ThietBi::create([
                    'ma_thiet_bi' => strtoupper($device['ma_thiet_bi']),
                    'ten_thiet_bi' => $device['ten_thiet_bi'],
                    'phan_loai' => $device['phan_loai'],
                    'to_bo_mon_id' => $validated['to_bo_mon_id'],
                    'trang_thai' => TrangThaiThietBiEnum::SAN_SANG,
                    'don_vi_tinh' => $device['don_vi_tinh'],
                    'nuoc_san_xuat' => $device['nuoc_san_xuat'] ?? null,
                    'don_gia' => $device['don_gia'] ?? 0,
                ]);

                // Key là id thiết bị, value là snapshot dữ liệu lưu ở bảng pivot chi_tiet_nhap
                $pivotData[$newDevice->id] = [
                    'don_vi_tinh' => $device['don_vi_tinh'],
                    'nuoc_san_xuat' => $device['nuoc_san_xuat'] ?? null,
                    'don_gia' => $device['don_gia'] ?? 0,
                ];
            }

            $phieuNhap->thietBis()->attach($pivotData);
        });

        return redirect()->route('admin.phieu_nhap.index')->with('success', 'Đã lưu Phiếu Nhập và thêm các thiết bị vào kho thành công!');
    }

    public function show(string $id)
    {
        $phieuNhap = PhieuNhap::with(['nguoiDung', 'toBoMon', 'thietBis'])->findOrFail($id);

        return view('admin.phieu_nhap.show', compact('phieuNhap'));
    }

    public function edit(string $id)
    {
        $phieuNhap = PhieuNhap::with('thietBis')->findOrFail($id);
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        $phanLoais = PhanLoaiThietBiEnum::cases();
        $donViTinhs = DonViTinhEnum::cases();

        return view('admin.phieu_nhap.edit', compact('phieuNhap', 'toBoMons', 'phanLoais', 'donViTinhs'));
    }

    public function update(Request $request, string $id)
    {
        $phieuNhap = PhieuNhap::with('thietBis')->findOrFail($id);

        $validated = $request->validate([
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'ngay_nhap' => 'required|date',
            'ghi_chu' => 'nullable|string',
            'devices' => 'required|array|min:1',
            'devices.*.db_id' => 'nullable|exists:thiet_bi,id',
            'devices.*.ma_thiet_bi' => 'required|string|distinct',
            'devices.*.ten_thiet_bi' => 'required|string|max:255',
            'devices.*.phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'devices.*.don_vi_tinh' => ['required', new Enum(DonViTinhEnum::class)],
            'devices.*.nuoc_san_xuat' => 'nullable|string|max:100',
            'devices.*.don_gia' => 'nullable|numeric|min:0',
        ]);

        foreach ($validated['devices'] as $item) {
            $existsQuery = ThietBi::where('ma_thiet_bi', $item['ma_thiet_bi']);

            if (!empty($item['db_id'])) {
                // Loại trừ chính bản ghi đang sửa khỏi check unique theo mã
                $existsQuery->where('id', '!=', $item['db_id']);
            }

            if ($existsQuery->exists()) {
                return back()->withErrors(['devices' => 'Mã thiết bị ' . $item['ma_thiet_bi'] . ' đã tồn tại ở một thiết bị khác trong kho!'])->withInput();
            }
        }

        DB::transaction(function () use ($validated, $phieuNhap) {
            $phieuNhap->update([
                'to_bo_mon_id' => $validated['to_bo_mon_id'],
                'ngay_nhap' => $validated['ngay_nhap'],
                'ghi_chu' => $validated['ghi_chu'],
            ]);

            $syncData = [];

            foreach ($validated['devices'] as $item) {
                if (!empty($item['db_id'])) {
                    $thietBi = ThietBi::find($item['db_id']);

                    $thietBi->update([
                        'ma_thiet_bi' => strtoupper($item['ma_thiet_bi']),
                        'ten_thiet_bi' => $item['ten_thiet_bi'],
                        'phan_loai' => $item['phan_loai'],
                        'to_bo_mon_id' => $validated['to_bo_mon_id'],
                        'don_vi_tinh' => $item['don_vi_tinh'],
                        'nuoc_san_xuat' => $item['nuoc_san_xuat'] ?? null,
                        'don_gia' => $item['don_gia'] ?? 0,
                    ]);

                    $syncData[$thietBi->id] = [
                        'don_vi_tinh' => $item['don_vi_tinh'],
                        'nuoc_san_xuat' => $item['nuoc_san_xuat'] ?? null,
                        'don_gia' => $item['don_gia'] ?? 0,
                    ];
                } else {
                    $newThietBi = ThietBi::create([
                        'ma_thiet_bi' => strtoupper($item['ma_thiet_bi']),
                        'ten_thiet_bi' => $item['ten_thiet_bi'],
                        'phan_loai' => $item['phan_loai'],
                        'to_bo_mon_id' => $validated['to_bo_mon_id'],
                        'trang_thai' => TrangThaiThietBiEnum::SAN_SANG,
                        'don_vi_tinh' => $item['don_vi_tinh'],
                        'nuoc_san_xuat' => $item['nuoc_san_xuat'] ?? null,
                        'don_gia' => $item['don_gia'] ?? 0,
                    ]);

                    $syncData[$newThietBi->id] = [
                        'don_vi_tinh' => $item['don_vi_tinh'],
                        'nuoc_san_xuat' => $item['nuoc_san_xuat'] ?? null,
                        'don_gia' => $item['don_gia'] ?? 0,
                    ];
                }
            }

            $submittedDeviceIds = array_keys($syncData);
            $existingIds = $phieuNhap->thietBis->pluck('id')->toArray();
            $toDeleteIds = array_diff($existingIds, $submittedDeviceIds);

            if (!empty($toDeleteIds)) {
                foreach ($toDeleteIds as $delId) {
                    $tb = ThietBi::find($delId);

                    // Chỉ xóa vật lý thiết bị nếu chưa từng phát sinh ở phiếu mượn nào
                    if ($tb && $tb->phieuMuons()->count() == 0) {
                        $phieuNhap->thietBis()->detach($delId);
                        $tb->delete();
                    }
                }
            }

            $phieuNhap->thietBis()->sync($syncData);
        });

        return redirect()->route('admin.phieu_nhap.index')->with('success', 'Đã cập nhật Phiếu Nhập và danh sách thiết bị thành công!');
    }

    public function destroy(string $id)
    {
        $phieuNhap = PhieuNhap::findOrFail($id);
        $phieuNhap->delete();

        return back()->with('success', 'Đã xóa phiếu nhập kho!');
    }
}
