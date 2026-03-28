<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TrangThaiThietBiEnum;
use App\Enums\PhanLoaiThietBiEnum;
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
        'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => TrangThaiThietBiEnum::class,
        'phan_loai' => PhanLoaiThietBiEnum::class,
    ];

    public function toBoMon(): BelongsTo
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function phieuNhaps()
    {
        return $this->belongsToMany(PhieuNhap::class, 'chi_tiet_nhap', 'thiet_bi_id', 'phieu_nhap_id');
    }

    public function phieuMuons()
    {
        return $this->belongsToMany(PhieuMuon::class, 'chi_tiet_muon', 'thiet_bi_id', 'phieu_muon_id');
    }
}

