<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PhieuDeXuat extends Model
{
    use HasFactory;

    protected $table = 'phieu_de_xuat';

    protected $fillable = [
        'nguoi_dung_id',
        'to_bo_mon_id',
        'ngay_lap',
        'ghi_chu_de_xuat',
    ];

    protected function casts(): array
    {
        return [
            // Tự convert ngay_lap sang Carbon/date object khi đọc từ model
            'ngay_lap' => 'date',
        ];
    }

    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_dung_id');
    }

    public function toBoMon(): BelongsTo
    {

        return $this->belongsTo(ToBoMon::class, 'to_bo_mon_id');
    }
}