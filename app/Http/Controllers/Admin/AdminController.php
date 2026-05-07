<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use App\Models\NguoiDung;
use App\Models\PhieuMuon; 
use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\VaiTroEnum;
use App\Enums\TrangThaiPhieuMuonEnum; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        //XÁC ĐỊNH VAI TRÒ NGƯỜI DÙNG VÀ PHÂN QUYỀN TRUY CẬP DỮ LIỆU
        $user = Auth::user();
        $isAdmin = $user->vai_tro === VaiTroEnum::ADMIN;
        $tbmId = $user->to_bo_mon_id;
        
        // Khởi tạo query builder gốc. Nếu không phải Admin, sẽ gắn sẵn điều kiện lọc theo Tổ.
        $tbQuery = ThietBi::query();
        if (!$isAdmin) {
            $tbQuery->where('to_bo_mon_id', $tbmId);
        }
        
        // QUAN TRỌNG: Dùng từ khóa `clone` để tạo ra một bản sao của query gốc ($tbQuery).
        // Nếu không dùng `clone`, khi gọi hàm `count()`, query sẽ bị thực thi và kết thúc, 
        // bạn không thể dùng lại nó cho các dòng code đếm trạng thái phía dưới.
        $tongThietBi = (clone $tbQuery)->count();
        $thietBiMoi = (clone $tbQuery)->whereMonth('created_at', now()->month)->count();
        $thietBiDangMuon = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::DANG_MUON)->count();
        $thietBiHuHong = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::HU_HONG)->count();
        $thietBiDangSua = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::DANG_SUA)->count();
        $thietBiCanThanhLy = (clone $tbQuery)->where('trang_thai', TrangThaiThietBiEnum::CAN_THANH_LY)->count();
        
        $tongCanBaoTri = $thietBiHuHong + $thietBiDangSua + $thietBiCanThanhLy;

        //TỔNG HỢP DỮ LIỆU NHÂN SỰ
        $tongToBoMon = $isAdmin ? ToBoMon::count() : 1;
        
        $gvQuery = NguoiDung::where('vai_tro', VaiTroEnum::GIAO_VIEN);
        $cbQuery = NguoiDung::where('vai_tro', VaiTroEnum::CAN_BO_THIET_BI);
        
        // Nếu là Cán bộ thì chỉ đếm nhân sự trong tổ của mình
        if (!$isAdmin) {
            $gvQuery->where('to_bo_mon_id', $tbmId);
            $cbQuery->where('to_bo_mon_id', $tbmId);
        }
        $tongGiaoVien = $gvQuery->count();
        $tongCanBo = $cbQuery->count();

        //TỔNG HỢP PHIẾU MƯỢN TRẢ
        $pmQuery = PhieuMuon::query();
        if (!$isAdmin) {
            $pmQuery->where('to_bo_mon_id', $tbmId);
        }
        $tongPhieuMuon = (clone $pmQuery)->count();
        $phieuChoDuyet = (clone $pmQuery)->where('trang_thai', TrangThaiPhieuMuonEnum::CHO_DUYET)->count();

        // QUAN TRỌNG: Lấy 5 giao dịch gần nhất
        $phieuMuonGanDay = PhieuMuon::with(['nguoiMuon', 'toBoMon']) // Dùng Eager Loading (with) để tối ưu SQL, tránh lỗi N+1 Query khi in tên người mượn ra giao diện.
            ->when(!$isAdmin, function($q) use ($tbmId) {
                // Hàm when() giúp code gọn hơn, thay vì phải dùng if-else bọc bên ngoài.
                return $q->where('to_bo_mon_id', $tbmId);
            })
            ->latest() // Sắp xếp theo created_at giảm dần (mới nhất lên đầu)
            ->take(5)  // Lấy ra 5 bản ghi (tương đương LIMIT 5 trong SQL)
            ->get();

        // XỬ LÝ DỮ LIỆU ĐỔ RA BIỂU ĐỒ (DOUGHNUT CHART)
        if ($isAdmin) {
            // Biểu đồ cho Admin: Top 5 tổ có nhiều thiết bị nhất
            $bieuDoTieuDe = "Phân bổ Thiết bị theo Tổ";
            $bieuDoPhu = "Số lượng thiết bị đã cấp phát cho 5 tổ lớn nhất";
            
            $bieuDoData = ToBoMon::withCount('thietBis') // Tự động tạo cột `thiet_bis_count` đếm số thiết bị của mỗi tổ. Tối ưu hơn việc dùng vòng lặp đếm.
                ->orderByDesc('thiet_bis_count') // Sắp xếp giảm dần theo số lượng
                ->take(5)
                ->get()
                ->map(function($item) use ($tongThietBi) {
                    // map() biến đổi từng dòng dữ liệu lấy từ DB thành cấu trúc Object chuẩn để truyền cho file js vẽ biểu đồ
                    return (object)[
                        'label' => $item->ten_to,
                        'count' => $item->thiet_bis_count,
                        'percent' => $tongThietBi > 0 ? ($item->thiet_bis_count / $tongThietBi) * 100 : 0, // Tránh lỗi chia cho 0 (Division by zero)
                    ];
                });
        } else {
            // Biểu đồ cho Cán bộ: Cơ cấu loại thiết bị trong tổ
            $bieuDoTieuDe = "Cơ cấu Thiết bị của Tổ";
            $bieuDoPhu = "Thống kê theo từng loại thiết bị đang quản lý";
            
            // Lấy danh sách các loại thiết bị từ Enum, dùng collect() để sử dụng các hàm xử lý mảng tiện lợi của Laravel
            $bieuDoData = collect(PhanLoaiThietBiEnum::cases())
                ->map(function($enum) use ($tbmId, $tongThietBi) {
                    // Đếm số lượng thiết bị của loại (enum) hiện tại thuộc về tổ ($tbmId)
                    $count = ThietBi::where('to_bo_mon_id', $tbmId)->where('phan_loai', $enum)->count();
                    return (object)[
                        'label' => $enum->label(),
                        'count' => $count,
                        'percent' => $tongThietBi > 0 ? ($count / $tongThietBi) * 100 : 0,
                    ];
                })
                ->filter(fn($item) => $item->count > 0) // Loại bỏ các loại thiết bị không có cái nào (count = 0) để biểu đồ không bị rác
                ->sortByDesc('count') // Sắp xếp lại để các phần màu to nhất trên biểu đồ hiển thị trước
                ->values(); // Đánh lại key của mảng sau khi filter/sort để tránh lỗi định dạng JSON bên phía giao diện
        }

        $colors = ['bg-blue-500', 'bg-emerald-500', 'bg-amber-500', 'bg-purple-500', 'bg-red-500'];

        return view('admin.dashboard', compact(
            'isAdmin', 'tongThietBi', 'thietBiMoi', 'thietBiDangMuon', 
            'thietBiHuHong', 'thietBiDangSua', 'thietBiCanThanhLy', 'tongCanBaoTri', 
            'tongToBoMon', 'tongGiaoVien', 'tongCanBo', 
            'tongPhieuMuon', 'phieuChoDuyet', 'phieuMuonGanDay',
            'bieuDoTieuDe', 'bieuDoPhu', 'bieuDoData', 'colors'
        ));
    }
}