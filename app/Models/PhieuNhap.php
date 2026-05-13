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
        // Tự convert ngay_nhap sang Carbon/datetime khi đọc từ model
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
        // withPivot để lấy thêm dữ liệu nằm ở bảng trung gian chi_tiet_nhap qua $model->pivot
        return $this->belongsToMany(ThietBi::class, 'chi_tiet_nhap')
            ->withPivot('nuoc_san_xuat', 'don_vi_tinh', 'don_gia');
    }
}
