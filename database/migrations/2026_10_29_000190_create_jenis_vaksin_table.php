<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-10 Kelola Jenis Vaksin (PSKC-10) - satu baris per dosis
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_vaksin', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->unsignedTinyInteger('dosis_ke')->default(1);
            $table->unsignedTinyInteger('usia_pemberian_bulan');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->unique(['nama', 'dosis_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_vaksin');
    }
};
