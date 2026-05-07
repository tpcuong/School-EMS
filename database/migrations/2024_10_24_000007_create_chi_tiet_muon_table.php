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
        Schema::create('chi_tiet_muon', function (Blueprint $table) {
            $table->foreignId('phieu_muon_id')->constrained('phieu_muon')->cascadeOnDelete();
            $table->foreignId('thiet_bi_id')->constrained('thiet_bi')->restrictOnDelete();
            $table->string('ly_do')->nullable(); 
            
            $table->primary(['phieu_muon_id', 'thiet_bi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_muon');
    }
};

