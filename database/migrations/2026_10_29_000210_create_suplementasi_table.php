<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-12 Kelola Vitamin A dan Obat Cacing (PSKC-12)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suplementasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('kader_id')->constrained('kader');
            $table->enum('jenis', ['vitamin_a_biru', 'vitamin_a_merah', 'obat_cacing']);
            $table->date('tanggal');
            $table->string('dosis', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suplementasi');
    }
};
