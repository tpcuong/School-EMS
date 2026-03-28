<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuNhap;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\TrangThaiThietBiEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PhieuNhapController extends Controller
{
public function index(Request $request)
    {
        // 1. Nhận các tham số từ form bộ lọc trên giao diện
        $locToBoMon = $request->input('to_bo_mon_id');
        $tuNgay = $request->input('tu_ngay');
        $denNgay = $request->input('den_ngay');

        // 2. Truy vấn dữ liệu kèm điều kiện lọc
        $phieuNhaps = PhieuNhap::with(['nguoiDung', 'toBoMon', 'thietBis'])
            // Nếu có chọn Tổ bộ môn thì thêm Where
            ->when($locToBoMon, function ($query, $locToBoMon) {
                $query->where('to_bo_mon_id', $locToBoMon);
            })
            // Nếu có chọn Từ ngày thì thêm WhereDate >=
            ->when($tuNgay, function ($query, $tuNgay) {
                $query->whereDate('ngay_nhap', '>=', $tuNgay);
            })
            // Nếu có chọn Đến ngày thì thêm WhereDate <=
            ->when($denNgay, function ($query, $denNgay) {
                $query->whereDate('ngay_nhap', '<=', $denNgay);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString(); // Giữ lại tham số lọc trên URL khi bấm sang trang 2, 3...

        // Lấy danh sách Tổ bộ môn để hiển thị ở thẻ select
        $toBoMons = ToBoMon::orderBy('ten_to')->get();

        return view('admin.phieu_nhap.index', compact('phieuNhaps', 'toBoMons'));
    }

    public function create()
    {
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        // Lấy danh sách Enum để truyền sang view tạo thẻ Select
        $phanLoais = PhanLoaiThietBiEnum::cases(); 

        return view('admin.phieu_nhap.create', compact('toBoMons', 'phanLoais'));
    }

    public function store(Request $request)
    {
        // 1. Validate dữ liệu của phiếu và mảng thiết bị
        $validated = $request->validate([
            'to_bo_mon_id' => 'required|exists:to_bo_mon,id',
            'ngay_nhap' => 'required|date',
            'ghi_chu' => 'nullable|string',
            
            // Validate mảng thiết bị nhập trực tiếp
            'devices' => 'required|array|min:1',
            'devices.*.ma_thiet_bi' => 'required|string|distinct|unique:thiet_bi,ma_thiet_bi',
            'devices.*.ten_thiet_bi' => 'required|string|max:255',
            'devices.*.phan_loai' => 'required|string',
        ], [
            'devices.required' => 'Vui lòng thêm ít nhất 1 thiết bị vào phiếu nhập.',
            'devices.*.ma_thiet_bi.unique' => 'Mã thiết bị bị trùng lặp với thiết bị đã có trong kho.',
            'devices.*.ma_thiet_bi.distinct' => 'Có mã thiết bị bị nhập trùng nhau ngay trong phiếu này.',
        ]);

        // 2. Dùng Transaction để lưu đồng thời Phiếu và Thiết bị
        DB::transaction(function () use ($validated) {
            // Tạo Phiếu nhập
            $phieuNhap = PhieuNhap::create([
                'nguoi_dung_id' => Auth::id(),
                'to_bo_mon_id' => $validated['to_bo_mon_id'],
                'ngay_nhap' => $validated['ngay_nhap'],
                'ghi_chu' => $validated['ghi_chu'],
            ]);

            $thietBiIds = [];

            // Lặp qua mảng devices để tạo mới từng thiết bị vào Database
            foreach ($validated['devices'] as $device) {
                $newDevice = ThietBi::create([
                    'ma_thiet_bi' => $device['ma_thiet_bi'],
                    'ten_thiet_bi' => $device['ten_thiet_bi'],
                    'phan_loai' => $device['phan_loai'],
                    'to_bo_mon_id' => $validated['to_bo_mon_id'], // Gắn chung Tổ với phiếu nhập
                    'trang_thai' => 'san_sang', // Thiết bị mới luôn sẵn sàng
                ]);
                $thietBiIds[] = $newDevice->id;
            }

            // Gắn các thiết bị vừa tạo vào Phiếu Nhập qua bảng trung gian
            $phieuNhap->thietBis()->attach($thietBiIds);
        });

        return redirect()->route('admin.phieu-nhap.index')->with('success', 'Đã nhập thiết bị mới vào kho và lập phiếu thành công!');
    }

    public function show(string $id)
    {
        // Lấy phiếu nhập kèm theo các quan hệ đã định nghĩa
        $phieuNhap = PhieuNhap::with(['nguoiDung', 'toBoMon', 'thietBis'])->findOrFail($id);
        
        return view('admin.phieu_nhap.show', compact('phieuNhap'));
    }

    // BỔ SUNG: Hàm hiển thị form Edit
    public function edit(string $id)
    {
        $phieuNhap = PhieuNhap::with('thietBis')->findOrFail($id);
        $toBoMons = ToBoMon::orderBy('ten_to')->get();
        $phanLoais = PhanLoaiThietBiEnum::cases(); 
        
        return view('admin.phieu_nhap.edit', compact('phieuNhap', 'toBoMons', 'phanLoais'));
    }

    // BỔ SUNG: Hàm xử lý dữ liệu Update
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
            'devices.*.phan_loai' => 'required|string',
        ], [
            'devices.required' => 'Phải có ít nhất 1 thiết bị trong phiếu.',
            'devices.*.ma_thiet_bi.distinct' => 'Có mã thiết bị bị trùng nhau ngay trong form nhập.',
        ]);

        // Kiểm tra thủ công: Mã thiết bị không được trùng với các thiết bị khác trong kho (ngoại trừ chính nó)
        foreach ($validated['devices'] as $item) {
            $existsQuery = ThietBi::where('ma_thiet_bi', $item['ma_thiet_bi']);
            if (!empty($item['db_id'])) {
                $existsQuery->where('id', '!=', $item['db_id']);
            }
            if ($existsQuery->exists()) {
                return back()->withErrors(['devices' => 'Mã thiết bị ' . $item['ma_thiet_bi'] . ' đã tồn tại ở một thiết bị khác trong kho!'])->withInput();
            }
        }

        DB::transaction(function () use ($validated, $phieuNhap) {
            // 1. Cập nhật thông tin phiếu
            $phieuNhap->update([
                'to_bo_mon_id' => $validated['to_bo_mon_id'],
                'ngay_nhap' => $validated['ngay_nhap'],
                'ghi_chu' => $validated['ghi_chu'],
            ]);

            $submittedDeviceIds = [];

            // 2. Cập nhật hoặc Thêm mới Thiết Bị
            foreach ($validated['devices'] as $item) {
                if (!empty($item['db_id'])) {
                    // Update thiết bị cũ
                    $thietBi = ThietBi::find($item['db_id']);
                    $thietBi->update([
                        'ma_thiet_bi' => strtoupper($item['ma_thiet_bi']),
                        'ten_thiet_bi' => $item['ten_thiet_bi'],
                        'phan_loai' => $item['phan_loai'],
                        'to_bo_mon_id' => $validated['to_bo_mon_id'], // Chuyển tổ nếu phiếu đổi tổ
                    ]);
                    $submittedDeviceIds[] = $thietBi->id;
                } else {
                    // Tạo thiết bị mới (do admin bấm Thêm dòng mới)
                    $newThietBi = ThietBi::create([
                        'ma_thiet_bi' => strtoupper($item['ma_thiet_bi']),
                        'ten_thiet_bi' => $item['ten_thiet_bi'],
                        'phan_loai' => $item['phan_loai'],
                        'to_bo_mon_id' => $validated['to_bo_mon_id'],
                        'trang_thai' => TrangThaiThietBiEnum::SAN_SANG,
                    ]);
                    $submittedDeviceIds[] = $newThietBi->id;
                }
            }

            // 3. Xử lý thiết bị bị gỡ khỏi phiếu (Xóa dòng)
            $existingIds = $phieuNhap->thietBis->pluck('id')->toArray();
            $toDeleteIds = array_diff($existingIds, $submittedDeviceIds);

            if (!empty($toDeleteIds)) {
                foreach ($toDeleteIds as $delId) {
                    $tb = ThietBi::find($delId);
                    // Chỉ cho phép xóa thiết bị nếu nó CHƯA từng được mượn
                    if ($tb && $tb->phieuMuons()->count() == 0) {
                        $phieuNhap->thietBis()->detach($delId);
                        $tb->delete();
                    }
                }
            }

            // Đồng bộ lại bảng trung gian
            $phieuNhap->thietBis()->sync($submittedDeviceIds);
        });

        return redirect()->route('admin.phieu-nhap.index')->with('success', 'Đã cập nhật Phiếu Nhập và danh sách thiết bị thành công!');
    }

    public function destroy(string $id)
    {
        $phieuNhap = PhieuNhap::findOrFail($id);
        
        // Khi xóa phiếu, chỉ xóa phiếu và chi tiết nhập. Thiết bị đã nhập vẫn ở trong kho (hoặc bạn có thể viết logic xóa thiết bị nếu muốn)
        $phieuNhap->delete(); 

        return back()->with('success', 'Đã xóa phiếu nhập kho!');
    }
}