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
    use HasFactory, Notifiable; // Sử dụng trait Notifiable để hỗ trợ gửi thông báo

    protected $table = 'nguoi_dung'; 

    protected $fillable = [ // Các trường có thể được gán hàng loạt
        'ten',
        'email',
        'so_dien_thoai',
        'password',
        'vai_tro',
        'to_bo_mon_id',
    ];

    protected $hidden = [ // Các trường sẽ bị ẩn khi chuyển đổi sang mảng hoặc JSON
        'password',
    ];

    protected function casts(): array // Định nghĩa kiểu dữ liệu cho các trường
    {
        return [
            'vai_tro' => VaiTroEnum::class,
            'password' => 'hashed',
        ];
    }

    public function toBoMon(): BelongsTo // Một người dùng thuộc về một tổ bộ môn
    {
        return $this->belongsTo(ToBoMon::class);
    }

    public function phieuMuonsCuaToi(): HasMany // Một người dùng có thể tạo nhiều phiếu mượn
    {
        return $this->hasMany(PhieuMuon::class, 'nguoi_muon_id');
    }

    public function phieuDuyets(): HasMany // Một người dùng có thể duyệt nhiều phiếu mượn
    {
        return $this->hasMany(PhieuMuon::class, 'nguoi_duyet_id');
    }
}

