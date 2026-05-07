<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class PhieuNhap extends Model
{
    use HasFactory;

    protected $table = 'phieu_nhap';

    protected $fillable = [
        'nguoi_dung_id',
        'to_bo_mon_id',
        'ngay_nhap',
        'ghi_chu',
    ];

    protected $casts = [
        'ngay_nhap' => 'datetime',
    ];

    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class);
    }

    public function toBoMon(): BelongsTo
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function thietBis(): BelongsToMany
    {
        return $this->belongsToMany(ThietBi::class, 'chi_tiet_nhap')
                    ->withPivot('nuoc_san_xuat', 'don_vi_tinh', 'don_gia');
    }
}