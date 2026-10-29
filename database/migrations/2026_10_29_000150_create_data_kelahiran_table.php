<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-06 Kelola Data Kelahiran (PSKC-6) - relasi 1-1 dengan balita
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_kelahiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->unique()->constrained('balita')->cascadeOnDelete();
            $table->unsignedSmallInteger('berat_lahir_gram');
            $table->decimal('panjang_lahir_cm', 4, 1);
            $table->unsignedTinyInteger('usia_kehamilan_minggu');
            $table->string('tempat_lahir', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_kelahiran');
    }
};
