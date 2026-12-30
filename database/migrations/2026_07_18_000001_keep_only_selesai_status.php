<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            DB::table('status_progress')->updateOrInsert(
                ['id_status' => 'ST002'],
                ['nama_status' => 'Selesai', 'warna' => 'success']
            );

            // Alihkan seluruh laporan ke status final sebelum status lain dihapus,
            // sehingga tidak melanggar foreign key hasil_konseling_id_status_foreign.
            DB::table('hasil_konseling')->update(['id_status' => 'ST002']);
            DB::table('status_progress')->where('id_status', '!=', 'ST002')->delete();
        });
    }

    public function down(): void
    {
        DB::table('status_progress')->updateOrInsert(
            ['id_status' => 'ST001'],
            ['nama_status' => 'Progress', 'warna' => 'warning']
        );
    }
};
