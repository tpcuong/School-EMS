<?php

namespace Database\Seeders;

use App\Enums\VaiTroEnum;
use App\Models\NguoiDung;
use App\Models\ThietBi;
use App\Models\ToBoMon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Danh sách 6 tổ bộ môn kèm mã tổ để nối vào mã thiết bị
        $danhSachTo = [
            ['ten' => 'Thiết bị chung', 'ma' => 'TBC'],
            ['ten' => 'Tổ Toán', 'ma' => 'TOAN'],
            ['ten' => 'Tổ Lý', 'ma' => 'LY'],
            ['ten' => 'Tổ Hóa', 'ma' => 'HOA'],
            ['ten' => 'Tổ Sinh', 'ma' => 'SINH'],
            ['ten' => 'Tổ Tin', 'ma' => 'TIN'],
        ];

        // 1. Tạo 1 tài khoản Admin không thuộc tổ nào
        NguoiDung::create([
            'ten' => 'Quản trị viên Hệ thống',
            'email' => 'admin@school.edu.vn',
            'password' => Hash::make('password'),
            'vai_tro' => VaiTroEnum::ADMIN, // Hoặc 'admin' nếu không dùng Enum
            'to_bo_mon_id' => null,
        ]);

        // Mảng phân loại thiết bị và mã loại tương ứng
        $phanLoaiMap = [
            'trinh_chieu' => 'TC',
            'day_hoc' => 'DH',
            'thi_nghiem' => 'TN'
        ];
        $phanLoaiKeys = array_keys($phanLoaiMap);

        // Lặp qua từng tổ để tạo dữ liệu
        foreach ($danhSachTo as $toInfo) {
            // 2. Tạo Tổ bộ môn
            $toBoMon = ToBoMon::create([
                'ten_to' => $toInfo['ten'],
                'mo_ta' => 'Quản lý các thiết bị thuộc ' . $toInfo['ten'],
            ]);

            // 3. Tạo 1 Cán bộ thiết bị đại diện cho tổ này
            NguoiDung::create([
                'ten' => 'Cán bộ ' . $toInfo['ten'],
                'email' => 'cb_' . strtolower($toInfo['ma']) . '@school.edu.vn',
                'password' => Hash::make('password'),
                'vai_tro' => VaiTroEnum::CAN_BO_THIET_BI, // Hoặc 'can_bo_thiet_bi'
                'to_bo_mon_id' => $toBoMon->id,
            ]);

            // 4. Tạo 1 Giáo viên thuộc tổ này
            NguoiDung::create([
                'ten' => 'Giáo viên ' . $toInfo['ten'],
                'email' => 'gv_' . strtolower($toInfo['ma']) . '@school.edu.vn',
                'password' => Hash::make('password'),
                'vai_tro' => VaiTroEnum::GIAO_VIEN, // Hoặc 'giao_vien'
                'to_bo_mon_id' => $toBoMon->id,
            ]);

            // 5. Tạo 15 thiết bị cho tổ này (Tổng 6 tổ * 15 = 90 thiết bị)
            for ($i = 1; $i <= 15; $i++) {
                // Random phân loại thiết bị
                $phanLoai = $phanLoaiKeys[array_rand($phanLoaiKeys)];
                $maLoai = $phanLoaiMap[$phanLoai];
                
                // Định dạng số thứ tự 3 chữ số (VD: 001, 002)
                $soThuTu = str_pad($i, 3, '0', STR_PAD_LEFT);
                
                // Tạo mã thiết bị theo quy tắc [MÃ TỔ] - [SỐ THỨ TỰ] - [MÃ LOẠI]
                $maThietBi = "{$toInfo['ma']}-{$soThuTu}-{$maLoai}";

                ThietBi::factory()->create([
                    'ma_thiet_bi' => $maThietBi,
                    'to_bo_mon_id' => $toBoMon->id,
                    'phan_loai' => $phanLoai,
                ]);
            }
        }
    }
}