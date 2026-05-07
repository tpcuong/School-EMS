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
        Schema::create('phieu_muon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguoi_muon_id')->constrained('nguoi_dung')->restrictOnDelete();
            $table->foreignId('to_bo_mon_id')->constrained('to_bo_mon')->restrictOnDelete();
            $table->foreignId('nguoi_duyet_id')->nullable()->constrained('nguoi_dung')->nullOnDelete();
            $table->enum('trang_thai', ['cho_duyet', 'da_duyet', 'tu_choi', 'da_tra'])->default('cho_duyet');
            $table->dateTime('ngay_muon');
            $table->dateTime('ngay_tra')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_muon');
    }
};

