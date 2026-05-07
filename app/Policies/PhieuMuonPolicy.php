<?php
declare(strict_types=1);

namespace App\Policies;

use App\Enums\VaiTroEnum;
use App\Models\NguoiDung;
use App\Models\PhieuMuon;

class PhieuMuonPolicy
{

    public function before(NguoiDung $user, string $ability): bool|null // Hàm before sẽ được gọi trước khi kiểm tra các phương thức khác. Nếu trả về true, mọi quyền sẽ được cấp; nếu trả về false, mọi quyền sẽ bị từ chối; nếu trả về null, sẽ tiếp tục kiểm tra các phương thức cụ thể.
    {
        if ($user->vai_tro === VaiTroEnum::ADMIN) {
            return true; 
        }

        return null;
    }

    public function view(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return match ($user->vai_tro) {
            VaiTroEnum::CAN_BO_THIET_BI => $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id,
            VaiTroEnum::GIAO_VIEN => $user->id === $phieuMuon->nguoi_muon_id,
            default => false,
        };
    }

    public function create(NguoiDung $user): bool
    {
        return $user->vai_tro === VaiTroEnum::GIAO_VIEN;
    }

    public function update(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return $user->vai_tro === VaiTroEnum::CAN_BO_THIET_BI
            && $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id;
    }

    public function delete(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return $user->vai_tro === VaiTroEnum::CAN_BO_THIET_BI
            && $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id;
    }

    public function duyetPhieu(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return $user->vai_tro === VaiTroEnum::CAN_BO_THIET_BI
            && $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id;
    }
}