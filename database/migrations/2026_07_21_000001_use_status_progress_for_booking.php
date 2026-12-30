<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST001'], ['nama_status' => 'Selesai', 'warna' => 'success']);
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST002'], ['nama_status' => 'Menunggu Konfirmasi', 'warna' => 'warning']);
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST003'], ['nama_status' => 'Disetujui', 'warna' => 'success']);
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST004'], ['nama_status' => 'Ditolak', 'warna' => 'danger']);

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->string('id_status_booking', 20)->nullable()->after('alasan_pengajuan');
        });

        DB::table('booking_jadwal')->where('status_booking', 'Pending')->update(['id_status_booking' => 'ST002']);
        DB::table('booking_jadwal')->where('status_booking', 'Disetujui')->update(['id_status_booking' => 'ST003']);
        DB::table('booking_jadwal')->where('status_booking', 'Ditolak')->update(['id_status_booking' => 'ST004']);
        DB::table('booking_jadwal')->where('status_booking', 'Selesai')->update(['id_status_booking' => 'ST001']);
        DB::table('booking_jadwal')->whereNull('id_status_booking')->update(['id_status_booking' => 'ST002']);

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->dropColumn('status_booking');
        });

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->string('id_status_booking', 20)->nullable(false)->change();
            $table->foreign('id_status_booking')->references('id_status')->on('status_progress')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->string('status_booking', 20)->default('Pending')->after('alasan_pengajuan');
        });

        DB::table('booking_jadwal')->where('id_status_booking', 'ST001')->update(['status_booking' => 'Selesai']);
        DB::table('booking_jadwal')->where('id_status_booking', 'ST002')->update(['status_booking' => 'Pending']);
        DB::table('booking_jadwal')->where('id_status_booking', 'ST003')->update(['status_booking' => 'Disetujui']);
        DB::table('booking_jadwal')->where('id_status_booking', 'ST004')->update(['status_booking' => 'Ditolak']);

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->dropForeign(['id_status_booking']);
            $table->dropColumn('id_status_booking');
        });
    }
};
