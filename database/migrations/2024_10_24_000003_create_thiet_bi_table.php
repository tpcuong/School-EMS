<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('thiet_bi', function (Blueprint $table) {
            $table->id();
            $table->string('ma_thiet_bi')->unique();
            $table->string('ten_thiet_bi');
            $table->foreignId('to_bo_mon_id')->constrained('to_bo_mon')->restrictOnDelete();
            $table->string('nuoc_san_xuat', 100)->nullable();
            $table->enum('don_vi_tinh', ['cai', 'bo', 'chiec', 'hop', 'thung'])->default('cai');
            $table->enum('phan_loai', ['trinh_chieu', 'day_hoc', 'thi_nghiem'])->default('day_hoc');
            $table->enum('trang_thai', ['san_sang', 'dang_muon', 'hu_hong', 'dang_sua', 'can_thanh_ly'])->default('san_sang');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thiet_bi');
    }
};