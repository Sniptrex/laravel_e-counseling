<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | AKUN DASAR
        |--------------------------------------------------------------------------
        */
        DB::table('admin')->updateOrInsert(
            ['id_admin' => 'ADM001'],
            [
                'nama_admin' => 'Admin Sistem',
                'username' => 'admin',
                'password' => Hash::make(env('SEED_PASSWORD', 'password')),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 5 DATA GURU BK
        |--------------------------------------------------------------------------
        */
        $guruNames = [
            'Guru BK',
            'Guru Contoh 2',
            'Guru Contoh 3',
            'Guru Contoh 4',
            'Guru Contoh 5',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $id = 'GR' . str_pad($i, 3, '0', STR_PAD_LEFT);
            DB::table('guru_bk')->updateOrInsert(
                ['id_guru' => $id],
                [
                    'nama_guru' => $guruNames[$i - 1],
                    'email' => $i === 1 ? 'gurubk@smpn31.sch.id' : 'guru' . $i . '.bk@smpn31.sch.id',
                    'no_hp' => '08123456' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'foto_profile' => null,
                    'password' => Hash::make(env('SEED_PASSWORD', 'password')),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA SISWA
        |--------------------------------------------------------------------------
        */
        $siswas = [
            ['SW001', 'Siswa Contoh 1', 'VIII A', 'Laki-laki', 'Tangerang', '2011-05-12'],
            ['SW002', 'Siswa Contoh 2', 'VIII B', 'Laki-laki', 'Tangerang', '2011-07-13'],
            ['SW003', 'Siswa Contoh 3', 'XI A', 'Laki-laki', 'Tangerang', '2010-04-25'],
            ['SW004', 'Siswa Contoh 4', 'IX C', 'Perempuan', 'Tangerang', '2011-09-03'],
            ['SW005', 'Siswa Contoh 5', 'VIII A', 'Laki-laki', 'Tangerang', '2011-11-21'],
            ['SW006', 'Siswa Contoh 6', 'VII A', 'Perempuan', 'Tangerang', '2012-01-18'],
            ['SW007', 'Siswa Contoh 7', 'VII B', 'Laki-laki', 'Tangerang', '2012-02-09'],
            ['SW008', 'Siswa Contoh 8', 'VIII C', 'Perempuan', 'Tangerang', '2011-08-14'],
            ['SW009', 'Siswa Contoh 9', 'IX A', 'Laki-laki', 'Tangerang', '2010-10-30'],
            ['SW010', 'Siswa Contoh 10', 'IX B', 'Perempuan', 'Tangerang', '2010-06-06'],
            ['SW011', 'Siswa Contoh 11', 'VII C', 'Laki-laki', 'Tangerang', '2012-03-11'],
            ['SW012', 'Siswa Contoh 12', 'VII D', 'Perempuan', 'Tangerang', '2012-04-22'],
            ['SW013', 'Siswa Contoh 13', 'VIII D', 'Laki-laki', 'Tangerang', '2011-12-02'],
            ['SW014', 'Siswa Contoh 14', 'VIII E', 'Perempuan', 'Tangerang', '2011-02-27'],
            ['SW015', 'Siswa Contoh 15', 'IX C', 'Laki-laki', 'Tangerang', '2010-09-09'],
            ['SW016', 'Siswa Contoh 16', 'IX D', 'Perempuan', 'Tangerang', '2010-03-19'],
            ['SW017', 'Siswa Contoh 17', 'VII E', 'Laki-laki', 'Tangerang', '2012-08-15'],
            ['SW018', 'Siswa Contoh 18', 'VIII F', 'Perempuan', 'Tangerang', '2011-01-05'],
            ['SW019', 'Siswa Contoh 19', 'IX E', 'Laki-laki', 'Tangerang', '2010-05-17'],
            ['SW020', 'Siswa Contoh 20', 'VII F', 'Perempuan', 'Tangerang', '2012-06-24'],
        ];

        foreach ($siswas as $s) {
            DB::table('siswa')->updateOrInsert(
                ['id_siswa' => $s[0]],
                [
                    'nama_siswa' => $s[1],
                    'kelas' => $s[2],
                    'jenis_kelamin' => $s[3],
                    'tempat_lahir' => $s[4],
                    'tanggal_lahir' => $s[5],
                    'foto_profile' => null,
                    'password' => Hash::make(env('SEED_PASSWORD', 'password')),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA KATEGORI KASUS
        |--------------------------------------------------------------------------
        */
        $kategoriKasus = [
            'Pribadi',
            'Sosial',
            'Belajar',
            'Karir',
            'Emosi',
            'Kedisiplinan',
            'Motivasi',
            'Keluarga',
            'Pertemanan',
            'Akademik',
            'Kebiasaan Belajar',
            'Adaptasi Sekolah',
            'Komunikasi',
            'Percaya Diri',
            'Manajemen Waktu',
            'Perundungan',
            'Kesehatan Mental',
            'Stres Ujian',
            'Konsentrasi',
            'Perilaku Siswa',
        ];

        foreach ($kategoriKasus as $index => $nama) {
            $id = 'KT' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            DB::table('kategori_kasus')->updateOrInsert(
                ['id_kategori' => $id],
                [
                    'nama_kategori' => $nama,
                    'deskripsi' => 'Kategori kasus ' . strtolower($nama) . ' pada layanan bimbingan konseling.',
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS LAPORAN: HANYA SELESAI
        |--------------------------------------------------------------------------
        */
        DB::table('status_progress')->updateOrInsert(
            ['id_status' => 'ST001'],
            ['nama_status' => 'Selesai', 'warna' => 'success']
        );
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST002'], ['nama_status' => 'Menunggu Konfirmasi', 'warna' => 'warning']);
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST003'], ['nama_status' => 'Disetujui', 'warna' => 'success']);
        DB::table('status_progress')->updateOrInsert(['id_status' => 'ST004'], ['nama_status' => 'Ditolak', 'warna' => 'danger']);

        /*
        |--------------------------------------------------------------------------
        | 20 DATA PERTANYAAN KUESIONER
        |--------------------------------------------------------------------------
        */
        $questions = [
            ['Saya merasa cemas atau khawatir berlebihan dalam menjalani aktivitas sehari-hari.', 5, 'Pribadi'],
            ['Saya kesulitan fokus saat belajar di kelas atau di rumah.', 4, 'Belajar'],
            ['Saya memiliki hubungan yang baik dengan teman-teman di sekolah.', 3, 'Sosial'],
            ['Saya mengalami kesulitan tidur atau mudah terbangun di malam hari.', 4, 'Emosi'],
            ['Saya membutuhkan arahan terkait minat dan rencana masa depan.', 5, 'Karir'],
            ['Saya merasa kurang percaya diri ketika berbicara di depan kelas.', 4, 'Percaya Diri'],
            ['Saya mudah marah ketika berdiskusi dengan teman.', 3, 'Emosi'],
            ['Saya sering menunda mengerjakan tugas sekolah.', 4, 'Manajemen Waktu'],
            ['Saya sulit beradaptasi dengan lingkungan kelas baru.', 3, 'Adaptasi Sekolah'],
            ['Saya membutuhkan bantuan mengatur jadwal belajar.', 4, 'Kebiasaan Belajar'],
            ['Saya merasa tertekan saat menghadapi ujian.', 5, 'Stres Ujian'],
            ['Saya pernah mengalami konflik dengan teman sebaya.', 4, 'Pertemanan'],
            ['Saya membutuhkan tempat bercerita tentang masalah keluarga.', 5, 'Keluarga'],
            ['Saya kesulitan memahami beberapa materi pelajaran.', 4, 'Akademik'],
            ['Saya sering merasa tidak termotivasi untuk belajar.', 4, 'Motivasi'],
            ['Saya membutuhkan arahan dalam memilih kegiatan ekstrakurikuler.', 3, 'Karir'],
            ['Saya merasa tidak nyaman karena ejekan teman.', 5, 'Perundungan'],
            ['Saya ingin belajar cara berkomunikasi yang lebih baik.', 3, 'Komunikasi'],
            ['Saya sulit mengatur emosi ketika mendapat kritik.', 4, 'Kesehatan Mental'],
            ['Saya pernah melanggar aturan sekolah dan ingin memperbaiki diri.', 3, 'Kedisiplinan'],
        ];

        foreach ($questions as $i => $q) {
            $id = 'Q' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            DB::table('data_kuesioner')->updateOrInsert(
                ['id_kuesioner' => $id],
                [
                    'pertanyaan' => $q[0],
                    'bobot' => $q[1],
                    'kategori' => $q[2],
                    'aktif' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA ISI KUESIONER
        |--------------------------------------------------------------------------
        */
        $catatanKuesioner = [
            'Sering cemas saat presentasi.',
            'Kesulitan fokus belajar.',
            'Cemas menghadapi ujian.',
            'Konflik dengan teman sebaya.',
            'Membutuhkan arahan karir.',
            'Kurang percaya diri.',
            'Mudah marah saat diskusi.',
            'Kesulitan pada nilai akademik.',
            'Ingin konsultasi anonim.',
            'Sudah membaik setelah bimbingan.',
            'Sulit memahami materi IPA.',
            'Butuh bantuan adaptasi sekolah.',
            'Cemas dengan nilai rapor.',
            'Ingin meningkatkan motivasi belajar.',
            'Sering gugup saat presentasi.',
            'Butuh tempat bercerita.',
            'Sulit mengerjakan tugas kelompok.',
            'Ingin membahas rencana belajar.',
            'Membutuhkan arahan komunikasi.',
            'Ingin memperbaiki kedisiplinan.',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $id = 'KQ' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $siswaId = 'SW' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $totalSkor = 0;
            foreach ($questions as $questionIndex => $question) {
                $totalSkor += ((($i + $questionIndex) % 5) + 1) * $question[1];
            }

            DB::table('hasil_kuesioner')->updateOrInsert(
                ['id_hasil_kuesioner' => $id],
                [
                    'id_siswa' => $siswaId,
                    'skor_jawaban' => $totalSkor,
                    'catatan_tambahan' => $catatanKuesioner[$i - 1],
                ]
            );

            DB::table('detail_hasil_kuesioner')->where('id_hasil_kuesioner', $id)->delete();
            foreach ($questions as $questionIndex => $question) {
                $answer = (($i + $questionIndex) % 5) + 1;
                DB::table('detail_hasil_kuesioner')->insert([
                    'id_hasil_kuesioner' => $id,
                    'id_kuesioner' => 'Q' . str_pad($questionIndex + 1, 3, '0', STR_PAD_LEFT),
                    'jawaban' => (string) $answer,
                    'skor' => $answer * $question[1],
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA BOOKING JADWAL
        |--------------------------------------------------------------------------
        */
        $bookingStatuses = [
            'Disetujui', 'Disetujui', 'Pending', 'Disetujui', 'Ditolak',
            'Disetujui', 'Disetujui', 'Disetujui', 'Disetujui', 'Disetujui',
            'Disetujui', 'Disetujui', 'Pending', 'Ditolak', 'Disetujui',
            'Disetujui', 'Pending', 'Ditolak', 'Disetujui', 'Ditolak',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $id = 'BK' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $siswaId = 'SW' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $guruId = 'GR' . str_pad((($i - 1) % 5) + 1, 3, '0', STR_PAD_LEFT);
            $kuesionerId = 'KQ' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $kategoriNama = $kategoriKasus[($i - 1) % count($kategoriKasus)];
            $status = $bookingStatuses[$i - 1];
            $date = now()->setDate(2026, 7, min(27, 7 + $i))->setTime(8 + ($i % 7), ($i % 2) * 30, 0);

            DB::table('booking_jadwal')->updateOrInsert(
                ['id_booking' => $id],
                [
                    'id_hasil_kuesioner' => $kuesionerId,
                    'id_siswa' => $siswaId,
                    'id_guru' => $guruId,
                    'tgl_rencana_pertemuan' => $date,
                    'jenis_konseling' => $kategoriNama,
                    'topik_konseling' => 'Topik Konseling ' . $i . ' - ' . $kategoriNama,
                    'alasan_pengajuan' => 'Saya ingin berkonsultasi mengenai ' . strtolower($kategoriNama) . ' agar mendapatkan arahan dari Guru BK.',
                    'id_status_booking' => match ($status) {
                        'Disetujui' => 'ST003',
                        'Ditolak' => 'ST004',
                        default => 'ST002',
                    },
                    'alasan_penolakan' => $status === 'Ditolak' ? 'Jadwal belum dapat disetujui, silakan ajukan ulang pada slot waktu lain.' : null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA CHAT ROOM DAN 20 DATA PESAN SISWA
        |--------------------------------------------------------------------------
        */
        $roomIds = [];
        for ($i = 1; $i <= 20; $i++) {
            $id = 'RM' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $roomIds[] = $id;
            $siswaId = 'SW' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $guruId = 'GR' . str_pad((($i - 1) % 5) + 1, 3, '0', STR_PAD_LEFT);

            DB::table('obrolan')->updateOrInsert(
                ['id_obrolan' => $id],
                [
                    'id_siswa' => $siswaId,
                    'id_guru' => $guruId,
                    'opsi_chat' => $i % 2 === 0,
                    'status_room' => $i % 5 === 0 ? 'Selesai' : 'Aktif',
                    'dibuat_pada' => now()->subDays(20 - $i),
                    'ditutup_pada' => $i % 5 === 0 ? now()->subDays(20 - $i)->addHours(1) : null,
                ]
            );
        }

        DB::table('pesan_obrolan')->whereIn('id_obrolan', $roomIds)->delete();

        for ($i = 1; $i <= 20; $i++) {
            $roomId = 'RM' . str_pad($i, 3, '0', STR_PAD_LEFT);

            DB::table('pesan_obrolan')->insert([
                'id_obrolan' => $roomId,
                'opsi_anonim' => $i % 2 === 0,
                'pengirim' => 'Siswa',
                'isi_pesan' => 'Pesan dummy siswa ke-' . $i . ' untuk layanan ' . ($i % 2 === 0 ? 'E-Curhat' : 'Konseling Chat') . '.',
                'dikirim_pada' => now()->subDays(20 - $i),
                'is_read' => false,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 20 DATA HASIL KONSELING
        |--------------------------------------------------------------------------
        | BK001-BK010 dipakai sebagai hasil dari booking.
        | HS011-HS020 adalah hasil input manual agar daftar hasil tetap 20
        | tanpa membuat semua booking hilang dari dropdown input konseling.
        */
        for ($i = 1; $i <= 20; $i++) {
            $id = 'HS' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $siswaId = 'SW' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $guruId = 'GR' . str_pad((($i - 1) % 5) + 1, 3, '0', STR_PAD_LEFT);
            $kategoriId = 'KT' . str_pad((($i - 1) % 5) + 1, 3, '0', STR_PAD_LEFT);
            $statusId = 'ST001';

            DB::table('laporan_konseling')->updateOrInsert(
                ['id_hasil' => $id],
                [
                    'id_obrolan' => null,
                    'id_booking' => $i <= 10 ? 'BK' . str_pad($i, 3, '0', STR_PAD_LEFT) : null,
                    'id_siswa' => $siswaId,
                    'id_guru' => $guruId,
                    'id_kategori' => $kategoriId,
                    'id_status' => $statusId,
                    'tanggal_konseling' => now()->setDate(2026, 7, min(27, 7 + $i))->toDateString(),
                    'topik_konseling' => 'Topik Konseling ' . $i,
                    'topik_konseling' => 'Pembahasan konseling dummy ke-' . $i . ' yang berisi keluhan siswa.',
                    'pembahasan_konseling' => 'Guru BK memberikan arahan, dukungan, dan strategi penyelesaian masalah.',
                    'rencana_tindak_lanjut' => 'Melakukan pemantauan lanjutan pada pertemuan berikutnya.',
                    'lampiran' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN SEMUA USER DUMMY BELUM MEMAKAI FOTO PROFIL
        |--------------------------------------------------------------------------
        */
        DB::table('siswa')->whereIn('id_siswa', array_column($siswas, 0))->update(['foto_profile' => null]);
        DB::table('guru_bk')->whereIn('id_guru', array_map(fn ($i) => 'GR' . str_pad($i, 3, '0', STR_PAD_LEFT), range(1, 5)))->update(['foto_profile' => null]);

        // Pastikan data Guru BK dummy hanya 5 akun utama.
        DB::table('guru_bk')
            ->whereNotIn('id_guru', array_map(fn ($i) => 'GR' . str_pad($i, 3, '0', STR_PAD_LEFT), range(1, 5)))
            ->delete();
    }
}
