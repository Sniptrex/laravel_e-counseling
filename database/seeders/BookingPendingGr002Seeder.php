<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookingPendingGr002Seeder extends Seeder
{
    public function run(): void
    {
        $guruId = 'GR002';

        if (! DB::table('guru_bk')->where('id_guru', $guruId)->exists()) {
            throw new RuntimeException("Guru BK {$guruId} tidak ditemukan.");
        }

        $siswaIds = DB::table('siswa')->orderBy('id_siswa')->pluck('id_siswa')->values();
        $kategori = DB::table('kategori_kasus')->orderBy('id_kategori')->pluck('nama_kategori')->values();

        if ($siswaIds->isEmpty()) {
            throw new RuntimeException('Data siswa belum tersedia untuk membuat booking dummy.');
        }

        if ($kategori->isEmpty()) {
            throw new RuntimeException('Kategori kasus belum tersedia untuk membuat booking dummy.');
        }

        $tanggal = ['2026-07-19', '2026-07-20'];
        $jam = ['08:00:00', '08:30:00', '09:00:00', '09:30:00', '10:00:00'];
        $topik = [
            'Kesulitan mengatur waktu belajar',
            'Motivasi belajar menurun',
            'Kecemasan menghadapi ujian',
            'Adaptasi dengan lingkungan sekolah',
            'Kesulitan berkomunikasi dengan teman',
        ];

        foreach ($tanggal as $tanggalIndex => $hari) {
            foreach ($jam as $slotIndex => $waktu) {
                $urutan = ($tanggalIndex * count($jam)) + $slotIndex;
                $idBooking = sprintf('BKGR2D%s%02d', substr($hari, -2), $slotIndex + 1);

                DB::table('booking_jadwal')->updateOrInsert(
                    ['id_booking' => $idBooking],
                    [
                        'id_hasil_kuesioner' => null,
                        'id_siswa' => $siswaIds[$urutan % $siswaIds->count()],
                        'id_guru' => $guruId,
                        'tgl_rencana_pertemuan' => "{$hari} {$waktu}",
                        'jenis_konseling' => $kategori[$urutan % $kategori->count()],
                        'topik_konseling' => $topik[$slotIndex],
                        'alasan_pengajuan' => 'Saya ingin mendapatkan arahan dari Guru BK terkait kendala yang sedang saya alami.',
                        'id_status_booking' => 'ST002',
                        'alasan_penolakan' => null,
                        'created_at' => "{$hari} 07:00:00",
                    ]
                );
            }
        }

        $jumlah = DB::table('booking_jadwal')
            ->where('id_guru', $guruId)
            ->where('id_status_booking', 'ST002')
            ->whereIn(DB::raw('DATE(tgl_rencana_pertemuan)'), $tanggal)
            ->where('id_booking', 'like', 'BKGR2D%')
            ->count();

        $this->command?->info("{$jumlah} booking Menunggu Konfirmasi dummy untuk {$guruId} tersedia pada 19-20 Juli 2026.");
    }
}
