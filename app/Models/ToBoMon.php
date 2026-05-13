<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class ToBoMon extends Model
{
    use HasFactory;

    protected $table = 'to_bo_mon';

    protected $fillable = [
        'ten_to',
        'mo_ta',
    ];

    protected $casts = [];

    public function nguoiDungs(): HasMany 
    {
        return $this->hasMany(NguoiDung::class);
    }

    public function thietBis(): HasMany 
    {
        return $this->hasMany(ThietBi::class);
    }

    public function phieuNhaps(): HasMany 
    {
        return $this->hasMany(PhieuNhap::class);
    }

    public function phieuMuons(): HasMany 
    {
        return $this->hasMany(PhieuMuon::class);
    }
}