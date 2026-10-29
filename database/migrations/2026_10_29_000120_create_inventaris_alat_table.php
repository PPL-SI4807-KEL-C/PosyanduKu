<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-03 Kelola Inventaris Alat (PSKC-3)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris_alat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandu');
            $table->string('nama', 100);
            $table->string('jenis', 50);
            $table->unsignedInteger('jumlah')->default(1);
            $table->enum('kondisi', ['baik', 'rusak'])->default('baik');
            $table->date('tanggal_kalibrasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris_alat');
    }
};
