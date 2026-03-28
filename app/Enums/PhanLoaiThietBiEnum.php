<?php

declare(strict_types=1);

namespace App\Enums;

enum PhanLoaiThietBiEnum: string
{
    case TRINH_CHIEU = 'trinh_chieu';
    case DAY_HOC = 'day_hoc';
    case THI_NGHiem = 'thi_nghiem';
    
    public function label(): string
    {
        return match($this) {
            self::TRINH_CHIEU => 'Trình chiếu',
            self::DAY_HOC => 'Dạy học',
            self::THI_NGHiem => 'Thí nghiệm',
        };
    }
}

