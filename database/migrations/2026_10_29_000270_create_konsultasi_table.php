<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-18 Kelola Konsultasi (PSKC-18)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orang_tua_id')->constrained('orang_tua');
            $table->foreignId('balita_id')->nullable()->constrained('balita');
            $table->string('judul', 150);
            $table->text('pertanyaan');
            $table->text('jawaban')->nullable();
            $table->enum('status', ['menunggu', 'dijawab', 'ditutup'])->default('menunggu');
            $table->foreignId('dijawab_oleh')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
