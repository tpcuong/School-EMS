<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\VaiTroEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NguoiDung extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'nguoi_dung';

    protected $fillable = [
        'ten',
        'email',
        'so_dien_thoai',
        'password',
        'vai_tro',
        'to_bo_mon_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            // Tự convert vai_tro từ DB sang Enum khi đọc qua model
            'vai_tro' => VaiTroEnum::class,

            // Tự hash khi gán password mới qua model
            'password' => 'hashed',
        ];
    }

    public function toBoMon(): BelongsTo
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function phieuMuonsCuaToi(): HasMany
    {
        return $this->hasMany(PhieuMuon::class, 'nguoi_muon_id');
    }

    public function phieuDuyets(): HasMany
    {
        return $this->hasMany(PhieuMuon::class, 'nguoi_duyet_id');
    }
}
