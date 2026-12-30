<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/** Status online pengguna: dianggap online bila membuka halaman dalam 5 menit terakhir. */
class Kehadiran
{
    private const MENIT_ONLINE = 5;

    /** Dicatat paling sering sekali semenit. Kegagalan tidak boleh mengganggu halaman. */
    public static function catat(string $role, string $id): void
    {
        if (now()->timestamp - (int) session('kehadiran_dicatat') < 60) {
            return;
        }

        rescue(function () use ($role, $id) {
            DB::table('kehadiran')->updateOrInsert(
                ['role' => $role, 'user_id' => $id],
                ['terakhir_aktif' => now()]
            );
            session(['kehadiran_dicatat' => now()->timestamp]);
        });
    }

    public static function keluar(string $role, string $id): void
    {
        // Waktu terakhir tetap disimpan, tetapi langsung dihitung offline.
        rescue(fn () => DB::table('kehadiran')->where('role', $role)->where('user_id', $id)
            ->where('terakhir_aktif', '>', now()->subMinutes(self::MENIT_ONLINE))
            ->update(['terakhir_aktif' => now()->subMinutes(self::MENIT_ONLINE)]));
    }

    /** @return array{online: bool, label: string} */
    public static function status(string $role, string $id): array
    {
        $terakhir = rescue(fn () => DB::table('kehadiran')->where('role', $role)->where('user_id', $id)->value('terakhir_aktif'));
        if (! $terakhir) {
            return ['online' => false, 'label' => 'Offline'];
        }

        $waktu = Carbon::parse($terakhir);

        return $waktu->gt(now()->subMinutes(self::MENIT_ONLINE))
            ? ['online' => true, 'label' => 'Online']
            : ['online' => false, 'label' => 'Aktif '.$waktu->locale('id')->diffForHumans()];
    }
}
