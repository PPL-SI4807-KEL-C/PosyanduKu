<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skrining_kpsp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('kader_id')->constrained('kader');
            $table->date('tanggal');
            $table->unsignedTinyInteger('kelompok_usia_bulan'); // 3, 6, 9, ... 72 bulan
            $table->unsignedTinyInteger('jumlah_ya');           // 0-10 jawaban "ya"
            $table->enum('hasil', ['sesuai', 'meragukan', 'penyimpangan']); // 9-10 / 7-8 / <=6
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        // CHECK constraint hanya untuk MySQL/MariaDB (SQLite untuk testing dilewati)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE skrining_kpsp ADD CONSTRAINT chk_kpsp_jumlah_ya CHECK (jumlah_ya BETWEEN 0 AND 10)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('skrining_kpsp');
    }
};
