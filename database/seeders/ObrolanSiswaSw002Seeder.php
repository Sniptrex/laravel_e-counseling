<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ObrolanSiswaSw002Seeder extends Seeder
{
    public function run(): void
    {
        $siswaId = 'SW002';

        if (! DB::table('siswa')->where('id_siswa', $siswaId)->exists()) {
            throw new RuntimeException("Siswa {$siswaId} tidak ditemukan.");
        }

        $guruIds = DB::table('guru_bk')->orderBy('id_guru')->pluck('id_guru')->values();

        if ($guruIds->isEmpty()) {
            throw new RuntimeException('Data Guru BK belum tersedia.');
        }

        $pesanSiswa = [
            'Saya ingin berkonsultasi tentang kesulitan mengatur waktu belajar.',
            'Saya merasa kurang percaya diri ketika berbicara di depan kelas.',
            'Saya ingin bercerita tentang hubungan saya dengan teman sekelas.',
            'Saya merasa cemas menjelang ujian dan membutuhkan arahan.',
            'Saya kesulitan membagi waktu antara tugas sekolah dan kegiatan lain.',
            'Saya ingin meminta saran agar lebih semangat mengikuti pelajaran.',
            'Saya merasa sulit beradaptasi dengan lingkungan sekolah.',
            'Saya ingin membicarakan rencana belajar untuk semester ini.',
            'Saya membutuhkan bantuan untuk menyelesaikan masalah dengan teman.',
            'Saya ingin bercerita dan mendapatkan saran dari Guru BK.',
        ];

        for ($i = 1; $i <= 10; $i++) {
            $roomId = 'RMSW2'.str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $waktuMulai = now()->subDays(10 - $i)->setTime(8 + (($i - 1) % 7), 0);
            $opsiChat = $i % 2 === 0;
            $opsiAnonim = $opsiChat && $i % 4 === 0;

            DB::table('obrolan')->updateOrInsert(
                ['id_obrolan' => $roomId],
                [
                    'id_siswa' => $siswaId,
                    'id_guru' => $guruIds[($i - 1) % $guruIds->count()],
                    'opsi_chat' => $opsiChat,
                    'status_room' => $i <= 2 ? 'Selesai' : 'Aktif',
                    'dibuat_pada' => $waktuMulai,
                    'ditutup_pada' => $i <= 2 ? $waktuMulai->copy()->addHours(2) : null,
                ]
            );

            DB::table('pesan_obrolan')->where('id_obrolan', $roomId)->delete();

            DB::table('pesan_obrolan')->insert([
                [
                    'id_obrolan' => $roomId,
                    'opsi_anonim' => $opsiAnonim,
                    'pengirim' => 'Siswa',
                    'isi_pesan' => $pesanSiswa[$i - 1],
                    'dikirim_pada' => $waktuMulai,
                    'is_read' => $i % 3 !== 0,
                ],
                [
                    'id_obrolan' => $roomId,
                    'opsi_anonim' => false,
                    'pengirim' => 'Guru',
                    'isi_pesan' => 'Baik, terima kasih sudah menghubungi Guru BK. Mari kita bahas bersama secara bertahap.',
                    'dikirim_pada' => $waktuMulai->copy()->addMinutes(15),
                    'is_read' => true,
                ],
            ]);
        }

        $jumlah = DB::table('obrolan')
            ->where('id_siswa', $siswaId)
            ->where('id_obrolan', 'like', 'RMSW2%')
            ->count();

        $this->command?->info("{$jumlah} obrolan dummy untuk {$siswaId} tersedia.");
    }
}
