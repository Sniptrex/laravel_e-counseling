<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LaporanKonselingGr002Seeder extends Seeder
{
    public function run(): void
    {
        $guruId = 'GR002';

        if (! DB::table('guru_bk')->where('id_guru', $guruId)->exists()) {
            throw new RuntimeException("Guru BK {$guruId} tidak ditemukan.");
        }

        $siswaIds = DB::table('siswa')->orderBy('id_siswa')->pluck('id_siswa')->values();
        $kategoriIds = DB::table('kategori_kasus')->orderBy('id_kategori')->pluck('id_kategori')->values();
        $statusId = DB::table('status_progress')->where('nama_status', 'Selesai')->value('id_status')
            ?: DB::table('status_progress')->orderBy('id_status')->value('id_status');

        if ($siswaIds->isEmpty()) {
            throw new RuntimeException('Data siswa belum tersedia untuk membuat laporan dummy.');
        }

        $topik = [
            'Kesulitan mengatur waktu belajar',
            'Motivasi belajar menurun',
            'Adaptasi dengan lingkungan sekolah',
            'Kecemasan menghadapi ujian',
            'Kesulitan berkomunikasi dengan teman',
        ];

        for ($i = 1; $i <= 15; $i++) {
            $tanggal = now()->subDays(16 - $i)->toDateString();

            DB::table('laporan_konseling')->updateOrInsert(
                ['id_hasil' => 'HGR2D'.str_pad((string) $i, 3, '0', STR_PAD_LEFT)],
                [
                    'id_obrolan' => null,
                    'id_booking' => null,
                    'id_siswa' => $siswaIds[($i - 1) % $siswaIds->count()],
                    'id_guru' => $guruId,
                    'id_kategori' => $kategoriIds->isEmpty() ? null : $kategoriIds[($i - 1) % $kategoriIds->count()],
                    'id_status' => $statusId,
                    'tanggal_konseling' => $tanggal,
                    'waktu_konseling' => sprintf('%02d:00:00', 8 + (($i - 1) % 7)),
                    'topik_konseling' => $topik[($i - 1) % count($topik)],
                    'topik_konseling' => 'Siswa menyampaikan kendala yang memengaruhi kegiatan belajar dan kesehariannya.',
                    'pembahasan_konseling' => 'Guru BK mengidentifikasi kurangnya pengaturan waktu dan dukungan, lalu melakukan konseling individual, refleksi, serta menyusun target dan evaluasi mingguan.',
                    'rencana_tindak_lanjut' => 'Pemantauan perkembangan dan pertemuan lanjutan dua minggu berikutnya.',
                    'tgl_input' => $tanggal.' '.sprintf('%02d:30:00', 8 + (($i - 1) % 7)),
                ]
            );
        }

        $jumlahDummy = DB::table('laporan_konseling')
            ->where('id_guru', $guruId)
            ->where('id_hasil', 'like', 'HGR2D%')
            ->count();

        $this->command?->info("{$jumlahDummy} laporan dummy untuk {$guruId} tersedia.");
    }
}
