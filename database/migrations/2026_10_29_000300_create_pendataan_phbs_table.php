<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-21 Kelola Pendataan PHBS Rumah Tangga (PSKC-21)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendataan_phbs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orang_tua_id')->constrained('orang_tua'); // satu keluarga
            $table->foreignId('kader_id')->constrained('kader');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            // 10 indikator PHBS rumah tangga
            foreach (['persalinan_nakes', 'asi_eksklusif', 'timbang_balita', 'air_bersih', 'cuci_tangan',
                      'jamban_sehat', 'berantas_jentik', 'makan_sayur_buah', 'aktivitas_fisik', 'tidak_merokok'] as $indikator) {
                $table->boolean($indikator)->default(false);
            }
            $table->unsignedTinyInteger('jumlah_terpenuhi')->default(0);
            $table->timestamps();
            $table->unique(['orang_tua_id', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendataan_phbs');
    }
};
