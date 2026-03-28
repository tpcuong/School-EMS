<?php
declare(strict_types=1);
namespace App\Policies;

use App\Enums\VaiTroEnum;
use App\Models\NguoiDung;
use App\Models\PhieuMuon;

class PhieuMuonPolicy
{
    public function view(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return match ($user->vai_tro) {
            VaiTroEnum::ADMIN => true,
            VaiTroEnum::CAN_BO_THIET_BI => $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id,
            VaiTroEnum::GIAO_VIEN => $user->id === $phieuMuon->nguoi_muon_id,
        };
    }

    public function create(NguoiDung $user): bool
    {
        return $user->vai_tro === VaiTroEnum::GIAO_VIEN;
    }

    public function update(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return false;
    }

    public function delete(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return false;
    }

    public function duyetPhieu(NguoiDung $user, PhieuMuon $phieuMuon): bool
    {
        return $user->vai_tro === VaiTroEnum::CAN_BO_THIET_BI
            && $user->to_bo_mon_id === $phieuMuon->to_bo_mon_id;
    }
}