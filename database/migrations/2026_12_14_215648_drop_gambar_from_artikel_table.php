<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $disk = Storage::disk('public');

        foreach (DB::table('artikel')->whereNotNull('gambar')->pluck('gambar') as $path) {
            if (! is_string($path) || ! str_starts_with($path, 'artikel/') || str_contains($path, '..')) {
                throw new RuntimeException('Path foto artikel lama tidak valid; migrasi dibatalkan.');
            }

            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('Gagal menghapus foto artikel lama; migrasi dibatalkan.');
            }
        }

        Schema::table('artikel', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artikel', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('isi');
        });
    }
};
