<?php

declare(strict_types=1);

namespace App\Enums;

enum TrangThaiPhieuMuonEnum: string
{
    case CHO_DUYET = 'cho_duyet';
    case DA_DUYET = 'da_duyet'; 
    case TU_CHOI = 'tu_choi';
    case DA_TRA = 'da_tra';

    public function label(): string
    {
        return match($this) {
            self::CHO_DUYET => 'Chờ duyệt',
            self::DA_DUYET => 'Đang mượn', 
            self::TU_CHOI => 'Bị từ chối',
            self::DA_TRA => 'Đã trả',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::CHO_DUYET => 'bg-amber-50 text-amber-600 border-amber-200',
            self::DA_DUYET => 'bg-blue-50 text-blue-600 border-blue-200',
            self::TU_CHOI => 'bg-red-50 text-red-600 border-red-200',
            self::DA_TRA => 'bg-emerald-50 text-emerald-600 border-emerald-200',
        };
    }
}