<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Data dummy (fiktif) agar dashboard admin, Guru BK, dan siswa terisi.
 *
 *   php artisan db:seed --class=DashboardDummySeeder
 *
 * Tanggal dihitung dari hari ini, jadi jalankan ulang untuk menyegarkan "Jadwal Hari Ini".
 * Hanya baris dengan rentang ID di bawah ini yang dibuat ulang; data lain tidak disentuh.
 */
class DashboardDummySeeder extends Seeder
{
    private const JUMLAH_SISWA = 40;      // SW101 - SW140
    private const AWAL_TRANSAKSI = 1001;  // BK1001, RM1001, HS1001, KQ1001, dst.
    private const AKHIR_TRANSAKSI = 1999;
    private const PENANDA_LOGIN = 'DashboardDummySeeder';

    private const NAMA = [
        'Aditya Pratama', 'Alya Safitri', 'Bagas Nugroho', 'Bunga Lestari', 'Cahya Ramadhan', 'Citra Maharani', 'Dimas Saputra', 'Dewi Anggraini',
        'Eko Prasetyo', 'Elsa Permata', 'Fajar Hidayat', 'Fitri Handayani', 'Galih Santoso', 'Gita Puspita', 'Hafiz Maulana', 'Hana Aulia',
        'Ilham Setiawan', 'Intan Permatasari', 'Joko Susanto', 'Jihan Salsabila', 'Kevin Wijaya', 'Kirana Putri', 'Lukman Hakim', 'Laras Wulandari',
        'Miko Firmansyah', 'Maya Kartika', 'Naufal Akbar', 'Nabila Zahra', 'Oka Mahendra', 'Olivia Rahma', 'Panji Kurniawan', 'Putri Amelia',
        'Raka Aditama', 'Rani Oktavia', 'Satria Wibowo', 'Sekar Ayu', 'Tegar Firdaus', 'Tiara Melati', 'Yoga Permana', 'Zahra Nuraini',
    ];

    private const KELAS = ['VII A', 'VII B', 'VII C', 'VII D', 'VIII A', 'VIII B', 'VIII C', 'IX A', 'IX B', 'IX C'];

    private const SLOT = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00'];

