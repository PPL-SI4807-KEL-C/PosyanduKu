<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-11 Kelola Catatan Imunisasi (PSKC-11) - jadwal berikutnya dihitung dari jenis_vaksin
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imunisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('jenis_vaksin_id')->constrained('jenis_vaksin');
            $table->foreignId('kader_id')->constrained('kader');
            $table->date('tanggal');
            $table->timestamps();
            $table->unique(['balita_id', 'jenis_vaksin_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imunisasi');
    }
};
