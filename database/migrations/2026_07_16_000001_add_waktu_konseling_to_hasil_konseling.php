<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hasil_konseling', function (Blueprint $table) {
            $table->time('waktu_konseling')->nullable()->after('tanggal_konseling');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_konseling', function (Blueprint $table) {
            $table->dropColumn('waktu_konseling');
        });
    }
};