    /** kategori => [bobot kemunculan, topik, keluhan siswa] */
    private const KASUS = [
        'Belajar' => [5, 'Kesulitan memahami pelajaran', 'Saya sulit fokus dan sering tertinggal materi di kelas.'],
        'Stres Ujian' => [4, 'Cemas menghadapi ujian', 'Saya sering gugup dan susah tidur menjelang ujian.'],
        'Pertemanan' => [4, 'Selisih paham dengan teman', 'Saya sedang kurang akur dengan teman sekelas.'],
        'Motivasi' => [3, 'Semangat belajar menurun', 'Akhir-akhir ini saya malas mengerjakan tugas.'],
        'Percaya Diri' => [3, 'Kurang percaya diri saat presentasi', 'Saya takut salah ketika berbicara di depan kelas.'],
        'Manajemen Waktu' => [2, 'Sulit membagi waktu', 'Saya kesulitan membagi waktu antara tugas dan ekstrakurikuler.'],
        'Keluarga' => [2, 'Komunikasi dengan orang tua', 'Saya bingung cara menyampaikan pendapat kepada orang tua.'],
        'Karir' => [1, 'Rencana sekolah lanjutan', 'Saya masih bingung memilih SMA atau SMK.'],
    ];

    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Seeder data dummy tidak boleh dijalankan di production.');
        }

        $guru = DB::table('guru_bk')->orderBy('id_guru')->pluck('id_guru')->all();
        $kategori = DB::table('kategori_kasus')->whereIn('nama_kategori', array_keys(self::KASUS))->pluck('id_kategori', 'nama_kategori')->all();
        $pertanyaan = DB::table('data_kuesioner')->orderBy('id_kuesioner')->get(['id_kuesioner', 'bobot']);

        if (! $guru || count($kategori) < count(self::KASUS) || $pertanyaan->isEmpty()) {
            throw new RuntimeException('Data dasar belum lengkap. Jalankan "php artisan db:seed" terlebih dahulu.');
        }

        DB::transaction(function () use ($guru, $kategori, $pertanyaan) {
            $this->bersihkan();
            $siswa = $this->siswa();
            $kuesioner = $this->kuesioner($siswa, $pertanyaan);
            $this->bookingDanLaporan($siswa, $guru, $kategori, $kuesioner);
            $this->obrolan($siswa, $guru);
            $this->aktivitasLogin($siswa);
        });

        $this->command?->info('Data dummy dashboard selesai dibuat.');
    }

    private function id(string $prefix, int $urutan): string
    {
        $nomor = self::AWAL_TRANSAKSI + $urutan;
        if ($nomor > self::AKHIR_TRANSAKSI) {
            throw new RuntimeException("Rentang ID dummy {$prefix} habis.");
        }

        return $prefix.$nomor;
    }

    private function bersihkan(): void
    {
        foreach (['laporan_konseling' => ['id_hasil', 'HS'], 'booking_jadwal' => ['id_booking', 'BK'], 'obrolan' => ['id_obrolan', 'RM'], 'hasil_kuesioner' => ['id_hasil_kuesioner', 'KQ']] as $tabel => [$kolom, $prefix]) {
            $ids = array_map(fn ($n) => $prefix.$n, range(self::AWAL_TRANSAKSI, self::AKHIR_TRANSAKSI));
            DB::table($tabel)->whereIn($kolom, $ids)->delete();
        }
        DB::table('aktivitas_login')->where('user_agent', self::PENANDA_LOGIN)->delete();
    }

    /** @return array<int, object> siswa dasar (SW001 - SW020) lebih dulu, lalu siswa dummy */
    private function siswa(): array
    {
        $password = Hash::make('password');
        $baris = [];
        foreach (range(0, self::JUMLAH_SISWA - 1) as $i) {
            $kelas = self::KELAS[($i * 3) % count(self::KELAS)];
            $tahunLahir = str_starts_with($kelas, 'VIII') ? 2012 : (str_starts_with($kelas, 'VII') ? 2013 : 2011);
            $baris[] = [
                'id_siswa' => 'SW'.(101 + $i),
                'nama_siswa' => self::NAMA[$i],
                'kelas' => $kelas,
                'jenis_kelamin' => $i % 2 === 0 ? 'Laki-laki' : 'Perempuan',
                'tempat_lahir' => ['Tangerang', 'Jakarta', 'Bogor', 'Serang'][$i % 4],
                'tanggal_lahir' => sprintf('%d-%02d-%02d', $tahunLahir, 1 + ($i * 5) % 12, 1 + ($i * 7) % 28),
                'password' => $password,
                'created_at' => now()->subDays(90 - $i * 2),
            ];
        }
        DB::table('siswa')->insertOrIgnore($baris);

        $ids = array_merge(array_map(fn ($n) => sprintf('SW%03d', $n), range(1, 20)), array_column($baris, 'id_siswa'));

        return DB::table('siswa')->whereIn('id_siswa', $ids)->orderBy('id_siswa')->get()->all();
    }

    /** @return array<string, string> id siswa => hasil kuesioner terbaru */
    private function kuesioner(array $siswa, $pertanyaan): array
    {
        $catatan = ['Ingin lebih fokus belajar.', 'Merasa lebih baik dari bulan lalu.', 'Butuh saran mengatur jadwal.', 'Ingin berkonsultasi langsung.', null];
        $hasil = $detail = $terbaru = [];
        $n = 0;
        foreach ($siswa as $i => $s) {
            foreach ([40, 9] as $k => $hariLalu) {
                $id = $this->id('KQ', $n++);
                $total = 0;
                foreach ($pertanyaan as $p => $soal) {
                    $jawaban = 1 + ($i * 3 + $p * 2 + $k + intdiv($p * $i, 7)) % 5;
                    $total += $jawaban * $soal->bobot;
                    $detail[] = ['id_hasil_kuesioner' => $id, 'id_kuesioner' => $soal->id_kuesioner, 'jawaban' => (string) $jawaban, 'skor' => $jawaban * $soal->bobot];
                }
                $hasil[] = [
                    'id_hasil_kuesioner' => $id, 'id_siswa' => $s->id_siswa, 'skor_jawaban' => $total,
                    'catatan_tambahan' => $catatan[($i + $k) % 5],
                    'created_at' => now()->subDays($hariLalu + $i % 8)->setTime(9 + $i % 6, ($i * 7) % 60),
                ];
                $terbaru[$s->id_siswa] = $id;
            }
        }
        DB::table('hasil_kuesioner')->insert($hasil);
        foreach (array_chunk($detail, 500) as $potongan) {
            DB::table('detail_hasil_kuesioner')->insert($potongan);
        }

        return $terbaru;
    }

    private function bookingDanLaporan(array $siswa, array $guru, array $kategori, array $kuesioner): void
    {
        $hariIni = CarbonImmutable::today();
        $jadwal = [];
        foreach (array_slice(self::SLOT, 0, 5) as $jam) {
            $jadwal[] = [$hariIni->setTimeFromTimeString($jam), 'hari_ini'];
        }
        foreach ([[1, 8, 'mendatang'], [-1, 20, 'lampau']] as [$arah, $jumlahHari, $jenis]) {
            for ($hari = $hariIni, $n = 0; $n < $jumlahHari;) {
                $hari = $hari->addDays($arah);
                if ($hari->isWeekend()) {
                    continue;
                }
                foreach ([$n % 7, ($n + 3) % 7] as $slot) {
                    $jadwal[] = [$hari->setTimeFromTimeString(self::SLOT[$slot]), $jenis];
                }
                $n++;
            }
        }

        // Slot yang sudah dipakai booking lain dilewati agar tidak bentrok.
        $terpakai = DB::table('booking_jadwal')->get(['id_guru', 'tgl_rencana_pertemuan'])
            ->mapWithKeys(fn ($b) => [$b->id_guru.'|'.$b->tgl_rencana_pertemuan => true])->all();

        $urutanKasus = [];
        foreach (self::KASUS as $nama => [$bobot]) {
            array_push($urutanKasus, ...array_fill(0, $bobot, $nama));
        }

        $booking = $laporan = [];
        $k = 0;
        foreach ($jadwal as [$waktu, $jenis]) {
            foreach ($guru as $g => $idGuru) {
                $s = $siswa[$k % count($siswa)];
                $nama = $urutanKasus[($k * 7 + $g) % count($urutanKasus)];
                [, $topik, $keluhan] = self::KASUS[$nama];
                $urutan = $k++;
                if (isset($terpakai[$idGuru.'|'.$waktu->toDateTimeString()])) {
                    continue;
                }

                $status = match ($jenis) {
                    'hari_ini' => $urutan % 3 === 2 ? 'ST002' : 'ST003',
                    'mendatang' => ['ST002', 'ST003', 'ST003', 'ST002', 'ST004'][intdiv($urutan, 2) % 5],
                    default => ['ST001', 'ST001', 'ST001', 'ST004', 'ST001', 'ST003', 'ST001'][$urutan % 7],
                };
                $idBooking = $this->id('BK', count($booking));
                $dibuat = min($waktu->subDays(3 + $urutan % 4)->setTime(13 + $urutan % 5, ($urutan * 11) % 60), CarbonImmutable::now()->subMinutes(5 + $urutan * 13));
                $booking[] = [
                    'id_booking' => $idBooking,
                    'id_hasil_kuesioner' => $kuesioner[$s->id_siswa] ?? null,
                    'id_siswa' => $s->id_siswa,
                    'id_guru' => $idGuru,
                    'tgl_rencana_pertemuan' => $waktu,
                    'jenis_konseling' => $nama,
                    'topik_konseling' => $topik,
                    'alasan_pengajuan' => $keluhan.' Saya ingin meminta arahan dari Guru BK.',
                    'id_status_booking' => $status,
                    'alasan_penolakan' => $status === 'ST004' ? 'Guru BK ada kegiatan lain pada jam tersebut, silakan pilih waktu lain.' : null,
                    'created_at' => $dibuat,
                ];
                unset($kuesioner[$s->id_siswa]); // satu hasil kuesioner hanya untuk satu booking

                if ($status === 'ST001') {
                    $laporan[] = [
                        'id_hasil' => $this->id('HS', count($laporan)),
                        'id_booking' => $idBooking,
                        'id_siswa' => $s->id_siswa,
                        'id_guru' => $idGuru,
                        'id_kategori' => $kategori[$nama],
                        'id_status' => 'ST001',
                        'tanggal_konseling' => $waktu->toDateString(),
                        'waktu_konseling' => $waktu->toTimeString(),
                        'topik_konseling' => $topik,
                        'pembahasan_konseling' => $keluhan.' Guru BK membantu siswa mengenali penyebabnya dan menyusun langkah perbaikan bersama.',
                        'rencana_tindak_lanjut' => ['Pemantauan dua minggu ke depan.', 'Pertemuan lanjutan bulan depan.', 'Koordinasi dengan wali kelas.'][$urutan % 3],
                        'tgl_input' => $waktu->addHours(2),
                    ];
                }
            }
        }
        foreach (array_chunk($booking, 200) as $potongan) {
            DB::table('booking_jadwal')->insert($potongan);
        }
        DB::table('laporan_konseling')->insert($laporan);
    }

    private function obrolan(array $siswa, array $guru): void
    {
        $kasus = array_values(self::KASUS);
        $room = $pesan = [];
        foreach ($siswa as $i => $s) {
            // [e-curhat, selesai]
            $daftar = [[false, true], [true, true], [false, false]];
            if ($i % 2 === 0) {
                $daftar[] = [true, false];
            }
            foreach ($daftar as $j => [$ecurhat, $selesai]) {
                $id = $this->id('RM', count($room));
                $mulai = CarbonImmutable::today()->subDays($selesai ? 12 + ($i * 3 + $j * 9) % 45 : 1 + ($i + $j) % 6)->setTime(8 + ($i + $j) % 9, ($i * 7) % 60);
                $anonim = $ecurhat && $i % 4 < 2;
                $keluhan = $kasus[($i + $j * 3) % count($kasus)][2];
                $dialog = [
                    ['Siswa', 'Selamat siang, Pak/Bu. '.$keluhan],
                    ['Guru', 'Terima kasih sudah bercerita. Sejak kapan kamu merasakannya?'],
                    ['Siswa', 'Kira-kira sudah dua minggu ini, Pak/Bu.'],
                    ['Guru', 'Baik, kita cari jalan keluarnya pelan-pelan. Coba catat dulu hal yang paling mengganggu setiap harinya, ya.'],
                    ['Siswa', $selesai ? 'Baik, terima kasih banyak. Saya merasa lebih lega.' : 'Baik, akan saya coba. Boleh saya cerita lagi besok?'],
                ];
                // Sebagian obrolan aktif sudah dibalas, sisanya menunggu balasan Guru BK.
                if (! $selesai && $i % 3 === 0) {
                    $dialog[] = ['Guru', 'Tentu boleh. Kabari saja kapan pun kamu siap.'];
                }
                $room[] = [
                    'id_obrolan' => $id, 'id_siswa' => $s->id_siswa, 'id_guru' => $guru[($i + $j) % count($guru)], 'opsi_chat' => $ecurhat,
                    'status_room' => $selesai ? 'Selesai' : 'Aktif', 'dibuat_pada' => $mulai,
                    'ditutup_pada' => $selesai ? $mulai->addHours(2) : null,
                ];
                foreach ($dialog as $n => [$pengirim, $isi]) {
                    $terakhir = $n === count($dialog) - 1;
                    $pesan[] = [
                        'id_obrolan' => $id, 'opsi_anonim' => $pengirim === 'Siswa' && $anonim, 'pengirim' => $pengirim, 'isi_pesan' => $isi,
                        'dikirim_pada' => $mulai->addMinutes($n * 9), 'is_read' => $selesai || ! $terakhir || $i % 3 === 1,
                    ];
                }
            }
        }
        DB::table('obrolan')->insert($room);
        foreach (array_chunk($pesan, 300) as $potongan) {
            DB::table('pesan_obrolan')->insert($potongan);
        }
    }

    private function aktivitasLogin(array $siswa): void
    {
        $guru = DB::table('guru_bk')->orderBy('id_guru')->get()->all();
        $baris = [];
        for ($n = 0; $n < 60; $n++) {
            $adalahGuru = $n % 5 === 2;
            $u = $adalahGuru ? $guru[intdiv($n, 5) % count($guru)] : $siswa[($n * 11 + 3) % count($siswa)];
            $masuk = now()->subMinutes(4 + $n * 17);
            $baris[] = [
                'user_id' => $adalahGuru ? $u->id_guru : $u->id_siswa,
                'user_name' => $adalahGuru ? $u->nama_guru : $u->nama_siswa,
                'role' => $adalahGuru ? 'guru_bk' : 'siswa',
                'ip_address' => '192.168.1.'.(10 + $n),
                'user_agent' => self::PENANDA_LOGIN,
                'logged_in_at' => $masuk,
                'logged_out_at' => $n % 4 === 0 ? null : $masuk->copy()->addMinutes(3),
            ];
        }
        DB::table('aktivitas_login')->insert($baris);
    }
}
