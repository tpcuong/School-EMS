<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NguoiDungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('nguoi_dung')->insert([
            [
                'id' => 1,
                'ten' => 'Quản trị viên',
                'email' => 'admin@school.edu.vn',
                'so_dien_thoai' => '0123456789',
                'password' => '$2y$12$B0edrNTjDow8eMUP.n0Z9eYDhvgLj1ez.Ss2qeZZie2eNXgWzWhKe',
                'vai_tro' => 'admin',
                'to_bo_mon_id' => null,
                'remember_token' => 'udqnsL7lrKBIqTPFPF32tdiBiKPHYib164TKhnn4SI35dI786dOW2qbWH4t2',
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 21:35:11',
            ],
            [
                'id' => 2,
                'ten' => 'Trần Văn Hùng',
                'email' => 'tvhung@school.edu.vn',
                'so_dien_thoai' => '0981112221',
                'password' => '$2y$12$MX14rp4bzxqi/W.o0TYXHe2C5ntxydxPseEgRr5OkLaczEMnoyVye',
                'vai_tro' => 'can_bo_thiet_bi',
                'to_bo_mon_id' => 1,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-10 18:48:04',
            ],
            [
                'id' => 3,
                'ten' => 'Lê Thị Mai',
                'email' => 'ltmai@school.edu.vn',
                'so_dien_thoai' => '0981112222',
                'password' => '$2y$12$lc8m10QXAU8IMGI9.KxLguL/p69L5PWR1MX3B7QI0PfxKzVJBs8Um',
                'vai_tro' => 'can_bo_thiet_bi',
                'to_bo_mon_id' => 2,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:49:13',
            ],
            [
                'id' => 4,
                'ten' => 'Phạm Ngọc Sơn',
                'email' => 'pnson@school.edu.vn',
                'so_dien_thoai' => '0981112223',
                'password' => '$2y$12$dkJuQE7JST565BqUqsiQfe8PfxZD92BCw1JWJgB3DZag0KJ5xGJvC',
                'vai_tro' => 'can_bo_thiet_bi',
                'to_bo_mon_id' => 3,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 15:29:56',
            ],
            [
                'id' => 5,
                'ten' => 'Hoàng Minh Tuấn',
                'email' => 'hmtuan@school.edu.vn',
                'so_dien_thoai' => '0981112224',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'can_bo_thiet_bi',
                'to_bo_mon_id' => 4,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
            [
                'id' => 6,
                'ten' => 'Võ Thu Hà',
                'email' => 'vtha@school.edu.vn',
                'so_dien_thoai' => '0981112225',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'can_bo_thiet_bi',
                'to_bo_mon_id' => 5,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
            [
                'id' => 7,
                'ten' => 'Nguyễn Thị Hoa',
                'email' => 'nthoa@school.edu.vn',
                'so_dien_thoai' => '0902223331',
                'password' => '$2y$12$mtKxX5vpm5expsiV8J1fA.CCkJahTmJPaBZxGl2UvLKejBAeAFrF.',
                'vai_tro' => 'giao_vien',
                'to_bo_mon_id' => 2,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-24 08:03:38',
            ],
            [
                'id' => 8,
                'ten' => 'Đặng Thị Lan',
                'email' => 'dtlan@school.edu.vn',
                'so_dien_thoai' => '0902223332',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'giao_vien',
                'to_bo_mon_id' => 3,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
            [
                'id' => 9,
                'ten' => 'Bùi Xuân Bách',
                'email' => 'bxbach@school.edu.vn',
                'so_dien_thoai' => '0902223333',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'giao_vien',
                'to_bo_mon_id' => 4,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
            [
                'id' => 10,
                'ten' => 'Đỗ Hải Yến',
                'email' => 'dhyen@school.edu.vn',
                'so_dien_thoai' => '0902223334',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'giao_vien',
                'to_bo_mon_id' => 5,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
            [
                'id' => 11,
                'ten' => 'Ngô Kim Phượng',
                'email' => 'nkphuong@school.edu.vn',
                'so_dien_thoai' => '0902223335',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                'vai_tro' => 'giao_vien',
                'to_bo_mon_id' => 2,
                'remember_token' => null,
                'created_at' => '2026-04-09 22:29:03',
                'updated_at' => '2026-04-09 22:29:03',
            ],
        ]);
    }
}