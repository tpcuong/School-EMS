<?php

declare(strict_types=1);

namespace App\Enums;


enum TrangThaiThietBiEnum: string
{
    case SAN_SANG = 'san_sang';
    case DANG_MUON = 'dang_muon';
    case HU_HONG = 'hu_hong';
    case DANG_SUA = 'dang_sua';
    case CAN_THANH_LY = 'can_thanh_ly';

    public function label(): string
    {
        return match($this) {
            self::SAN_SANG => 'Sẵn sàng',
            self::DANG_MUON => 'Đang mượn',
            self::HU_HONG => 'Hư hỏng',
            self::DANG_SUA => 'Đang sửa chữa',
            self::CAN_THANH_LY => 'Cần thanh lý',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::SAN_SANG => 'bg-emerald-100 text-emerald-700',
            self::DANG_MUON => 'bg-blue-100 text-blue-700',
            self::HU_HONG => 'bg-red-100 text-red-700',
            self::DANG_SUA => 'bg-amber-100 text-amber-700',
            self::CAN_THANH_LY => 'bg-slate-200 text-slate-700',
        };
    }
}
