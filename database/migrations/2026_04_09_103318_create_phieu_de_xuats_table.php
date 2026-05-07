<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phieu_de_xuat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguoi_dung_id')->constrained('nguoi_dung')->cascadeOnDelete();        
            $table->foreignId('to_bo_mon_id')->constrained('to_bo_mon')->cascadeOnDelete();
            $table->date('ngay_lap');
            $table->text('ghi_chu_de_xuat')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phieu_de_xuat');
    }
};