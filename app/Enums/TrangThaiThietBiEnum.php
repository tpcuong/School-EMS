<?php

declare(strict_types=1);

namespace App\Enums;

enum TrangThaiThietBiEnum: string
{
    case SAN_SANG = 'san_sang';
    case DANG_MUON = 'dang_muon';
    case HU_HONG = 'hu_hong';
    
    public function label(): string
    {
        return match($this) {
            self::SAN_SANG => 'Sẵn sàng',
            self::DANG_MUON => 'Đang mượn',
            self::HU_HONG => 'Hư hỏng',
        };
    }
}