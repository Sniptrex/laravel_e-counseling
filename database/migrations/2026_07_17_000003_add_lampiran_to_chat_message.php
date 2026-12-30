<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_message', function (Blueprint $table) {
            $table->string('lampiran', 255)->nullable()->after('isi_pesan');
            $table->string('lampiran_nama', 255)->nullable()->after('lampiran');
        });
    }

    public function down(): void
    {
        Schema::table('chat_message', function (Blueprint $table) {
            $table->dropColumn(['lampiran', 'lampiran_nama']);
        });
    }
};
