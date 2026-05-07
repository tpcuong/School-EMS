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
        Schema::create('chi_tiet_nhap', function (Blueprint $table) {
            $table->foreignId('phieu_nhap_id')->constrained('phieu_nhap')->cascadeOnDelete();
            $table->foreignId('thiet_bi_id')->constrained('thiet_bi')->restrictOnDelete();
            $table->string('nuoc_san_xuat', 100)->nullable();
            $table->enum('don_vi_tinh', ['cai', 'bo', 'chiec', 'hop', 'thung'])->default('cai');
            $table->unsignedBigInteger('don_gia')->default(0);
            $table->primary(['phieu_nhap_id', 'thiet_bi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_nhap');
    }
};
