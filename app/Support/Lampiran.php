<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Lampiran chat dan laporan disimpan di database, dengan alasan yang sama
 * seperti FotoProfil. Lampiran lama yang masih berupa file tetap didukung.
 */
class Lampiran
{
    private const PREFIX = 'db/';

    /** Menyimpan lampiran dan mengembalikan nilai untuk kolom lampiran. */
    public static function simpan(UploadedFile $file): string
    {
        $id = (string) Str::uuid();

        DB::table('lampiran')->insert([
            'id' => $id,
            'nama' => mb_substr($file->getClientOriginalName(), -255),
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'isi' => base64_encode($file->get()),
        ]);

        return self::PREFIX.$id;
    }

    /** @param iterable<string|null> $daftar */
    public static function hapus(iterable $daftar): void
    {
        foreach ($daftar as $lampiran) {
            if (! $lampiran) {
                continue;
            }

            if (str_starts_with($lampiran, self::PREFIX)) {
                DB::table('lampiran')->where('id', substr($lampiran, strlen(self::PREFIX)))->delete();
            } else {
                Storage::disk('public')->delete($lampiran);
            }
        }
    }

    public static function url(string $lampiran): string
    {
        return str_starts_with($lampiran, self::PREFIX)
            ? route('lampiran.show', substr($lampiran, strlen(self::PREFIX)))
            : asset('storage/'.$lampiran);
    }

    /** @return array{nama: string, isi: string}|null null jika lampiran sudah tidak ada. */
    public static function ambil(?string $lampiran): ?array
    {
        if (! $lampiran) {
            return null;
        }

        if (str_starts_with($lampiran, self::PREFIX)) {
            $baris = DB::table('lampiran')->where('id', substr($lampiran, strlen(self::PREFIX)))->first();

            return $baris ? ['nama' => $baris->nama, 'isi' => base64_decode($baris->isi)] : null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($lampiran) ? ['nama' => basename($lampiran), 'isi' => $disk->get($lampiran)] : null;
    }

    /** Hanya peserta obrolan atau Guru BK pemilik laporan yang boleh membuka lampiran. */
    public static function bolehDibuka(string $id, ?string $role, ?string $userId): bool
    {
        $kolom = ['siswa' => 'id_siswa', 'guru_bk' => 'id_guru'][$role] ?? null;
        if (! $kolom) {
            return false;
        }

        $diObrolan = DB::table('pesan_obrolan')
            ->join('obrolan', 'obrolan.id_obrolan', '=', 'pesan_obrolan.id_obrolan')
            ->where('pesan_obrolan.lampiran', self::PREFIX.$id)
            ->where('obrolan.'.$kolom, $userId)
            ->exists();

        return $diObrolan || ($role === 'guru_bk' && DB::table('laporan_konseling')
            ->where('lampiran', self::PREFIX.$id)
            ->where('id_guru', $userId)
            ->exists());
    }
}
