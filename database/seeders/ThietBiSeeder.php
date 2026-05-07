<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThietBiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('thiet_bi')->truncate();

        DB::table('thiet_bi')->insert([
            // CHUNG
            [
                'id' => 1, 'ma_thiet_bi' => 'CHUNG-001', 'ten_thiet_bi' => 'Máy chiếu hội trường Panasonic', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-09 23:10:27'
            ],
            [
                'id' => 2, 'ma_thiet_bi' => 'CHUNG-002', 'ten_thiet_bi' => 'Màn chiếu điện 150 inch', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-09 23:10:27'
            ],
            [
                'id' => 3, 'ma_thiet_bi' => 'CHUNG-003', 'ten_thiet_bi' => 'Loa kéo di động Acnos', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 4, 'ma_thiet_bi' => 'CHUNG-004', 'ten_thiet_bi' => 'Micro không dây Shure', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-15 19:07:53'
            ],
            [
                'id' => 5, 'ma_thiet_bi' => 'CHUNG-005', 'ten_thiet_bi' => 'Tivi Sony 65 inch', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 6, 'ma_thiet_bi' => 'CHUNG-006', 'ten_thiet_bi' => 'Bút trình chiếu Logitech R400', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'hu_hong', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 7, 'ma_thiet_bi' => 'CHUNG-007', 'ten_thiet_bi' => 'Cáp HDMI 15m', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 8, 'ma_thiet_bi' => 'CHUNG-008', 'ten_thiet_bi' => 'Máy Photocopy Ricoh', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'dang_sua', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 9, 'ma_thiet_bi' => 'CHUNG-009', 'ten_thiet_bi' => 'Máy in HP LaserJet', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 10, 'ma_thiet_bi' => 'CHUNG-010', 'ten_thiet_bi' => 'Máy scan tài liệu Canon', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 11, 'ma_thiet_bi' => 'CHUNG-011', 'ten_thiet_bi' => 'Bàn phát biểu gỗ', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 12, 'ma_thiet_bi' => 'CHUNG-012', 'ten_thiet_bi' => 'Bảng từ di động', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Hàn Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 13, 'ma_thiet_bi' => 'CHUNG-013', 'ten_thiet_bi' => 'Camera họp trực tuyến', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 14, 'ma_thiet_bi' => 'CHUNG-014', 'ten_thiet_bi' => 'Bộ khuếch đại âm thanh', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 15, 'ma_thiet_bi' => 'CHUNG-015', 'ten_thiet_bi' => 'Ổ cắm điện Rulo 30m', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 16, 'ma_thiet_bi' => 'CHUNG-016', 'ten_thiet_bi' => 'Đèn LED sân khấu', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'can_thanh_ly', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 17, 'ma_thiet_bi' => 'CHUNG-017', 'ten_thiet_bi' => 'Giá đỡ tivi di động', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 18, 'ma_thiet_bi' => 'CHUNG-018', 'ten_thiet_bi' => 'Máy chiếu Sony dự phòng', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 19, 'ma_thiet_bi' => 'CHUNG-019', 'ten_thiet_bi' => 'Loa kiểm âm phòng họp', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 20, 'ma_thiet_bi' => 'CHUNG-020', 'ten_thiet_bi' => 'Máy hủy tài liệu', 
                'to_bo_mon_id' => 1, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            
            // TOÁN
            [
                'id' => 21, 'ma_thiet_bi' => 'TOAN-001', 'ten_thiet_bi' => 'Bộ thước Eke nam châm', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-09 22:47:57'
            ],
            [
                'id' => 22, 'ma_thiet_bi' => 'TOAN-002', 'ten_thiet_bi' => 'Compa bảng gỗ', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 23, 'ma_thiet_bi' => 'TOAN-003', 'ten_thiet_bi' => 'Mô hình khối đa diện mica', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-09 22:47:57'
            ],
            [
                'id' => 24, 'ma_thiet_bi' => 'TOAN-004', 'ten_thiet_bi' => 'Mô hình nón trụ cầu', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-19 19:46:21'
            ],
            [
                'id' => 25, 'ma_thiet_bi' => 'TOAN-005', 'ten_thiet_bi' => 'Máy tính Casio FX-580', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Thái Lan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-25 05:39:16'
            ],
            [
                'id' => 26, 'ma_thiet_bi' => 'TOAN-006', 'ten_thiet_bi' => 'Thước đo độ lớn dán bảng', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'hu_hong', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 27, 'ma_thiet_bi' => 'TOAN-007', 'ten_thiet_bi' => 'Bộ mô hình xác suất xúc xắc', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 28, 'ma_thiet_bi' => 'TOAN-008', 'ten_thiet_bi' => 'Bảng tọa độ từ tính', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Hàn Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-25 05:13:16'
            ],
            [
                'id' => 29, 'ma_thiet_bi' => 'TOAN-009', 'ten_thiet_bi' => 'Thước dây thực hành 10m', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 30, 'ma_thiet_bi' => 'TOAN-010', 'ten_thiet_bi' => 'Bộ thẻ số học tiểu học', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 31, 'ma_thiet_bi' => 'TOAN-011', 'ten_thiet_bi' => 'Đồng hồ dạy học lớn', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => '2026-04-25 05:13:16'
            ],
            [
                'id' => 32, 'ma_thiet_bi' => 'TOAN-012', 'ten_thiet_bi' => 'Mô hình đồ thị hàm số', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'dang_sua', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 33, 'ma_thiet_bi' => 'TOAN-013', 'ten_thiet_bi' => 'Bảng quay số thống kê', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 34, 'ma_thiet_bi' => 'TOAN-014', 'ten_thiet_bi' => 'Bộ compa kẹp phấn', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 35, 'ma_thiet_bi' => 'TOAN-015', 'ten_thiet_bi' => 'Thước kẻ mét bằng gỗ', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'can_thanh_ly', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 36, 'ma_thiet_bi' => 'TOAN-016', 'ten_thiet_bi' => 'Mô hình cắt lớp hình nón', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 37, 'ma_thiet_bi' => 'TOAN-017', 'ten_thiet_bi' => 'Máy tính tài chính chuyên dụng', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 38, 'ma_thiet_bi' => 'TOAN-018', 'ten_thiet_bi' => 'Mô hình diện tích hình tròn', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 39, 'ma_thiet_bi' => 'TOAN-019', 'ten_thiet_bi' => 'Bộ thiết kế hình học phẳng', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 40, 'ma_thiet_bi' => 'TOAN-020', 'ten_thiet_bi' => 'Thước đo góc nghiêng lâm nghiệp', 
                'to_bo_mon_id' => 2, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],

            // LÝ
            [
                'id' => 41, 'ma_thiet_bi' => 'LY-001', 'ten_thiet_bi' => 'Biến thế nguồn 0-24V', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 42, 'ma_thiet_bi' => 'LY-002', 'ten_thiet_bi' => 'Lực kế lò xo 5N', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 43, 'ma_thiet_bi' => 'LY-003', 'ten_thiet_bi' => 'Ampe kế kim xoay', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 44, 'ma_thiet_bi' => 'LY-004', 'ten_thiet_bi' => 'Vôn kế điện tử', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'hu_hong', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 45, 'ma_thiet_bi' => 'LY-005', 'ten_thiet_bi' => 'Bộ thí nghiệm Quang học cơ bản', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 46, 'ma_thiet_bi' => 'LY-006', 'ten_thiet_bi' => 'Máy phát tĩnh điện Wimshurst', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'dang_sua', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 47, 'ma_thiet_bi' => 'LY-007', 'ten_thiet_bi' => 'Con lắc đơn mẫu', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 48, 'ma_thiet_bi' => 'LY-008', 'ten_thiet_bi' => 'Bộ thí nghiệm Sóng dừng', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 49, 'ma_thiet_bi' => 'LY-009', 'ten_thiet_bi' => 'Nhiệt kế rượu -30 đến 100 độ', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 50, 'ma_thiet_bi' => 'LY-010', 'ten_thiet_bi' => 'Bình thông nhau thủy tinh', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 51, 'ma_thiet_bi' => 'LY-011', 'ten_thiet_bi' => 'Nam châm điện thí nghiệm', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 52, 'ma_thiet_bi' => 'LY-012', 'ten_thiet_bi' => 'Bộ thấu kính hội tụ/phân kỳ', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 53, 'ma_thiet_bi' => 'LY-013', 'ten_thiet_bi' => 'Đồng hồ bấm giây Casio', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 54, 'ma_thiet_bi' => 'LY-014', 'ten_thiet_bi' => 'Bộ thí nghiệm rơi tự do', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 55, 'ma_thiet_bi' => 'LY-015', 'ten_thiet_bi' => 'Gương cầu lồi mẫu lớn', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'can_thanh_ly', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 56, 'ma_thiet_bi' => 'LY-016', 'ten_thiet_bi' => 'Âm thoa chuẩn 440Hz', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 57, 'ma_thiet_bi' => 'LY-017', 'ten_thiet_bi' => 'Bộ pin mặt trời thí nghiệm', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 58, 'ma_thiet_bi' => 'LY-018', 'ten_thiet_bi' => 'Ống nghiệm định luật Boyle', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 59, 'ma_thiet_bi' => 'LY-019', 'ten_thiet_bi' => 'Hộp điện trở mẫu', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'hop', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 60, 'ma_thiet_bi' => 'LY-020', 'ten_thiet_bi' => 'Mô hình động cơ điện DC', 
                'to_bo_mon_id' => 3, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],

            // HÓA
            [
                'id' => 61, 'ma_thiet_bi' => 'HOA-001', 'ten_thiet_bi' => 'Cân điện tử 2 số lẻ', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Thụy Sĩ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 62, 'ma_thiet_bi' => 'HOA-002', 'ten_thiet_bi' => 'Bộ chưng cất thủy tinh', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 63, 'ma_thiet_bi' => 'HOA-003', 'ten_thiet_bi' => 'Bếp điện gia nhiệt', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Hàn Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 64, 'ma_thiet_bi' => 'HOA-004', 'ten_thiet_bi' => 'Tủ sấy dụng cụ thủy tinh', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 65, 'ma_thiet_bi' => 'HOA-005', 'ten_thiet_bi' => 'Máy đo pH cầm tay', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'hu_hong', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 66, 'ma_thiet_bi' => 'HOA-006', 'ten_thiet_bi' => 'Giá treo Buret kim loại', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 67, 'ma_thiet_bi' => 'HOA-007', 'ten_thiet_bi' => 'Pipet tự động 1000ul', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'dang_sua', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 68, 'ma_thiet_bi' => 'HOA-008', 'ten_thiet_bi' => 'Bộ mô hình phân tử hữu cơ', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 69, 'ma_thiet_bi' => 'HOA-009', 'ten_thiet_bi' => 'Đèn cồn thủy tinh 250ml', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 70, 'ma_thiet_bi' => 'HOA-010', 'ten_thiet_bi' => 'Bình kíp thí nghiệm', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 71, 'ma_thiet_bi' => 'HOA-011', 'ten_thiet_bi' => 'Máy khuấy từ DLAB', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 72, 'ma_thiet_bi' => 'HOA-012', 'ten_thiet_bi' => 'Nhiệt kế điện tử tiếp xúc', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 73, 'ma_thiet_bi' => 'HOA-013', 'ten_thiet_bi' => 'Ly tâm ống nghiệm 6 lỗ', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 74, 'ma_thiet_bi' => 'HOA-014', 'ten_thiet_bi' => 'Bình tam giác 500ml (Bộ 10)', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 75, 'ma_thiet_bi' => 'HOA-015', 'ten_thiet_bi' => 'Ống đong thủy tinh 100ml', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'can_thanh_ly', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 76, 'ma_thiet_bi' => 'HOA-016', 'ten_thiet_bi' => 'Buret khóa nhựa 50ml', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 77, 'ma_thiet_bi' => 'HOA-017', 'ten_thiet_bi' => 'Giá gỗ để ống nghiệm', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 78, 'ma_thiet_bi' => 'HOA-018', 'ten_thiet_bi' => 'Chổi rửa ống nghiệm lông cừu', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 79, 'ma_thiet_bi' => 'HOA-019', 'ten_thiet_bi' => 'Phễu lọc thủy tinh xốp', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 80, 'ma_thiet_bi' => 'HOA-020', 'ten_thiet_bi' => 'Lọ đựng hóa chất miệng rộng', 
                'to_bo_mon_id' => 4, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],

            // TIN
            [
                'id' => 81, 'ma_thiet_bi' => 'TIN-001', 'ten_thiet_bi' => 'PC Giáo viên Dell Vostro', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 82, 'ma_thiet_bi' => 'TIN-002', 'ten_thiet_bi' => 'Switch Cisco 24 ports', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 83, 'ma_thiet_bi' => 'TIN-003', 'ten_thiet_bi' => 'Server Dell PowerEdge', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 84, 'ma_thiet_bi' => 'TIN-004', 'ten_thiet_bi' => 'Router Mikrotik RB750', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Latvia', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 85, 'ma_thiet_bi' => 'TIN-005', 'ten_thiet_bi' => 'Bộ phát Wifi UniFi', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 86, 'ma_thiet_bi' => 'TIN-006', 'ten_thiet_bi' => 'Kìm bấm mạng Dintek', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Đài Loan', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'hu_hong', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 87, 'ma_thiet_bi' => 'TIN-007', 'ten_thiet_bi' => 'Máy test cáp mạng', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 88, 'ma_thiet_bi' => 'TIN-008', 'ten_thiet_bi' => 'Webcam Logitech C922', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 89, 'ma_thiet_bi' => 'TIN-009', 'ten_thiet_bi' => 'Tai nghe chụp tai Sennheiser', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Đức', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 90, 'ma_thiet_bi' => 'TIN-010', 'ten_thiet_bi' => 'Bảng vẽ Wacom Intuos', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 91, 'ma_thiet_bi' => 'TIN-011', 'ten_thiet_bi' => 'Ổ cứng di động 2TB', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 92, 'ma_thiet_bi' => 'TIN-012', 'ten_thiet_bi' => 'Bộ nguồn UPS APC 1000VA', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'dang_sua', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 93, 'ma_thiet_bi' => 'TIN-013', 'ten_thiet_bi' => 'Máy chiếu tương tác Epson', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Nhật Bản', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'trinh_chieu', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 94, 'ma_thiet_bi' => 'TIN-014', 'ten_thiet_bi' => 'Kit Arduino Uno R3', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Ý', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'thi_nghiem', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 95, 'ma_thiet_bi' => 'TIN-015', 'ten_thiet_bi' => 'Màn hình Dell 24 inch', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'can_thanh_ly', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 96, 'ma_thiet_bi' => 'TIN-016', 'ten_thiet_bi' => 'Bàn phím cơ Logitech G213', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 97, 'ma_thiet_bi' => 'TIN-017', 'ten_thiet_bi' => 'Chuột không dây Silent', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 98, 'ma_thiet_bi' => 'TIN-018', 'ten_thiet_bi' => 'Loa vi tính Microlab 2.1', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Trung Quốc', 'don_vi_tinh' => 'bo', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 99, 'ma_thiet_bi' => 'TIN-019', 'ten_thiet_bi' => 'Tủ Rack 9U gắn tường', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Việt Nam', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
            [
                'id' => 100, 'ma_thiet_bi' => 'TIN-020', 'ten_thiet_bi' => 'Máy quét mã vạch Honeywell', 
                'to_bo_mon_id' => 5, 'nuoc_san_xuat' => 'Mỹ', 'don_vi_tinh' => 'cai', 
                'phan_loai' => 'day_hoc', 'trang_thai' => 'san_sang', 'created_at' => null, 'updated_at' => null
            ],
        ]);
    }
}