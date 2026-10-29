<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-15 Kelola Daftar Hadir (PSKC-15)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_hadir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwal_posyandu');
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('kader_id')->constrained('kader');
            $table->boolean('hadir');
            $table->timestamps();
            $table->unique(['jadwal_id', 'balita_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_hadir');
    }
};
