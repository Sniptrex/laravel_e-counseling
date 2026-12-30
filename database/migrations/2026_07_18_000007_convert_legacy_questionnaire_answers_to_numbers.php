<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $answerValues = ['A' => 1, 'B' => 2, 'C' => 3];

        DB::table('detail_hasil_kuesioner')
            ->whereIn('jawaban', array_keys($answerValues))
            ->orderBy('id_detail')
            ->chunkById(100, function ($details) use ($answerValues) {
                foreach ($details as $detail) {
                    $answer = $answerValues[strtoupper($detail->jawaban)];
                    $weight = (int) DB::table('data_kuesioner')
                        ->where('id_kuesioner', $detail->id_kuesioner)
                        ->value('bobot');

                    DB::table('detail_hasil_kuesioner')
                        ->where('id_detail', $detail->id_detail)
                        ->update([
                            'jawaban' => (string) $answer,
                            'skor' => $answer * $weight,
                        ]);
                }
            }, 'id_detail');

        DB::table('hasil_kuesioner')
            ->orderBy('id_hasil_kuesioner')
            ->chunk(100, function ($results) {
                foreach ($results as $result) {
                    $total = (int) DB::table('detail_hasil_kuesioner')
                        ->where('id_hasil_kuesioner', $result->id_hasil_kuesioner)
                        ->sum('skor');

                    DB::table('hasil_kuesioner')
                        ->where('id_hasil_kuesioner', $result->id_hasil_kuesioner)
                        ->update(['skor_jawaban' => $total]);
                }
            });
    }

    public function down(): void
    {
        // Konversi tidak dibalik karena jawaban angka 1-3 juga dapat berasal dari data asli.
    }
};
