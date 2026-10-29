<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// PBI-14 Kelola RSVP Kehadiran (PSKC-14)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwal_posyandu');
            $table->foreignId('balita_id')->constrained('balita');
            $table->foreignId('orang_tua_id')->constrained('orang_tua');
            $table->enum('status', ['hadir', 'tidak_hadir']);
            $table->string('catatan')->nullable();
            $table->timestamps();
            $table->unique(['jadwal_id', 'balita_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvp');
    }
};
