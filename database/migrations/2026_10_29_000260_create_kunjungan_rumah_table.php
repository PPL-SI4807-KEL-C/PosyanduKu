<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-17 Kelola Kunjungan Rumah (PSKC-17) - penanganan medis tetap lewat rujukan
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_rumah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('kader_id')->constrained('kader');
            $table->date('tanggal');
            $table->enum('tujuan', ['tidak_hadir', 'edukasi']);
            $table->text('hasil');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_rumah');
    }
};
