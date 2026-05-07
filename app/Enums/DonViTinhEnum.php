<?php

declare(strict_types=1);

namespace App\Enums;

enum DonViTinhEnum: string
{
    case CAI = 'cai';
    case BO = 'bo';
    case CHIEC = 'chiec';
    case HOP = 'hop';
    case THUNG = 'thung';

    public function label(): string
    {
        return match($this) {
            self::CAI => 'Cái',
            self::BO => 'Bộ',
            self::CHIEC => 'Chiếc',
            self::HOP => 'Hộp',
            self::THUNG => 'Thùng',
        };
    }

    // Hàm hỗ trợ lấy ra mảng để làm thẻ <select> dropdown
    public static function getArray(): array
    {
        $array = [];
        foreach (self::cases() as $case) {
            $array[$case->value] = $case->label();
        }
        return $array;
    }
}