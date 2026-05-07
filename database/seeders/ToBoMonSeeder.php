<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ToBoMonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('to_bo_mon')->truncate();

        DB::table('to_bo_mon')->insert([
            [
                'id' => 1,
                'ten_to' => 'Dùng chung',
                'mo_ta' => 'Thiết bị trình chiếu, hội trường và hạ tầng dùng chung cho toàn trường',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'ten_to' => 'Tổ Toán',
                'mo_ta' => 'Thiết bị dạy học, mô hình hình học và dụng cụ đo đạc',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'ten_to' => 'Tổ Lý',
                'mo_ta' => 'Thiết bị thí nghiệm vật lý, điện, quang học và cơ học',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 4,
                'ten_to' => 'Tổ Hóa',
                'mo_ta' => 'Dụng cụ thí nghiệm hóa học, hóa chất và đồ thủy tinh',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'id' => 5,
                'ten_to' => 'Tổ Tin',
                'mo_ta' => 'Hệ thống máy tính, Server, thiết bị mạng và linh kiện điện tử',
                'created_at' => null,
                'updated_at' => null,
            ],
        ]);
    }
}