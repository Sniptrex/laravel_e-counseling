<?php

namespace App\Http\Middleware;

use App\Support\Kehadiran;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionAuth
{
    private const AKUN = [
        'admin' => ['admin', 'id_admin'],
        'guru_bk' => ['guru_bk', 'id_guru'],
        'siswa' => ['siswa', 'id_siswa'],
    ];

    public function handle(Request $request, Closure $next)
    {
        if (! session('auth_role') || ! session('auth_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Akun yang sudah dihapus admin langsung dikeluarkan.
        [$tabel, $kolom] = self::AKUN[session('auth_role')] ?? [null, null];
        if (! $tabel || ! DB::table($tabel)->where($kolom, session('auth_id'))->exists()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda sudah tidak tersedia. Silakan hubungi Administrator.');
        }

        Kehadiran::catat(session('auth_role'), (string) session('auth_id'));

        return $next($request);
    }
}
