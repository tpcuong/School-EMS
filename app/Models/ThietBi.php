<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
use App\Enums\DonViTinhEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class ThietBi extends Model
{
    use HasFactory;

    protected $table = 'thiet_bi';

    protected $fillable = [
        'ma_thiet_bi',
        'ten_thiet_bi',
        'to_bo_mon_id',
        'phan_loai',
        'nuoc_san_xuat', 
        'don_vi_tinh',
        'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => TrangThaiThietBiEnum::class,
        'phan_loai' => PhanLoaiThietBiEnum::class,
        'don_vi_tinh' => DonViTinhEnum::class,
    ];

    public function toBoMon(): BelongsTo
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function phieuNhaps(): BelongsToMany
    {
        return $this->belongsToMany(PhieuNhap::class, 'chi_tiet_nhap', 'thiet_bi_id', 'phieu_nhap_id');
    }

    public function phieuMuons(): BelongsToMany
    {
        return $this->belongsToMany(PhieuMuon::class, 'chi_tiet_muon', 'thiet_bi_id', 'phieu_muon_id');
    }
}

