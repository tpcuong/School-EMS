<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuMuon;
use App\Models\ThietBi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Enums\TrangThaiPhieuMuonEnum;
use Carbon\Carbon;

class PhieuMuonController extends Controller
{
    
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search'); // Từ khóa tìm kiếm
        $locTrangThai = $request->input('trang_thai'); // Trạng thái cần lọc

        // Khởi tạo query lấy Phiếu mượn kèm theo thông tin Người mượn và Tổ bộ môn
        $phieuMuons = PhieuMuon::with(['nguoiMuon', 'toBoMon'])
            
            // 1. LỌC THEO PHÂN QUYỀN (Nếu không phải Admin thì bị giới hạn)
            ->when($user->vai_tro->value !== 'admin', function ($query) use ($user) {
                if ($user->vai_tro->value === 'can_bo_thiet_bi') {
                    // Cán bộ: Chỉ thấy phiếu của tổ bộ môn mình quản lý
                    $query->where('to_bo_mon_id', $user->to_bo_mon_id);
                } else {
                    // Giáo viên: Chỉ thấy các phiếu do chính mình mượn
                    $query->where('nguoi_muon_id', $user->id);
                }
            })
            
            // 2. TÌM KIẾM TỪ KHÓA
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    // Tìm theo mã phiếu HOẶC tìm theo tên người mượn (truy vấn xuyên bảng qua relation 'nguoiMuon')
                    $q->where('ma_phieu', 'like', "%{$search}%")
                      ->orWhereHas('nguoiMuon', function ($qNd) use ($search) {
                          $qNd->where('ten', 'like', "%{$search}%");
                      });
                });
            })
            
            // 3. LỌC THEO TRẠNG THÁI (Chờ duyệt, Đang mượn, Đã trả...)
            ->when($locTrangThai, function ($query, $locTrangThai) {
                $query->where('trang_thai', $locTrangThai);
            })
            
            // 4. SẮP XẾP VÀ PHÂN TRANG (Mới nhất xếp lên đầu, 15 dòng 1 trang)
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString(); // Giữ lại tham số url khi chuyển trang (VD: ?page=2&search=abc)

        return view('admin.phieu_muon.index', compact('phieuMuons', 'search', 'locTrangThai'));
    }

    public function show(string $id) 
    {
        $phieuMuon = PhieuMuon::with(['nguoiMuon', 'toBoMon', 'thietBis', 'nguoiDuyet'])->findOrFail($id);
        
        // KIỂM TRA BẢO MẬT: Gọi Policy xem user này có quyền xem phiếu này không?
        Gate::authorize('view', $phieuMuon);

        return view('admin.phieu_muon.show', compact('phieuMuon'));
    }

    public function edit(string $id) 
    {
        $phieuMuon = PhieuMuon::with(['nguoiMuon', 'toBoMon', 'thietBis'])->findOrFail($id);
        
        // KIỂM TRA BẢO MẬT: Có quyền sửa không?
        Gate::authorize('update', $phieuMuon);

        return view('admin.phieu_muon.edit', compact('phieuMuon'));
    }

    public function update(Request $request, string $id) 
    {
        $phieuMuon = PhieuMuon::findOrFail($id);

        // 1. KIỂM TRA BẢO MẬT TRƯỚC KHI LÀM BẤT CỨ ĐIỀU GÌ
        Gate::authorize('update', $phieuMuon);

        // 2. KIỂM TRA DỮ LIỆU ĐẦU VÀO (Validate)
        $request->validate([
            'trang_thai' => 'required|string',
            'ngay_muon'  => 'required|date',
            'ngay_tra'   => 'nullable|date',
            'thiet_bi_ids' => 'nullable|array',
            'tinh_trang_tb' => 'nullable|array'
        ]);

        // Lấy danh sách ID thiết bị CŨ (trước khi sửa) và MỚI (gửi từ form lên)
        $oldDeviceIds = $phieuMuon->thietBis->pluck('id')->toArray();
        $newDeviceIds = $request->thiet_bi_ids ?? [];

        // 3. NGHIỆP VỤ NGÀY TRẢ: Nếu chọn trạng thái "Đã trả" nhưng quên nhập ngày trả -> Lấy luôn ngày hôm nay
        $ngayTra = $request->ngay_tra;
        if ($request->trang_thai === 'da_tra' && empty($ngayTra)) {
            $ngayTra = Carbon::now()->format('Y-m-d');
        }

        $updateData = [
            'trang_thai' => $request->trang_thai,
            'ngay_muon'  => $request->ngay_muon,
            'ngay_tra'   => $ngayTra,
        ];

        // 4. NGHIỆP VỤ NGƯỜI DUYỆT: Nếu phiếu chuyển sang trạng thái đã xử lý mà chưa có người duyệt, 
        // thì tự động ghi nhận người đang thao tác chính là người duyệt.
        if (in_array($request->trang_thai, ['da_duyet', 'tu_choi', 'da_tra']) && empty($phieuMuon->nguoi_duyet_id)) {
            $updateData['nguoi_duyet_id'] = Auth::id();
        }

        // Cập nhật thông tin phiếu mượn vào DB
        $phieuMuon->update($updateData);

        // 5. ĐỒNG BỘ BẢNG TRUNG GIAN (chi_tiet_muon)
        // Cập nhật lại danh sách các thiết bị được mượn cùng với lý do mượn
        $lyDo = $request->ly_do ?? ($phieuMuon->thietBis->first()->pivot->ly_do ?? '');
        if (!empty($newDeviceIds)) {
            $syncData = [];
            foreach ($newDeviceIds as $tbId) {
                $syncData[$tbId] = ['ly_do' => $lyDo];
            }
            // Hàm sync() tự động thêm ID mới và xóa đi những ID cũ không có trong mảng
            $phieuMuon->thietBis()->sync($syncData);
        } else {
            // Nếu gửi lên mảng rỗng -> tháo toàn bộ thiết bị khỏi phiếu này
            $phieuMuon->thietBis()->detach();
        }

        // 6. NGHIỆP VỤ GIẢI PHÓNG THIẾT BỊ BỊ GỠ BỎ
        // Nếu lúc sửa phiếu, cán bộ xóa bớt 1 thiết bị ra khỏi danh sách -> Thiết bị đó phải được trả về kho (Sẵn sàng)
        $removedIds = array_diff($oldDeviceIds, $newDeviceIds); // Phép toán tập hợp: Lấy mảng Cũ trừ mảng Mới
        if (!empty($removedIds)) {
            foreach ($removedIds as $rId) {
                ThietBi::where('id', $rId)->update(['trang_thai' => 'san_sang']);
            }
        }

        // 7. NGHIỆP VỤ CẬP NHẬT TRẠNG THÁI THIẾT BỊ ĐANG MƯỢN
        // Dựa vào trạng thái của Phiếu để quyết định trạng thái của từng món đồ
        if ($request->has('tinh_trang_tb')) {
            foreach ($request->tinh_trang_tb as $tbId => $tinhTrangForm) {
                $tb = ThietBi::find($tbId);
                if ($tb) {
                    if ($request->trang_thai === 'da_tra' || $tinhTrangForm === 'da_tra') {
                        $tb->trang_thai = 'san_sang'; // Trả phiếu xong thì đồ về kho
                    } else if ($request->trang_thai === 'da_duyet' || $tinhTrangForm === 'dang_muon') {
                        $tb->trang_thai = 'dang_muon'; // Phiếu được duyệt thì đồ mang đi dạy
                    }
                    $tb->save();
                }
            }
        } else if ($request->trang_thai === 'da_tra') {
            // Trường hợp tắt: Nếu Phiếu đánh dấu Đã trả, toàn bộ thiết bị bên trong động loạt về Sẵn Sàng
            ThietBi::whereIn('id', $newDeviceIds)->update(['trang_thai' => 'san_sang']);
        }

        return redirect()->route('admin.phieu_muon.index')->with('success', 'Đã cập nhật phiếu và giải phóng thiết bị thành công!');
    }

    public function destroy(string $id) 
    {
        $phieuMuon = PhieuMuon::findOrFail($id);
        
        // KIỂM TRA BẢO MẬT: Có quyền xóa phiếu này không?
        Gate::authorize('delete', $phieuMuon);
        
        // RÀNG BUỘC TOÀN VẸN DỮ LIỆU: 
        // Chỉ cho phép xóa nếu phiếu mượn này đã được tháo hết thiết bị (phòng trường hợp xóa nhầm gây mất liên kết thiết bị)
        if ($phieuMuon->thietBis()->count() > 0) {
            return back()->with('error', 'Không thể xóa! Phiếu mượn này đang chứa thiết bị. Hãy gỡ thiết bị ra trước.');
        }

        $phieuMuon->delete();
        return back()->with('success', 'Đã xóa phiếu mượn thành công.');
    }

    // HÀM DUYET: Xử lý Nút "Phê duyệt" hoặc "Từ chối" phiếu mượn    
    public function duyet(Request $request, string $id)
    {
        $phieuMuon = PhieuMuon::findOrFail($id);
        
        // KIỂM TRA BẢO MẬT: Phải là Cán bộ của tổ đó hoặc Admin mới được duyệt
        Gate::authorize('duyetPhieu', $phieuMuon);

        $action = $request->input('action'); // Nhận biết người dùng bấm nút nào trên giao diện

        if ($action === 'approve') {
            // Nếu bấm Duyệt: Đổi trạng thái, ghi nhận ID người duyệt
            $phieuMuon->update([
                'trang_thai' => TrangThaiPhieuMuonEnum::DA_DUYET,
                'nguoi_duyet_id' => Auth::id()
            ]); 
            return back()->with('success', 'Đã DUYỆT phiếu, thiết bị đang được mượn!');
        } 
        
        if ($action === 'reject') {
            // Nếu bấm Từ chối: Đổi trạng thái, ghi nhận ID người từ chối
            $phieuMuon->update([
                'trang_thai' => TrangThaiPhieuMuonEnum::TU_CHOI,
                'nguoi_duyet_id' => Auth::id()
            ]);
            return back()->with('success', 'Đã TỪ CHỐI phiếu mượn.');
        }

        return back();
    }
}