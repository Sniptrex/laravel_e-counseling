<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->renameColumn('catatan_pengajuan', 'alasan_pengajuan');
        });

        Schema::rename('booking', 'booking_jadwal');
    }

    public function down(): void
    {
        Schema::rename('booking_jadwal', 'booking');

        Schema::table('booking', function (Blueprint $table) {
            $table->renameColumn('alasan_pengajuan', 'catatan_pengajuan');
        });
    }
};
