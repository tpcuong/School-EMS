<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\TrangThaiThietBiEnum;
use App\Enums\VaiTroEnum;
use App\Models\NguoiDung;
use App\Models\ThietBi;

class ThietBiPolicy
{
    public function viewAny(NguoiDung $user): bool
    {
        return true; // Ai vào Admin cũng xem được danh sách
    }

    public function view(NguoiDung $user, ThietBi $thietBi): bool
    {
        return match ($user->vai_tro) {
            VaiTroEnum::ADMIN => true,
            VaiTroEnum::CAN_BO_THIET_BI => $user->to_bo_mon_id === $thietBi->to_bo_mon_id,
            VaiTroEnum::GIAO_VIEN => $user->to_bo_mon_id === $thietBi->to_bo_mon_id
                && $thietBi->trang_thai === TrangThaiThietBiEnum::SAN_SANG,
        };
    }

    public function create(NguoiDung $user): bool
    {
        return $user->vai_tro === VaiTroEnum::ADMIN;
    }

    public function update(NguoiDung $user, ThietBi $thietBi): bool
    {
        return $user->vai_tro === VaiTroEnum::ADMIN;
    }

    public function delete(NguoiDung $user, ThietBi $thietBi): bool
    {
        return $user->vai_tro === VaiTroEnum::ADMIN;
    }
}