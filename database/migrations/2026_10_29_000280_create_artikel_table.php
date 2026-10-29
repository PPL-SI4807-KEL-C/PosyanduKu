<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-19 Kelola Artikel Edukasi (PSKC-19)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penulis_id')->constrained('users');
            $table->string('judul');
            $table->text('isi');
            $table->enum('kategori', ['gizi', 'mpasi', 'kebersihan', 'pengasuhan', 'imunisasi']);
            $table->enum('status', ['draft', 'terbit', 'arsip'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
