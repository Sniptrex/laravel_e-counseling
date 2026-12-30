<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Foto profil disimpan di database karena disk container Vercel bersifat
 * sementara: file yang diunggah hilang saat container berganti.
 */
class FotoProfil
{
    private const PREFIX = 'db/';

    /** Menyimpan foto dan mengembalikan nilai untuk kolom foto_profile. */
    public static function simpan(UploadedFile $file): string
    {
        $id = (string) Str::uuid();

        DB::table('foto_profil')->insert([
            'id' => $id,
            'mime' => $file->getMimeType(),
            'isi' => base64_encode($file->get()),
        ]);

        return self::PREFIX.$id;
    }

    public static function hapus(?string $foto): void
    {
        if (! $foto) {
            return;
        }

        if (str_starts_with($foto, self::PREFIX)) {
            DB::table('foto_profil')->where('id', substr($foto, strlen(self::PREFIX)))->delete();
        } elseif (str_starts_with($foto, 'uploads/')) {
            @unlink(public_path($foto));
        } else {
            Storage::disk('public')->delete($foto);
        }
    }

    /** URL foto, atau null jika belum ada foto atau file lamanya sudah hilang. */
    public static function url(?string $foto): ?string
    {
        if (! $foto) {
            return null;
        }

        if (str_starts_with($foto, self::PREFIX)) {
            return route('profile.photo.show', substr($foto, strlen(self::PREFIX)));
        }

        // Foto lama yang masih berupa file di disk.
        $path = str_starts_with($foto, 'uploads/') ? $foto : 'storage/'.$foto;

        return is_file(public_path($path)) ? asset($path) : null;
    }
}
