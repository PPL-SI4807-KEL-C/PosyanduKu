<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-16 Kelola Laporan SKDN (PSKC-16)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_skdn', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandu');
            $table->foreignId('kader_id')->constrained('kader');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('s'); // balita sasaran
            $table->unsignedInteger('k'); // memiliki KMS/buku KIA
            $table->unsignedInteger('d'); // datang ditimbang
            $table->unsignedInteger('n'); // berat badan naik
            $table->enum('status', ['draft', 'dikirim', 'diverifikasi', 'dikembalikan'])->default('draft');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users');
            $table->timestamps();
            $table->unique(['posyandu_id', 'bulan', 'tahun']);
        });

        // CHECK constraint hanya untuk MySQL/MariaDB (SQLite untuk testing dilewati)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE laporan_skdn ADD CONSTRAINT chk_skdn_nilai CHECK (bulan BETWEEN 1 AND 12 AND k <= s AND d <= s AND n <= d)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_skdn');
    }
};
