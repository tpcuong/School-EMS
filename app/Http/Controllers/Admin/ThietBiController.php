<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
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

        if ($user->vai_tro->value !== 'admin') {
            $query->where('to_bo_mon_id', $user->to_bo_mon_id);
        }

        $thietBis = $query->when($search, function ($query, $search) {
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
            // Admin thấy tất cả
            $toBoMons = ToBoMon::orderBy('ten_to')->get();
        } else {
            // Cán bộ chỉ thấy đúng tên tổ của mình trong ô thả xuống
            $toBoMons = ToBoMon::where('id', $user->to_bo_mon_id)->get();
        }

        return view('admin.thiet_bi.index', compact('thietBis', 'toBoMons', 'search', 'locToBoMon', 'locPhanLoai'));
    }

    public function create()
    {
        // BẢO MẬT BACK-END: Chặn truy cập nếu không phải Admin
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền thêm thiết bị.');

        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        return view('admin.thiet_bi.create', compact('toBoMons'));
    }

    public function store(Request $request)
    {
        // BẢO MẬT BACK-END
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền thêm thiết bị.');

        $validated = $request->validate([
            'ma_thiet_bi' => 'required|string|max:50|unique:thiet_bi,ma_thiet_bi',
            'ten_thiet_bi' => 'required|string|max:255',
            'phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'trang_thai' => ['required', new Enum(TrangThaiThietBiEnum::class)],
        ], [
            'ma_thiet_bi.unique' => 'Mã thiết bị này đã tồn tại trong hệ thống.',
        ]);

        ThietBi::create($validated);

        return redirect()->route('admin.thiet-bi.index')->with('success', 'Thêm thiết bị thành công!');
    }

    public function show(string $id)
    {
        $thietBi = \App\Models\ThietBi::with('toBoMon')->findOrFail($id);
        
        // Bất kỳ ai (Admin, Cán bộ, Giáo viên) cũng có thể xem chi tiết nên không cần chặn
        return view('admin.thiet_bi.show', compact('thietBi'));
    }

    public function edit(string $id)
    {
        // BẢO MẬT BACK-END
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền chỉnh sửa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        return view('admin.thiet_bi.edit', compact('thietBi', 'toBoMons'));
    }

    public function update(Request $request, string $id)
    {
        // BẢO MẬT BACK-END
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền chỉnh sửa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);

        $validated = $request->validate([
            'ma_thiet_bi' => 'required|string|max:50|unique:thiet_bi,ma_thiet_bi,' . $id,
            'ten_thiet_bi' => 'required|string|max:255',
            'phan_loai' => ['required', new Enum(PhanLoaiThietBiEnum::class)],
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'trang_thai' => ['required', new Enum(TrangThaiThietBiEnum::class)],
        ], [
            'ma_thiet_bi.unique' => 'Mã thiết bị này đã bị trùng lặp.',
        ]);

        $thietBi->update($validated);

        return redirect()->route('admin.thiet-bi.index')->with('success', 'Cập nhật thiết bị thành công!');
    }

    public function destroy(string $id)
    {
        // BẢO MẬT BACK-END
        abort_if(auth()->user()->vai_tro->value !== 'admin', 403, 'Chỉ Quản trị viên mới có quyền xóa thiết bị.');

        $thietBi = ThietBi::findOrFail($id);
        
        if ($thietBi->phieuMuons()->count() > 0 || $thietBi->phieuNhaps()->count() > 0) {
            return back()->with('error', 'Không thể xóa vì thiết bị này đã có lịch sử mượn/trả hoặc nhập kho!');
        }

        $thietBi->delete();

        return back()->with('success', 'Đã xóa thiết bị khỏi hệ thống!');
    }
}