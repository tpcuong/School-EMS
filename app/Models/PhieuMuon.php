<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TrangThaiPhieuMuonEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class PhieuMuon extends Model
{
    use HasFactory;

    protected $table = 'phieu_muon';

    protected $fillable = [
        'nguoi_muon_id',
        'to_bo_mon_id',
        'nguoi_duyet_id',
        'trang_thai',
        'ngay_muon',
        'ngay_tra',
    ];

    protected $casts = [
        'trang_thai' => TrangThaiPhieuMuonEnum::class,
        'ngay_muon' => 'datetime',
        'ngay_tra' => 'datetime',
    ];

    public function nguoiMuon(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_muon_id');
    }

    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(NguoiDung::class, 'nguoi_duyet_id');
    }

    public function toBoMon(): BelongsTo
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function thietBis(): BelongsToMany
    {
        return $this->belongsToMany(ThietBi::class, 'chi_tiet_muon')->withPivot('ly_do');
    }
}

