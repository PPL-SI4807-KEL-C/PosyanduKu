<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// PBI-08 (PSKC-8) Tambah alasan_hapus untuk soft delete audit trail sesuai keputusan K-14
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaan', function (Blueprint $table) {
            $table->string('alasan_hapus')->nullable()->after('alasan_koreksi');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaan', function (Blueprint $table) {
            $table->dropColumn('alasan_hapus');
        });
    }
};
