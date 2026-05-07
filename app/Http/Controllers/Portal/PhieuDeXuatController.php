<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PhieuDeXuat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhieuDeXuatController extends Controller
{
    public function index()
    {
        $phieuDeXuats = PhieuDeXuat::where('nguoi_dung_id', Auth::id())
            ->orderByDesc('id') // Đồng bộ sang orderByDesc thay vì latest()
            ->paginate(10)
            ->withQueryString();

        return view('portal.phieu_de_xuat.history', compact('phieuDeXuats'));
    }

    public function create()
    {
        return view('portal.phieu_de_xuat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ghi_chu_de_xuat' => 'required|string|max:1000',
        ], [
            'ghi_chu_de_xuat.required' => 'Vui lòng nhập nội dung đề xuất.',
            'ghi_chu_de_xuat.max' => 'Nội dung đề xuất không được vượt quá 1000 ký tự.',
        ]);

        try {
            PhieuDeXuat::create([
                'nguoi_dung_id'   => Auth::id(),
                'to_bo_mon_id'    => Auth::user()->to_bo_mon_id,
                'ngay_lap'        => now()->toDateString(),
                'ghi_chu_de_xuat' => $request->ghi_chu_de_xuat,
            ]);

            return redirect()->route('portal.phieu_de_xuat.history')
                             ->with('success', 'Đã gửi phiếu đề xuất thành công!');
                             
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra khi lưu phiếu: ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $phieuDeXuat = PhieuDeXuat::with(['nguoiDung', 'toBoMon'])
            ->where('nguoi_dung_id', Auth::id())
            ->findOrFail($id);

        return view('portal.phieu_de_xuat.show', compact('phieuDeXuat'));
    }

    public function destroy(string $id) 
    {
        // BẢO MẬT: Chỉ lấy đúng phiếu của giáo viên đang thao tác để xóa, tránh tình trạng xóa nhầm bằng ID
        $phieu = PhieuDeXuat::where('nguoi_dung_id', Auth::id())->findOrFail($id);
        
        $phieu->delete();

        return back()->with('success', 'Đã xóa phiếu đề xuất thành công.');
    }
}