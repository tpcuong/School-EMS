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
        Schema::create('nguoi_dung', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('email')->unique();
            $table->string('so_dien_thoai')->nullable();
            $table->string('password');
            $table->enum('vai_tro', ['admin', 'can_bo_thiet_bi', 'giao_vien']);
            $table->foreignId('to_bo_mon_id')->nullable()->constrained('to_bo_mon')->restrictOnDelete();

            $table->rememberToken();      
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nguoi_dung');
    }
};