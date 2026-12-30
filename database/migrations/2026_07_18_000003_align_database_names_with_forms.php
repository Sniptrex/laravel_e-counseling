<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('admin_users', 'admin');
        Schema::rename('kuesioner_questions', 'data_kuesioner');
        Schema::rename('isi_kuesioner', 'hasil_kuesioner');
        Schema::rename('chat_room', 'obrolan');
        Schema::rename('chat_message', 'pesan_obrolan');
        Schema::rename('booking_jadwal', 'booking');
        Schema::rename('hasil_konseling', 'laporan_konseling');
        Schema::rename('login_activities', 'aktivitas_login');

        Schema::table('data_kuesioner', function (Blueprint $table) {
            $table->renameColumn('id_question', 'id_kuesioner');
        });
        Schema::table('booking', function (Blueprint $table) {
            $table->renameColumn('alasan_pengajuan', 'catatan_pengajuan');
        });
        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->text('pembahasan_konseling')->nullable()->after('topik_konseling');
        });

        DB::table('laporan_konseling')->update([
            'pembahasan_konseling' => DB::raw('COALESCE(solusi_rekomendasi, intervensi, akar_masalah)'),
        ]);

        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->dropColumn(['keluhan_siswa', 'akar_masalah', 'intervensi', 'solusi_rekomendasi']);
        });
    }

    public function down(): void
    {
        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->text('keluhan_siswa')->nullable();
            $table->text('akar_masalah')->nullable();
            $table->text('intervensi')->nullable();
            $table->text('solusi_rekomendasi')->nullable();
        });

        DB::table('laporan_konseling')->update([
            'keluhan_siswa' => DB::raw('topik_konseling'),
            'akar_masalah' => DB::raw('pembahasan_konseling'),
            'intervensi' => DB::raw('pembahasan_konseling'),
            'solusi_rekomendasi' => DB::raw('pembahasan_konseling'),
        ]);

        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->dropColumn('pembahasan_konseling');
        });
        Schema::table('booking', function (Blueprint $table) {
            $table->renameColumn('catatan_pengajuan', 'alasan_pengajuan');
        });
        Schema::table('data_kuesioner', function (Blueprint $table) {
            $table->renameColumn('id_kuesioner', 'id_question');
        });

        Schema::rename('aktivitas_login', 'login_activities');
        Schema::rename('laporan_konseling', 'hasil_konseling');
        Schema::rename('booking', 'booking_jadwal');
        Schema::rename('pesan_obrolan', 'chat_message');
        Schema::rename('obrolan', 'chat_room');
        Schema::rename('hasil_kuesioner', 'isi_kuesioner');
        Schema::rename('data_kuesioner', 'kuesioner_questions');
        Schema::rename('admin', 'admin_users');
    }
};
