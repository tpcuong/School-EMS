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
                $query->where('ten_to', 'like', "%{$search}%")
                      ->orWhere('mo_ta', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(10);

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
        ], [
            'ten_to.required' => 'Vui lòng nhập tên tổ bộ môn.',
            'ten_to.unique' => 'Tên tổ bộ môn này đã tồn tại.',
        ]);

        ToBoMon::create($validated);

        // Chuyển hướng về trang danh sách thay vì back()
        return redirect()->route('admin.to-bo-mon.index')
                         ->with('success', 'Thêm tổ bộ môn thành công!');
    }

    // Bổ sung hàm edit trả về view chỉnh sửa
    public function edit(ToBoMon $toBoMon)
    {
        return view('admin.to_bo_mon.edit', compact('toBoMon'));
    }

    public function update(Request $request, ToBoMon $toBoMon)
    {
        $validated = $request->validate([
            'ten_to' => 'required|string|max:255|unique:to_bo_mon,ten_to,' . $toBoMon->id,
            'mo_ta' => 'nullable|string',
        ], [
            'ten_to.required' => 'Vui lòng nhập tên tổ bộ môn.',
            'ten_to.unique' => 'Tên tổ bộ môn này đã tồn tại.',
        ]);

        $toBoMon->update($validated);

        // Chuyển hướng về trang danh sách thay vì back()
        return redirect()->route('admin.to-bo-mon.index')
                         ->with('success', 'Cập nhật tổ bộ môn thành công!');
    }

    public function destroy(ToBoMon $toBoMon)
    {
        // Kiểm tra logic trước khi xóa
        if ($toBoMon->nguoiDungs()->count() > 0 || $toBoMon->thietBis()->count() > 0) {
            return back()->with('error', 'Không thể xóa vì tổ này đang có giáo viên hoặc thiết bị!');
        }

        $toBoMon->delete();

        return back()->with('success', 'Đã xóa tổ bộ môn!');
    }
}