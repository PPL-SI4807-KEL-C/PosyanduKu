<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('kader_id')->constrained('kader');
            $table->date('tanggal');
            $table->unsignedTinyInteger('umur_bulan');
            $table->decimal('berat', 5, 2);
            $table->decimal('tinggi', 5, 2);
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->decimal('z_bbu', 4, 2)->nullable();
            $table->decimal('z_tbu', 4, 2)->nullable();
            $table->decimal('z_bbtb', 4, 2)->nullable();
            $table->string('status_gizi', 50)->nullable();
            $table->boolean('berisiko_stunting')->default(false);
            $table->string('alasan_koreksi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan');
    }
};
