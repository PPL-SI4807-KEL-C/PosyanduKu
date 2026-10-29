<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-09 Kelola Rujukan Balita (PSKC-9)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rujukan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaan');
            $table->foreignId('kader_id')->constrained('kader');
            $table->text('alasan');
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'dibatalkan'])->default('menunggu');
            $table->date('tanggal_penanganan')->nullable();
            $table->text('catatan_bidan')->nullable();
            $table->foreignId('ditanggapi_oleh')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rujukan');
    }
};
