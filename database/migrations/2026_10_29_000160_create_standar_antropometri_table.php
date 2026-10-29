<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-07 Kelola Standar Antropometri (PSKC-7) - acuan Permenkes No. 2 Tahun 2020
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standar_antropometri', function (Blueprint $table) {
            $table->id();
            $table->enum('indeks', ['BB/U', 'TB/U', 'BB/TB']);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedTinyInteger('umur_bulan')->nullable(); // indeks BB/U dan TB/U
            $table->decimal('tinggi_cm', 4, 1)->nullable();       // indeks BB/TB
            foreach (['sd_min3', 'sd_min2', 'sd_min1', 'median', 'sd_plus1', 'sd_plus2', 'sd_plus3'] as $kolom) {
                $table->decimal($kolom, 5, 2);
            }
            $table->timestamps();
            $table->unique(['indeks', 'jenis_kelamin', 'umur_bulan', 'tinggi_cm'], 'uq_standar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standar_antropometri');
    }
};
