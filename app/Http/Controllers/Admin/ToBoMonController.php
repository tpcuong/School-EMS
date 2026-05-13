<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ToBoMon;
use Illuminate\Http\Request;

class ToBoMonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $toBoMons = ToBoMon::query()
            ->when($search, function ($query, $search) {
                // Nhóm search theo tên tổ hoặc mô tả trên cùng một query
                $query->where('ten_to', 'like', "%{$search}%")
                    ->orWhere('mo_ta', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.to_bo_mon.index', compact('toBoMons', 'search'));
    }

    public function create()
    {
        return view('admin.to_bo_mon.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_to' => 'required|string|max:255|unique:to_bo_mon,ten_to',
            'mo_ta' => 'nullable|string',
        ]);

        ToBoMon::create($validated);

        return redirect()->route('admin.to_bo_mon.index')->with('success', 'Thêm tổ bộ môn thành công!');
    }

    public function edit(string $id)
    {
        $toBoMon = ToBoMon::findOrFail($id);

        return view('admin.to_bo_mon.edit', compact('toBoMon'));
    }

    public function update(Request $request, string $id)
    {
        $toBoMon = ToBoMon::findOrFail($id);

        $validated = $request->validate([
            // Bỏ qua unique của chính bản ghi đang sửa
            'ten_to' => 'required|string|max:255|unique:to_bo_mon,ten_to,' . $toBoMon->id,
            'mo_ta' => 'nullable|string',
        ]);

        $toBoMon->update($validated);

        return redirect()->route('admin.to_bo_mon.index')->with('success', 'Cập nhật tổ bộ môn thành công!');
    }

    public function destroy(string $id)
    {
        $toBoMon = ToBoMon::findOrFail($id);

        // Chặn xóa nếu tổ vẫn còn dữ liệu liên kết ở các bảng khác
        if ($toBoMon->nguoiDungs()->count() > 0 ||
            $toBoMon->thietBis()->count() > 0 ||
            $toBoMon->phieuNhaps()->count() > 0 ||
            $toBoMon->phieuMuons()->count() > 0) {
            return back()->with('error', 'Không thể xóa vì tổ này đang chứa dữ liệu liên quan (Giáo viên/Thiết bị/Phiếu)!');
        }

        $toBoMon->delete();

        return back()->with('success', 'Đã xóa tổ bộ môn!');
    }
}