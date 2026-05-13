<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\DonViTinhEnum;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rule;

class ThietBiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $locToBoMon = $request->input('to_bo_mon_id');
        $locPhanLoai = $request->input('phan_loai');
        $user = auth()->user();

        $query = ThietBi::with('toBoMon');

        // Scope dữ liệu theo tổ nếu user không phải admin
        if ($user->vai_tro->value !== 'admin') {
            $query->where('to_bo_mon_id', $user->to_bo_mon_id);
        }

        $thietBis = $query->when($search, function ($query, $search) {
            // Gom search theo tên hoặc mã thiết bị vào cùng một nhánh where
            $query->where(function($q) use ($search) {
                $q->where('ten_thiet_bi', 'like', "%{$search}%")
                    ->orWhere('ma_thiet_bi', 'like', "%{$search}%");
            });
        })
        ->when($locToBoMon, function ($query, $locToBoMon) {
            $query->where('to_bo_mon_id', $locToBoMon);
        })
        ->when($locPhanLoai, function ($query, $locPhanLoai) {
            $query->where('phan_loai', $locPhanLoai);
        })
        ->orderByDesc('id')
        ->paginate(15)
        ->withQueryString();

        if ($user->vai_tro->value === 'admin') {
            $toBoMons = ToBoMon::orderBy('ten_to')->get();
        } else {
            $toBoMons = ToBoMon::where('id', $user->to_bo_mon_id)->get();
        }

        return view('admin.thiet_bi.index', compact('thietBis', 'toBoMons', 'search', 'locToBoMon', 'locPhanLoai'));
    }

    public function create()
    {
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền thêm thiết bị.');

        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        $donViTinhs = DonViTinhEnum::cases();

        return view('admin.thiet_bi.create', compact('toBoMons', 'donViTinhs'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền thêm thiết bị.');

        $validated = $request->validate([
            'ma_thiet_bi' => 'required|string|max:50|unique:thiet_bi,ma_thiet_bi',
            'ten_thiet_bi' => 'required|string|max:255',
            // Enum validation để chỉ nhận đúng giá trị hợp lệ từ các enum đã khai báo
            'phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'trang_thai' => ['required', new Enum(TrangThaiThietBiEnum::class)],
            'nuoc_san_xuat' => 'nullable|string|max:100',
            'don_vi_tinh' => ['required', new Enum(DonViTinhEnum::class)],
        ], [
            'ma_thiet_bi.unique' => 'Mã thiết bị này đã tồn tại trong hệ thống.',
        ]);

        ThietBi::create($validated);

        return redirect()->route('admin.thiet_bi.index')->with('success', 'Thêm thiết bị thành công!');
    }

    public function show(string $id)
    {
        $thietBi = ThietBi::with('toBoMon')->findOrFail($id);

        return view('admin.thiet_bi.show', compact('thietBi'));
    }

    public function edit(string $id)
    {
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền chỉnh sửa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        $donViTinhs = DonViTinhEnum::cases();

        return view('admin.thiet_bi.edit', compact('thietBi', 'toBoMons', 'donViTinhs'));
    }

    public function update(Request $request, string $id)
    {
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền chỉnh sửa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);

        $validated = $request->validate([
            // Bỏ qua unique của chính bản ghi hiện tại khi update
            'ma_thiet_bi' => 'required|string|max:50|unique:thiet_bi,ma_thiet_bi,' . $id,
            'ten_thiet_bi' => 'required|string|max:255',
            'phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'trang_thai' => ['required', new Enum(TrangThaiThietBiEnum::class)],
            'nuoc_san_xuat' => 'nullable|string|max:100',
            'don_vi_tinh' => ['required', new Enum(DonViTinhEnum::class)],
        ]);

        $thietBi->update($validated);

        return redirect()->route('admin.thiet_bi.index')->with('success', 'Cập nhật thiết bị thành công!');
    }

    public function destroy(string $id)
    {
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền xóa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);

        // Chặn xóa nếu thiết bị đã phát sinh ở các quan hệ lịch sử
        if ($thietBi->phieuMuons()->count() > 0 ||
            $thietBi->phieuNhaps()->count() > 0) {
            return back()->with('error', 'Không thể xóa vì thiết bị này đã có lịch sử mượn/trả hoặc nhập kho!');
        }

        $thietBi->delete();

        return back()->with('success', 'Đã xóa thiết bị khỏi hệ thống!');
    }
}