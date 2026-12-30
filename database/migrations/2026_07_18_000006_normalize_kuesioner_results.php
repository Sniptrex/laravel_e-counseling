<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_kuesioner', function (Blueprint $table) {
            $table->renameColumn('id_kuesioner', 'id_hasil_kuesioner');
        });

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->renameColumn('id_kuesioner', 'id_hasil_kuesioner');
        });

        Schema::create('detail_hasil_kuesioner', function (Blueprint $table) {
            $table->bigIncrements('id_detail');
            $table->string('id_hasil_kuesioner', 20);
            $table->string('id_kuesioner', 20);
            $table->string('jawaban', 20);
            $table->integer('skor')->nullable();
            $table->unique(['id_hasil_kuesioner', 'id_kuesioner']);
            $table->foreign('id_hasil_kuesioner')->references('id_hasil_kuesioner')->on('hasil_kuesioner')->cascadeOnDelete();
            $table->foreign('id_kuesioner')->references('id_kuesioner')->on('data_kuesioner')->cascadeOnDelete();
        });

        $questions = DB::table('data_kuesioner')->orderBy('id_kuesioner')->limit(3)->get();
        DB::table('hasil_kuesioner')->orderBy('id_hasil_kuesioner')->chunk(100, function ($results) use ($questions) {
            foreach ($results as $result) {
                foreach ($questions as $index => $question) {
                    $column = 'jawaban_q'.($index + 1);
                    $answer = $result->{$column};
                    DB::table('detail_hasil_kuesioner')->insert([
                        'id_hasil_kuesioner' => $result->id_hasil_kuesioner,
                        'id_kuesioner' => $question->id_kuesioner,
                        'jawaban' => $answer,
                        'skor' => is_numeric($answer) ? ((int) $answer * (int) $question->bobot) : null,
                    ]);
                }
            }
        });

        Schema::table('hasil_kuesioner', function (Blueprint $table) {
            $table->dropColumn(['jawaban_q1', 'jawaban_q2', 'jawaban_q3']);
        });
    }

    public function down(): void
    {
        Schema::table('hasil_kuesioner', function (Blueprint $table) {
            $table->char('jawaban_q1', 1)->nullable();
            $table->char('jawaban_q2', 1)->nullable();
            $table->char('jawaban_q3', 1)->nullable();
        });

        $questions = DB::table('data_kuesioner')->orderBy('id_kuesioner')->limit(3)->pluck('id_kuesioner');
        foreach ($questions as $index => $questionId) {
            DB::table('hasil_kuesioner')->orderBy('id_hasil_kuesioner')->chunk(100, function ($results) use ($index, $questionId) {
                foreach ($results as $result) {
                    $answer = DB::table('detail_hasil_kuesioner')
                        ->where('id_hasil_kuesioner', $result->id_hasil_kuesioner)
                        ->where('id_kuesioner', $questionId)
                        ->value('jawaban');
                    DB::table('hasil_kuesioner')->where('id_hasil_kuesioner', $result->id_hasil_kuesioner)
                        ->update(['jawaban_q'.($index + 1) => $answer]);
                }
            });
        }

        Schema::dropIfExists('detail_hasil_kuesioner');

        Schema::table('booking_jadwal', function (Blueprint $table) {
            $table->renameColumn('id_hasil_kuesioner', 'id_kuesioner');
        });
        Schema::table('hasil_kuesioner', function (Blueprint $table) {
            $table->renameColumn('id_hasil_kuesioner', 'id_kuesioner');
        });
    }
};
