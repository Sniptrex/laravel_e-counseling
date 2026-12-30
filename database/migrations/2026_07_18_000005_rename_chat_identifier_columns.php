<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obrolan', function (Blueprint $table) {
            $table->renameColumn('id_room', 'id_obrolan');
        });

        Schema::table('pesan_obrolan', function (Blueprint $table) {
            $table->renameColumn('id_message', 'id_pesan');
            $table->renameColumn('id_room', 'id_obrolan');
        });

        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->renameColumn('id_room', 'id_obrolan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_konseling', function (Blueprint $table) {
            $table->renameColumn('id_obrolan', 'id_room');
        });

        Schema::table('pesan_obrolan', function (Blueprint $table) {
            $table->renameColumn('id_obrolan', 'id_room');
            $table->renameColumn('id_pesan', 'id_message');
        });

        Schema::table('obrolan', function (Blueprint $table) {
            $table->renameColumn('id_obrolan', 'id_room');
        });
    }
};
