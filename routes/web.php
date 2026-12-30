<?php
use App\Support\FotoProfil;
use App\Support\Kehadiran;
use App\Support\Lampiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/lupa-password', function (Request $request) {
    // Setelah pengguna diarahkan ke bantuan password, hitungan percobaan
    // direset agar dapat mencoba kembali setelah memperoleh bantuan admin.
    $request->session()->forget('login_attempts');
    return view('auth.password_help');
})->name('password.help');



Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest.session')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');

    Route::post('/login', function (Request $r) {
        $d = $r->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $input = trim($d['login']);
        $role = null;
        $id = null;
        $name = null;
        $u = null;

        // Admin login memakai username atau ID admin.
        $admin = DB::table('admin')
            ->where('username', $input)
            ->orWhere('id_admin', $input)
            ->first();

        if ($admin && Hash::check($d['password'], $admin->password)) {
            $u = $admin;
            $role = 'admin';
            $id = $admin->id_admin;
            $name = $admin->nama_admin;
        }

        // Guru BK login memakai email atau ID guru yang dibuat admin di Data User.
        if (! $u) {
            $guru = DB::table('guru_bk')
                ->where('email', $input)
                ->orWhere('id_guru', $input)
                ->first();

            if ($guru && Hash::check($d['password'], $guru->password)) {
                $u = $guru;
                $role = 'guru_bk';
                $id = $guru->id_guru;
                $name = $guru->nama_guru;
            }
        }

        // Siswa login memakai ID siswa/NISN yang dibuat admin di Data User.
        if (! $u) {
            $siswa = DB::table('siswa')
                ->where('id_siswa', $input)
                ->first();

            if ($siswa && Hash::check($d['password'], $siswa->password)) {
                $u = $siswa;
                $role = 'siswa';
                $id = $siswa->id_siswa;
                $name = $siswa->nama_siswa;
            }
        }

        if (! $u) {
            $attempts = (int) $r->session()->get('login_attempts', 0) + 1;
            $r->session()->put('login_attempts', $attempts);

            if ($attempts >= 5) {
                return redirect()->route('password.help')->with(
                    'warning',
                    'Anda telah 5 kali salah memasukkan ID atau password. Silakan ikuti petunjuk lupa password dan hubungi Administrator.'
                );
            }

            $remaining = 5 - $attempts;
            return back()->withErrors([
                'login' => 'ID atau password salah. Sisa percobaan login: '.$remaining.' kali.'
            ])->withInput();
        }

        $r->session()->forget('login_attempts');
        $r->session()->regenerate();

        $loginActivityId = DB::table('aktivitas_login')->insertGetId([
            'user_id' => $id,
            'user_name' => $name,
            'role' => $role,
            'ip_address' => $r->ip(),
            'user_agent' => $r->userAgent(),
            'logged_in_at' => now(),
        ]);

        session([
            'auth_role' => $role,
            'auth_id' => $id,
            'auth_name' => $name,
            'login_activity_id' => $loginActivityId,
        ]);

        return redirect()->route('dashboard')->with('success', 'Login berhasil sebagai ' . ($role === 'guru_bk' ? 'Guru BK' : ($role === 'siswa' ? 'Siswa' : 'Admin')) . '.');
    })->name('login.process');
});

Route::middleware('session.auth')->group(function () {
    Route::post('/logout', function (Request $r) {
        if (session('login_activity_id')) {
            DB::table('aktivitas_login')
                ->where('id', session('login_activity_id'))
                ->whereNull('logged_out_at')
                ->update(['logged_out_at' => now()]);
        }

        Kehadiran::keluar(auth_role(), (string) auth_id());

        session()->flush();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    })->name('logout');

    Route::get('/profil', function () {
        $role = auth_role();

        if ($role === 'guru_bk') {
            $user = DB::table('guru_bk')->where('id_guru', auth_id())->first();
        } elseif ($role === 'siswa') {
            $user = DB::table('siswa')->where('id_siswa', auth_id())->first();
        } else {
            $user = DB::table('admin')->where('id_admin', auth_id())->first();
        }

        return view('profile.edit', compact('role', 'user'));
    })->name('profile.edit');

    Route::post('/profil', function (Request $r) {
        $role = auth_role();

        $r->validate([
            'foto_profile' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (! in_array($role, ['guru_bk', 'siswa'])) {
            return back()->with('error', 'Profil admin hanya dapat dilihat.');
        }

        $table = $role === 'guru_bk' ? 'guru_bk' : 'siswa';
        $idColumn = $role === 'guru_bk' ? 'id_guru' : 'id_siswa';

        $currentPhoto = DB::table($table)->where($idColumn, auth_id())->value('foto_profile');

        $newPhoto = FotoProfil::simpan($r->file('foto_profile'));

        DB::table($table)->where($idColumn, auth_id())->update([
            'foto_profile' => $newPhoto,
        ]);

        session([
            'auth_photo' => $newPhoto,
            'auth_photo_version' => now()->timestamp,
        ]);

        FotoProfil::hapus($currentPhoto);

        return redirect()->route('dashboard')->with('success', 'Foto profil berhasil diperbarui.');
    })->name('profile.update');

    Route::get('/foto-profil/{id}', function ($id) {
        $foto = DB::table('foto_profil')->where('id', $id)->first();
        abort_if(! $foto, 404);

        return response(base64_decode($foto->isi), 200, [
            'Content-Type' => $foto->mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=31536000, immutable',
        ]);
    })->name('profile.photo.show');

    Route::get('/lampiran/{id}', function ($id) {
        abort_unless(Lampiran::bolehDibuka($id, auth_role(), auth_id()), 404);
        $lampiran = DB::table('lampiran')->where('id', $id)->first();
        abort_if(! $lampiran, 404);

        // Selain gambar dan PDF selalu diunduh, tidak dirender browser.
        $tampil = in_array($lampiran->mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'], true);

        return response()->streamDownload(fn () => print(base64_decode($lampiran->isi)), $lampiran->nama, [
            'Content-Type' => $tampil ? $lampiran->mime : 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ], $tampil ? 'inline' : 'attachment');
    })->whereUuid('id')->name('lampiran.show');

    Route::delete('/profil/foto', function () {
        $role = auth_role();

        if (! in_array($role, ['guru_bk', 'siswa'])) {
            return back()->with('error', 'Foto profil admin tidak dapat dihapus.');
        }

        $table = $role === 'guru_bk' ? 'guru_bk' : 'siswa';
        $idColumn = $role === 'guru_bk' ? 'id_guru' : 'id_siswa';
        $currentPhoto = DB::table($table)->where($idColumn, auth_id())->value('foto_profile');

        if (! $currentPhoto) {
            return redirect()->route('dashboard')->with('error', 'Foto profil belum tersedia.');
        }

        DB::table($table)->where($idColumn, auth_id())->update([
            'foto_profile' => null,
        ]);

        FotoProfil::hapus($currentPhoto);

        session()->forget('auth_photo');
        session(['auth_photo_version' => now()->timestamp]);

        return redirect()->route('dashboard')->with('success', 'Foto profil berhasil dihapus.');
    })->name('profile.photo.destroy');


    Route::get('/dashboard', function () {
        $role = auth_role();

        if ($role === 'admin') {
            $stats = [
                'siswa' => DB::table('siswa')->count(),
                'guru' => DB::table('guru_bk')->count(),
                'admin' => DB::table('admin')->count(),
            ];
            $recentSiswa = DB::table('siswa')->latest('created_at')->orderBy('nama_siswa')->limit(5)->get();
            $recentGuru = DB::table('guru_bk')->latest('created_at')->orderBy('nama_guru')->limit(5)->get();
            $loginActivities = DB::table('aktivitas_login')
                ->latest('logged_in_at')
                ->orderBy('user_name')
                ->paginate(10, ['*'], 'aktivitas');

            $lupaSiswa = DB::table('siswa')
                ->latest('created_at')
                ->orderBy('nama_siswa')
                ->limit(2)
                ->get()
                ->map(function ($s) {
                    return (object) [
                        'id_login' => $s->id_siswa,
                        'nama' => $s->nama_siswa,
                        'role' => 'Siswa',
                        'tanggal' => 'Senin, 27 Mei 2026',
                    ];
                });

            $lupaGuru = DB::table('guru_bk')
                ->latest('created_at')
                ->orderBy('nama_guru')
                ->limit(1)
                ->get()
                ->map(function ($g) {
                    return (object) [
                        'id_login' => $g->id_guru,
                        'nama' => $g->nama_guru,
                        'role' => 'Guru BK',
                        'tanggal' => 'Senin, 27 Mei 2026',
                    ];
                });

            $lupaAkun = $lupaSiswa->merge($lupaGuru)->values();

            return view('dashboard', compact('role', 'stats', 'recentSiswa', 'recentGuru', 'lupaAkun', 'loginActivities'));
        }

        if ($role === 'guru_bk') {
            $stats = [
                'siswa' => DB::table('siswa')->count(),
                'kuesioner' => DB::table('hasil_kuesioner')->count(),
                'jadwal_disetujui' => DB::table('booking_jadwal')->where('id_guru', auth_id())->where('id_status_booking', 'ST003')->count(),
                'menunggu' => DB::table('booking_jadwal')->where('id_guru', auth_id())->where('id_status_booking', 'ST002')->count(),
                'chat_aktif' => DB::table('obrolan')->where('id_guru', auth_id())->where('status_room', 'Aktif')->count(),
                'laporan' => DB::table('laporan_konseling')->where('id_guru', auth_id())->count(),
            ];
            $booking = DB::table('booking_jadwal')
                ->join('siswa', 'siswa.id_siswa', '=', 'booking_jadwal.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                ->select('booking_jadwal.*', 'siswa.nama_siswa', 'guru_bk.nama_guru', 'status_booking_master.nama_status as status_booking', 'status_booking_master.warna as warna_status_booking')
                ->where('booking_jadwal.id_guru', auth_id())
                ->whereDate('booking_jadwal.tgl_rencana_pertemuan', today())
                ->whereIn('booking_jadwal.id_status_booking', ['ST002', 'ST003'])
                ->orderBy('booking_jadwal.tgl_rencana_pertemuan')
                ->orderBy('siswa.nama_siswa')
                ->get();

            $bookingTerbaru = DB::table('booking_jadwal')
                ->join('siswa', 'siswa.id_siswa', '=', 'booking_jadwal.id_siswa')
                ->join('status_progress', 'status_progress.id_status', '=', 'booking_jadwal.id_status_booking')
                ->select('booking_jadwal.id_booking', 'booking_jadwal.tgl_rencana_pertemuan', 'booking_jadwal.jenis_konseling', 'siswa.nama_siswa', 'siswa.kelas', 'status_progress.nama_status', 'status_progress.warna')
                ->where('booking_jadwal.id_guru', auth_id())
                ->orderByDesc('booking_jadwal.created_at')
                ->orderByDesc('booking_jadwal.tgl_rencana_pertemuan')
                ->limit(6)
                ->get();

            $kategoriStats = DB::table('laporan_konseling')
                ->leftJoin('kategori_kasus', 'kategori_kasus.id_kategori', '=', 'laporan_konseling.id_kategori')
                ->select('kategori_kasus.nama_kategori', DB::raw('COUNT(*) as total'))
                ->where('laporan_konseling.id_guru', auth_id())
                ->groupBy('kategori_kasus.nama_kategori')
                ->orderByDesc('total')
                ->get();

            $kategoriMax = max(1, (int) $kategoriStats->max('total'));
            $chatStatus = [
                'konseling' => DB::table('obrolan')
                    ->where('id_guru', auth_id())
                    ->where('opsi_chat', false)
                    ->where('status_room', 'Aktif')
                    ->count(),
                'ecurhat' => DB::table('obrolan')
                    ->where('id_guru', auth_id())
                    ->where('opsi_chat', true)
                    ->where('status_room', 'Aktif')
                    ->count(),
            ];

            $jumlahPerTingkat = ['VII' => 0, 'VIII' => 0, 'IX' => 0];
            DB::table('siswa')->pluck('kelas')->each(function ($kelas) use (&$jumlahPerTingkat) {
                $kelas = strtoupper(trim((string) $kelas));
                if (preg_match('/^(VIII|VII|IX)(?:\s|[-.]|$)/', $kelas, $match)) {
                    $jumlahPerTingkat[$match[1]]++;
                }
            });

            $totalSiswaTerklasifikasi = array_sum($jumlahPerTingkat);
            $siswaDistribution = collect($jumlahPerTingkat)->map(function ($jumlah) use ($totalSiswaTerklasifikasi) {
                return [
                    'jumlah' => $jumlah,
                    'persen' => $totalSiswaTerklasifikasi > 0
                        ? round(($jumlah / $totalSiswaTerklasifikasi) * 100, 1)
                        : 0,
                ];
            })->all();

            return view('dashboard', compact('role', 'stats', 'booking', 'bookingTerbaru', 'kategoriStats', 'kategoriMax', 'chatStatus', 'siswaDistribution', 'totalSiswaTerklasifikasi'));
        }

        $terakhirIsiKuesioner = DB::table('hasil_kuesioner')->where('id_siswa', auth_id())->max('created_at');
        $stats = [
            'booking' => DB::table('booking_jadwal')->where('id_siswa', auth_id())->whereIn('id_status_booking', ['ST002', 'ST003'])->count(),
            // Aturannya sama dengan notifikasi "Kuesioner Baru" di layouts/app.blade.php.
            'kuesioner_baru' => DB::table('data_kuesioner')
                ->where('aktif', true)
                ->when($terakhirIsiKuesioner, fn ($q) => $q->where('created_at', '>', $terakhirIsiKuesioner))
                ->count(),
            'chat' => DB::table('obrolan')->where('id_siswa', auth_id())->count(),
            'chat_aktif' => DB::table('obrolan')->where('id_siswa', auth_id())->where('status_room', 'Aktif')->count(),
        ];

        $booking = DB::table('booking_jadwal')
            ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
            ->where('id_siswa', auth_id())
            ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
            ->select('booking_jadwal.*', 'guru_bk.nama_guru', 'status_booking_master.nama_status as status_booking', 'status_booking_master.warna as warna_status_booking')
            ->latest('created_at')
            ->orderBy('guru_bk.nama_guru')
            ->limit(5)
            ->get();

        return view('dashboard', compact('role', 'stats', 'booking'));
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - hanya sesuai revisi aktor: Dashboard dan Kelola Data User
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/data-user', function (Request $r) {
            $tab = $r->tab ?: 'siswa';
            $q = $r->q;

            $siswas = DB::table('siswa')
                ->when($q && $tab === 'siswa', fn($x) => $x->where('nama_siswa', 'like', "%$q%")->orWhere('id_siswa', 'like', "%$q%")->orWhere('kelas', 'like', "%$q%"))
                ->orderBy('id_siswa')
                ->paginate(10, ['*'], 'sp')
                ->withQueryString();

            $gurus = DB::table('guru_bk')
                ->when($q && $tab === 'guru', fn($x) => $x->where('nama_guru', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('id_guru', 'like', "%$q%"))
                ->orderBy('id_guru')
                ->paginate(10, ['*'], 'gp')
                ->withQueryString();

            return view('admin.users', compact('tab', 'q', 'siswas', 'gurus'));
        })->name('users');


        Route::get('/data-user/create', function (Request $r) {
            $role = $r->role === 'guru' ? 'guru' : 'siswa';
            return view('admin.user_form', compact('role'));
        })->name('users.create');

        Route::post('/data-user', function (Request $r) {
            if ($r->role === 'guru') {
                $r->merge([
                    'id_guru' => trim((string) $r->id_guru),
                    'nama_guru' => trim((string) $r->nama_guru),
                    'email' => mb_strtolower(trim((string) $r->email)),
                    'no_hp' => trim((string) $r->no_hp),
                ]);

                $d = $r->validate([
                    'id_guru' => 'nullable|string|max:20|unique:guru_bk,id_guru',
                    'nama_guru' => 'required|string|max:100',
                    'email' => 'required|email|max:50|unique:guru_bk,email',
                    'no_hp' => 'required|string|max:15',
                    'password' => 'required|min:6|confirmed',
                    'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                ], [
                    'id_guru.unique' => 'Gagal menambahkan data. ID Guru/NIP sudah digunakan.',
                    'email.unique' => 'Gagal menambahkan data. Email sudah digunakan.',
                ]);

                $guruSudahAda = DB::table('guru_bk')
                    ->whereRaw('LOWER(TRIM(nama_guru)) = ?', [mb_strtolower($d['nama_guru'])])
                    ->where('no_hp', $d['no_hp'])
                    ->exists();

                if ($guruSudahAda) {
                    return back()->withInput()->with('error', 'Gagal menambahkan data. Data Guru BK yang sama sudah ada.');
                }

                $idGuru = $d['id_guru'] ?: make_id('GR', 'guru_bk', 'id_guru');

                DB::table('guru_bk')->insert([
                    'id_guru' => $idGuru,
                    'nama_guru' => $d['nama_guru'],
                    'email' => $d['email'],
                    'no_hp' => $d['no_hp'],
                    'password' => Hash::make($d['password']),
                    'foto_profile' => $r->hasFile('foto_profile') ? FotoProfil::simpan($r->file('foto_profile')) : null,
                    'created_at' => now(),
                ]);

                return redirect()->route('admin.users', ['tab' => 'guru'])->with('success', 'Data Guru BK berhasil ditambahkan. Akun langsung bisa login memakai email '.$d['email'].' atau ID '.$idGuru.'.');
            }

            $r->merge([
                'id_siswa' => trim((string) $r->id_siswa),
                'nama_siswa' => trim((string) $r->nama_siswa),
            ]);

            $d = $r->validate([
                'id_siswa' => 'nullable|string|max:20|unique:siswa,id_siswa',
                'nama_siswa' => 'required|string|max:100|unique:siswa,nama_siswa',
                'kelas' => 'required',
                'jenis_kelamin' => 'required',
                'tempat_lahir' => 'nullable|string|max:50',
                'tanggal_lahir' => 'nullable|date',
                'password' => 'required|min:6|confirmed',
                'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ], [
                'id_siswa.unique' => 'Gagal menambahkan data. ID Siswa/NISN sudah digunakan.',
                'nama_siswa.unique' => 'Gagal menambahkan data. Nama siswa sudah digunakan.',
            ]);

            $namaSiswaSudahAda = DB::table('siswa')
                ->whereRaw('LOWER(TRIM(nama_siswa)) = ?', [mb_strtolower($d['nama_siswa'])])
                ->exists();

            if ($namaSiswaSudahAda) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal menambahkan data. Nama siswa sudah digunakan oleh siswa lain.');
            }

            $idSiswa = $d['id_siswa'] ?: make_id('SW', 'siswa', 'id_siswa');

            DB::table('siswa')->insert([
                'id_siswa' => $idSiswa,
                'nama_siswa' => $d['nama_siswa'],
                'kelas' => $d['kelas'],
                'jenis_kelamin' => $d['jenis_kelamin'],
                'tempat_lahir' => $d['tempat_lahir'] ?? null,
                'tanggal_lahir' => $d['tanggal_lahir'] ?? null,
                'password' => Hash::make($d['password']),
                'foto_profile' => $r->hasFile('foto_profile') ? FotoProfil::simpan($r->file('foto_profile')) : null,
                'created_at' => now(),
            ]);

            return redirect()->route('admin.users', ['tab' => 'siswa'])->with('success', 'Data siswa berhasil ditambahkan. Akun langsung bisa login memakai ID/NISN '.$idSiswa.'.');
        })->name('users.store');


        Route::get('/data-user/{role}/{id}/edit', function ($role, $id) {
            if ($role === 'guru') {
                $user = DB::table('guru_bk')->where('id_guru', $id)->first();
                abort_if(! $user, 404);
            } else {
                $role = 'siswa';
                $user = DB::table('siswa')->where('id_siswa', $id)->first();
                abort_if(! $user, 404);
            }

            return view('admin.user_edit', compact('role', 'user'));
        })->name('users.edit');

        Route::put('/data-user/{role}/{id}', function (Request $r, $role, $id) {
            if ($role === 'guru') {
                $r->merge([
                    'nama_guru' => trim((string) $r->nama_guru),
                    'email' => mb_strtolower(trim((string) $r->email)),
                    'no_hp' => trim((string) $r->no_hp),
                ]);

                $d = $r->validate([
                    'nama_guru' => 'required|string|max:100',
                    'email' => 'required|email|max:50|unique:guru_bk,email,'.$id.',id_guru',
                    'no_hp' => 'required|string|max:15',
                    'password' => 'nullable|min:6',
                    'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                ], [
                    'required' => 'Data harus di isi',
                    'email' => 'Format email tidak valid',
                    'min' => 'Password minimal 6 karakter',
                    'image' => 'File harus berupa gambar',
                    'email.unique' => 'Gagal memperbarui data. Email sudah digunakan oleh Guru BK lain.',
                ]);

                $dataSudahAda = DB::table('guru_bk')
                    ->where('id_guru', '!=', $id)
                    ->whereRaw('LOWER(TRIM(nama_guru)) = ?', [mb_strtolower($d['nama_guru'])])
                    ->where('no_hp', $d['no_hp'])
                    ->exists();

                if ($dataSudahAda) {
                    return back()
                        ->withInput()
                        ->with('error', 'Gagal memperbarui data. Data Guru BK sudah ada.');
                }

                $update = [
                    'nama_guru' => $d['nama_guru'],
                    'email' => $d['email'],
                    'no_hp' => $d['no_hp'],
                ];
                if ($r->filled('password')) $update['password'] = Hash::make($d['password']);
                if ($r->hasFile('foto_profile')) $update['foto_profile'] = FotoProfil::simpan($r->file('foto_profile'));

                try {
                    $fotoLama = DB::table('guru_bk')->where('id_guru', $id)->value('foto_profile');
                    DB::table('guru_bk')->where('id_guru', $id)->update($update);
                    if (isset($update['foto_profile'])) FotoProfil::hapus($fotoLama);
                } catch (\Throwable $e) {
                    return back()
                        ->withInput()
                        ->with('error', 'Gagal memperbarui data. Silakan coba lagi.');
                }

                return redirect()->route('admin.users', ['tab' => 'guru'])->with('success', 'Data Guru BK berhasil diperbarui.');
            }

            $role = 'siswa';
            $r->merge([
                'nama_siswa' => trim((string) $r->nama_siswa),
            ]);

            $d = $r->validate([
                'nama_siswa' => 'required|string|max:100|unique:siswa,nama_siswa,'.$id.',id_siswa',
                'kelas' => 'required',
                'jenis_kelamin' => 'required',
                'tempat_lahir' => 'nullable|string|max:50',
                'tanggal_lahir' => 'nullable|date',
                'password' => 'nullable|min:6',
                'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ], [
                'required' => 'Data harus di isi',
                'date' => 'Format tanggal tidak valid',
                'min' => 'Password minimal 6 karakter',
                'image' => 'File harus berupa gambar',
                'nama_siswa.unique' => 'Nama siswa sudah digunakan oleh siswa lain.',
            ]);

            $dataSudahAda = DB::table('siswa')
                ->where('id_siswa', '!=', $id)
                ->whereRaw('LOWER(TRIM(nama_siswa)) = ?', [mb_strtolower($d['nama_siswa'])])
                ->exists();

            if ($dataSudahAda) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal memperbarui data. Data siswa sudah ada.');
            }

            $update = [
                'nama_siswa' => $d['nama_siswa'],
                'kelas' => $d['kelas'],
                'jenis_kelamin' => $d['jenis_kelamin'],
                'tempat_lahir' => $d['tempat_lahir'] ?? null,
                'tanggal_lahir' => $d['tanggal_lahir'] ?? null,
            ];
            if ($r->filled('password')) $update['password'] = Hash::make($d['password']);
            if ($r->hasFile('foto_profile')) $update['foto_profile'] = FotoProfil::simpan($r->file('foto_profile'));

            try {
                $fotoLama = DB::table('siswa')->where('id_siswa', $id)->value('foto_profile');
                DB::table('siswa')->where('id_siswa', $id)->update($update);
                if (isset($update['foto_profile'])) FotoProfil::hapus($fotoLama);
            } catch (\Throwable $e) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal memperbarui data. Silakan coba lagi.');
            }

            return redirect()->route('admin.users', ['tab' => 'siswa'])->with('success', 'Data siswa berhasil diperbarui.');
        })->name('users.update');

        Route::delete('/data-user/{role}/{id}', function ($role, $id) {
            $user = DB::table($role === 'guru' ? 'guru_bk' : 'siswa')->where($role === 'guru' ? 'id_guru' : 'id_siswa', $id);
            $foto = $user->value('foto_profile');
            // Obrolan dan laporan ikut terhapus (cascade), jadi catat lampirannya lebih dulu.
            $kolom = $role === 'guru' ? 'id_guru' : 'id_siswa';
            $lampiran = DB::table('pesan_obrolan')
                ->join('obrolan', 'obrolan.id_obrolan', '=', 'pesan_obrolan.id_obrolan')
                ->where('obrolan.'.$kolom, $id)
                ->pluck('pesan_obrolan.lampiran')
                ->merge(DB::table('laporan_konseling')->where($kolom, $id)->pluck('lampiran'));
            $user->delete();
            FotoProfil::hapus($foto);
            Lampiran::hapus($lampiran);
            return back()->with('success', 'Data user berhasil dihapus.');
        })->name('users.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | GURU BK - sesuai use case Guru BK
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:guru_bk')->group(function () {
        Route::get('/jadwal-pertemuan', function (Request $r) {
            $status = $r->status ?: 'ST002';

            $items = DB::table('booking_jadwal')
                ->join('siswa', 'siswa.id_siswa', '=', 'booking_jadwal.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                ->leftJoin('hasil_kuesioner', 'hasil_kuesioner.id_hasil_kuesioner', '=', 'booking_jadwal.id_hasil_kuesioner')
                ->select(
                    'booking_jadwal.*',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'siswa.jenis_kelamin',
                    'siswa.tanggal_lahir',
                    'siswa.tempat_lahir',
                    'guru_bk.nama_guru',
                    'hasil_kuesioner.skor_jawaban',
                    'hasil_kuesioner.catatan_tambahan'
                    ,'status_booking_master.nama_status as status_booking'
                    ,'status_booking_master.warna as warna_status_booking'
                )
                ->where('booking_jadwal.id_guru', auth_id())
                ->when($status, fn($q) => $q->where('booking_jadwal.id_status_booking', $status))
                ->latest('booking_jadwal.created_at')
                ->orderBy('siswa.nama_siswa')
                ->paginate(10)
                ->withQueryString();

            return view('jadwal.validasi', compact('items', 'status'));
        })->name('jadwal.validasi');

        Route::get('/jadwal-pertemuan/{id}/detail', function ($id) {
            $booking = DB::table('booking_jadwal')
                ->join('siswa', 'siswa.id_siswa', '=', 'booking_jadwal.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                ->leftJoin('hasil_kuesioner', 'hasil_kuesioner.id_hasil_kuesioner', '=', 'booking_jadwal.id_hasil_kuesioner')
                ->select(
                    'booking_jadwal.*',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'siswa.jenis_kelamin',
                    'siswa.tempat_lahir',
                    'siswa.tanggal_lahir',
                    'guru_bk.nama_guru',
                    'hasil_kuesioner.skor_jawaban',
                    'hasil_kuesioner.catatan_tambahan'
                    ,'status_booking_master.nama_status as status_booking'
                    ,'status_booking_master.warna as warna_status_booking'
                )
                ->where('booking_jadwal.id_guru', auth_id())
                ->where('booking_jadwal.id_booking', $id)
                ->first();

            abort_if(! $booking, 404);

            return view('jadwal.detail', compact('booking'));
        })->name('jadwal.detail');

        Route::patch('/jadwal-pertemuan/{id}', function (Request $r, $id) {
            $d = $r->validate([
                'id_status_booking' => 'required|exists:status_progress,id_status|in:ST001,ST003,ST004',
                'alasan_penolakan' => 'nullable|required_if:id_status_booking,ST004|string|max:1000',
            ], [
                'alasan_penolakan.required_if' => 'Catatan / alasan penolakan wajib diisi saat booking ditolak.',
            ]);

            $gagal = DB::transaction(function () use ($d, $id) {
                // Kunci data guru agar dua persetujuan bersamaan tidak lolos ke slot yang sama.
                DB::table('guru_bk')->where('id_guru', auth_id())->lockForUpdate()->first();

                $booking = DB::table('booking_jadwal')
                    ->where('id_booking', $id)
                    ->where('id_guru', auth_id())
                    ->first();
                abort_if(! $booking, 404);

                // Menunggu -> Disetujui/Ditolak, lalu Disetujui -> Selesai.
                $statusAsal = $d['id_status_booking'] === 'ST001' ? 'ST003' : 'ST002';
                if ($booking->id_status_booking !== $statusAsal) {
                    return 'Status booking ini sudah berubah sebelumnya. Muat ulang halaman untuk melihat status terbaru.';
                }

                if ($d['id_status_booking'] === 'ST001' && \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->isFuture()) {
                    return 'Booking belum dapat ditandai selesai karena jadwal pertemuannya belum dilalui.';
                }

                $slotTerisi = $d['id_status_booking'] === 'ST003' && DB::table('booking_jadwal')
                    ->where('id_guru', auth_id())
                    ->where('id_booking', '!=', $id)
                    ->where('tgl_rencana_pertemuan', $booking->tgl_rencana_pertemuan)
                    ->where('id_status_booking', 'ST003')
                    ->exists();
                if ($slotTerisi) {
                    return 'Booking tidak dapat disetujui karena slot waktu tersebut sudah dipakai siswa lain.';
                }

                DB::table('booking_jadwal')->where('id_booking', $id)->update($d);

                return null;
            });

            if ($gagal) {
                return redirect()->route('jadwal.validasi')->with('error', $gagal);
            }

            return redirect()->route('jadwal.validasi', ['status' => $d['id_status_booking']])
                ->with('success', 'Status jadwal berhasil diperbarui.');
        })->name('jadwal.status');

        Route::get('/data-kuesioner', function (Request $r) {
            $q = $r->q;
            $items = DB::table('data_kuesioner')
                ->when($q, fn($x) => $x->where('pertanyaan', 'like', "%$q%")->orWhere('id_kuesioner', 'like', "%$q%")->orWhere('kategori', 'like', "%$q%"))
                ->orderBy('id_kuesioner')
                ->paginate(10)
                ->withQueryString();
            return view('kuesioner.master', compact('items', 'q'));
        })->name('kuesioner.master');

        Route::get('/data-kuesioner/tambah', function () {
            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();
            return view('kuesioner.form', compact('kategori'));
        })->name('kuesioner.master.create');

        Route::post('/data-kuesioner', function (Request $r) {
            $r->merge(['pertanyaan' => trim((string) $r->pertanyaan)]);
            $d = $r->validate([
                'pertanyaan' => 'required',
                'bobot' => 'required|integer|min:1|max:10',
                'kategori' => 'required|string|max:50|exists:kategori_kasus,nama_kategori',
            ]);

            $sudahAda = DB::table('data_kuesioner')
                ->whereRaw('LOWER(TRIM(pertanyaan)) = ?', [mb_strtolower($d['pertanyaan'])])
                ->exists();
            if ($sudahAda) {
                return back()->withInput()->with('error', 'Gagal menambahkan data. Pertanyaan kuesioner yang sama sudah ada.');
            }

            DB::table('data_kuesioner')->insert([
                'id_kuesioner' => make_id('Q', 'data_kuesioner', 'id_kuesioner'),
                'pertanyaan' => $d['pertanyaan'],
                'bobot' => $d['bobot'],
                'kategori' => $d['kategori'],
                'aktif' => true,
                'created_at' => now(),
            ]);

            return redirect()->route('kuesioner.master')->with('success', 'Data kuesioner berhasil ditambahkan.');
        })->name('kuesioner.master.store');

        Route::get('/data-kuesioner/{id}/edit', function ($id) {
            $item = DB::table('data_kuesioner')->where('id_kuesioner', $id)->first();
            abort_if(! $item, 404);
            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();
            return view('kuesioner.edit', compact('item', 'kategori'));
        })->name('kuesioner.master.edit');

        Route::put('/data-kuesioner/{id}', function (Request $r, $id) {
            $r->merge(['pertanyaan' => trim((string) $r->pertanyaan)]);
            $d = $r->validate([
                'pertanyaan' => 'required',
                'bobot' => 'required|integer|min:1|max:10',
                'kategori' => 'required|string|max:50|exists:kategori_kasus,nama_kategori',
            ]);

            $sudahAda = DB::table('data_kuesioner')
                ->where('id_kuesioner', '!=', $id)
                ->whereRaw('LOWER(TRIM(pertanyaan)) = ?', [mb_strtolower($d['pertanyaan'])])
                ->exists();
            if ($sudahAda) {
                return back()->withInput()->with('error', 'Gagal memperbarui data. Pertanyaan kuesioner yang sama sudah ada.');
            }

            DB::table('data_kuesioner')->where('id_kuesioner', $id)->update([
                'pertanyaan' => $d['pertanyaan'],
                'bobot' => $d['bobot'],
                'kategori' => $d['kategori'],
                'aktif' => true,
            ]);

            return redirect()->route('kuesioner.master')->with('success', 'Data kuesioner berhasil diperbarui.');
        })->name('kuesioner.master.update');

        Route::delete('/data-kuesioner/{id}', function ($id) {
            DB::table('data_kuesioner')->where('id_kuesioner', $id)->delete();
            return back()->with('success', 'Data kuesioner berhasil dihapus.');
        })->name('kuesioner.master.destroy');

        Route::get('/data-laporan-konseling', function (Request $r) {
            $laporan = DB::table('laporan_konseling')
                ->join('siswa', 'siswa.id_siswa', '=', 'laporan_konseling.id_siswa')
                ->leftJoin('kategori_kasus', 'kategori_kasus.id_kategori', '=', 'laporan_konseling.id_kategori')
                ->leftJoin('status_progress', 'status_progress.id_status', '=', 'laporan_konseling.id_status')
                ->select('laporan_konseling.*', 'siswa.nama_siswa', 'siswa.kelas', 'kategori_kasus.nama_kategori', 'status_progress.nama_status', 'status_progress.warna')
                ->where('laporan_konseling.id_guru', auth_id())
                ->where(function ($q) {
                    $q->whereNull('laporan_konseling.id_obrolan')
                      ->orWhereExists(function ($sub) {
                          $sub->select(DB::raw(1))
                              ->from('obrolan')
                              ->whereColumn('obrolan.id_obrolan', 'laporan_konseling.id_obrolan')
                              ->where('obrolan.opsi_chat', false);
                      });
                })
                ->when($r->start_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '>=', $r->start_date))
                ->when($r->end_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '<=', $r->end_date))
                ->when($r->search, function ($q, $search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('laporan_konseling.id_hasil', 'like', "%{$search}%")
                            ->orWhere('siswa.nama_siswa', 'like', "%{$search}%")
                            ->orWhere('siswa.kelas', 'like', "%{$search}%")
                            ->orWhere('kategori_kasus.nama_kategori', 'like', "%{$search}%")
                            ->orWhere('laporan_konseling.topik_konseling', 'like', "%{$search}%");
                    });
                })
                ->orderByDesc('laporan_konseling.tanggal_konseling')
                ->orderByDesc('laporan_konseling.waktu_konseling')
                ->orderByDesc('laporan_konseling.id_hasil')
                ->paginate(10)
                ->withQueryString();

            $bookingSiswa = DB::table('siswa')
                ->join('booking_jadwal', 'booking_jadwal.id_siswa', '=', 'siswa.id_siswa')
                ->leftJoin('laporan_konseling', 'laporan_konseling.id_booking', '=', 'booking_jadwal.id_booking')
                ->leftJoin('kategori_kasus', 'kategori_kasus.nama_kategori', '=', 'booking_jadwal.jenis_konseling')
                ->where('booking_jadwal.id_guru', auth_id())
                ->whereIn('booking_jadwal.id_status_booking', ['ST003', 'ST001'])
                ->where('booking_jadwal.tgl_rencana_pertemuan', '<=', now())
                ->whereNull('laporan_konseling.id_hasil')
                ->select(
                    'booking_jadwal.id_booking',
                    DB::raw('NULL as id_obrolan'),
                    DB::raw("'booking' as sumber_data"),
                    'siswa.id_siswa',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'booking_jadwal.tgl_rencana_pertemuan as tanggal_konseling',
                    'booking_jadwal.topik_konseling',
                    'kategori_kasus.id_kategori'
                )
                ->orderByDesc('booking_jadwal.tgl_rencana_pertemuan')
                ->orderBy('siswa.nama_siswa')
                ->get()
                ->unique('id_booking')
                ->values();

            $chatSiswa = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->leftJoin('laporan_konseling', 'laporan_konseling.id_obrolan', '=', 'obrolan.id_obrolan')
                ->where('obrolan.id_guru', auth_id())
                ->where('obrolan.opsi_chat', false)
                ->whereNull('laporan_konseling.id_hasil')
                // Hanya chat yang telah dibalas Guru BK dan privasinya sudah Open Identity.
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa')
                        ->where('pesan_obrolan.opsi_anonim', true);
                })
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa');
                })
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Guru');
                })
                ->select(
                    DB::raw('NULL as id_booking'),
                    'obrolan.id_obrolan',
                    DB::raw("'chat' as sumber_data"),
                    'siswa.id_siswa',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    DB::raw("(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan) as tanggal_konseling"),
                    DB::raw("'' as topik_konseling"),
                    DB::raw('NULL as id_kategori')
                )
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy('siswa.nama_siswa')
                ->get()
                ->unique('id_obrolan')
                ->values();

            $siswa = $bookingSiswa->merge($chatSiswa)->values();

            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();

            return view('guru.laporan', compact('laporan', 'siswa', 'kategori'));
        })->name('guru.laporan');

        Route::get('/data-laporan-konseling/tambah', function () {
            $bookingSiswa = DB::table('siswa')
                ->join('booking_jadwal', 'booking_jadwal.id_siswa', '=', 'siswa.id_siswa')
                ->leftJoin('laporan_konseling', 'laporan_konseling.id_booking', '=', 'booking_jadwal.id_booking')
                ->leftJoin('kategori_kasus', 'kategori_kasus.nama_kategori', '=', 'booking_jadwal.jenis_konseling')
                ->where('booking_jadwal.id_guru', auth_id())
                ->whereIn('booking_jadwal.id_status_booking', ['ST003', 'ST001'])
                ->where('booking_jadwal.tgl_rencana_pertemuan', '<=', now())
                ->whereNull('laporan_konseling.id_hasil')
                ->select(
                    'booking_jadwal.id_booking', DB::raw('NULL as id_obrolan'), DB::raw("'booking' as sumber_data"),
                    'siswa.id_siswa', 'siswa.nama_siswa', 'siswa.kelas',
                    'booking_jadwal.tgl_rencana_pertemuan as tanggal_konseling',
                    'kategori_kasus.id_kategori'
                )
                ->orderByDesc('booking_jadwal.tgl_rencana_pertemuan')
                ->orderBy('siswa.nama_siswa')
                ->get()->unique('id_booking')->values();

            $chatSiswa = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->leftJoin('laporan_konseling', 'laporan_konseling.id_obrolan', '=', 'obrolan.id_obrolan')
                ->where('obrolan.id_guru', auth_id())
                ->where('obrolan.opsi_chat', false)
                ->whereNull('laporan_konseling.id_hasil')
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa')
                        ->where('pesan_obrolan.opsi_anonim', true);
                })
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa');
                })
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Guru');
                })
                ->select(
                    DB::raw('NULL as id_booking'), 'obrolan.id_obrolan', DB::raw("'chat' as sumber_data"),
                    'siswa.id_siswa', 'siswa.nama_siswa', 'siswa.kelas',
                    DB::raw("(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan) as tanggal_konseling"),
                    DB::raw('NULL as id_kategori')
                )
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy('siswa.nama_siswa')
                ->get()->unique('id_obrolan')->values();

            $siswa = $bookingSiswa->merge($chatSiswa)->values();
            $semuaSiswa = DB::table('siswa')
                ->select('id_siswa', 'nama_siswa', 'kelas')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('booking_jadwal')
                        ->whereColumn('booking_jadwal.id_siswa', 'siswa.id_siswa')
                        ->where('booking_jadwal.id_guru', auth_id())
                        ->where('booking_jadwal.id_status_booking', 'ST003')
                        ->where('booking_jadwal.tgl_rencana_pertemuan', '>', now());
                })
                ->orderBy('nama_siswa')
                ->orderBy('kelas')
                ->get();
            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();

            return view('guru.laporan_create', compact('siswa', 'semuaSiswa', 'kategori'));
        })->name('guru.laporan.create');

        Route::post('/data-laporan-konseling', function (Request $r) {
            $r->merge(['topik_konseling' => trim((string) $r->topik_konseling)]);
            $d = $r->validate([
                'id_booking' => 'nullable|string',
                'id_obrolan' => 'nullable|string',
                'id_siswa' => 'required|exists:siswa,id_siswa',
                'tanggal_konseling' => 'required|date',
                'waktu_konseling' => 'required|date_format:H:i',
                'id_kategori' => 'required|exists:kategori_kasus,id_kategori',
                'topik_konseling' => 'required|string|max:100',
                'pembahasan_konseling' => 'required|string',
                'rencana_tindak_lanjut' => 'required|string',
                'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt|max:2048',
            ]);

            $laporanSudahAda = DB::table('laporan_konseling')
                ->where('id_guru', auth_id())
                ->where('id_siswa', $d['id_siswa'])
                ->whereDate('tanggal_konseling', $d['tanggal_konseling'])
                ->where('waktu_konseling', $d['waktu_konseling'])
                ->whereRaw('LOWER(TRIM(topik_konseling)) = ?', [mb_strtolower($d['topik_konseling'])])
                ->exists();
            if ($laporanSudahAda) {
                return back()->withInput()->with('error', 'Gagal menambahkan data. Laporan konseling yang sama sudah ada.');
            }

            if (! empty($d['id_booking'])) {
                $sumber = DB::table('booking_jadwal')
                    ->leftJoin('kategori_kasus', 'kategori_kasus.nama_kategori', '=', 'booking_jadwal.jenis_konseling')
                    ->leftJoin('laporan_konseling', 'laporan_konseling.id_booking', '=', 'booking_jadwal.id_booking')
                    ->where('booking_jadwal.id_booking', $d['id_booking'])
                    ->where('booking_jadwal.id_guru', auth_id())
                    ->whereIn('booking_jadwal.id_status_booking', ['ST003', 'ST001'])
                    ->whereNull('laporan_konseling.id_hasil')
                    ->select('booking_jadwal.id_siswa', 'booking_jadwal.tgl_rencana_pertemuan', 'kategori_kasus.id_kategori')
                    ->first();

                if (! $sumber) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'id_siswa' => 'Data booking tidak valid, belum disetujui, atau sudah pernah dibuatkan laporan.',
                    ]);
                }

                if (\Carbon\Carbon::parse($sumber->tgl_rencana_pertemuan)->isFuture()) {
                    return back()->withInput()->with('error', 'Laporan belum dapat dibuat karena jadwal booking siswa belum dilalui.');
                }

                $d['id_siswa'] = $sumber->id_siswa;
                // Kategori booking bisa saja sudah dihapus; pakai pilihan Guru BK.
                $d['id_kategori'] = $sumber->id_kategori ?: $d['id_kategori'];
                $d['id_obrolan'] = null;
            } elseif (! empty($d['id_obrolan'])) {
                $sumber = DB::table('obrolan')
                    ->leftJoin('laporan_konseling', 'laporan_konseling.id_obrolan', '=', 'obrolan.id_obrolan')
                    ->where('obrolan.id_obrolan', $d['id_obrolan'])
                    ->where('obrolan.id_guru', auth_id())
                    ->where('obrolan.opsi_chat', false)
                    ->whereNull('laporan_konseling.id_hasil')
                    ->whereNotExists(function ($q) {
                        $q->select(DB::raw(1))->from('pesan_obrolan')
                            ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                            ->where('pesan_obrolan.pengirim', 'Siswa')
                            ->where('pesan_obrolan.opsi_anonim', true);
                    })
                    ->whereExists(function ($q) {
                        $q->select(DB::raw(1))->from('pesan_obrolan')
                            ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                            ->where('pesan_obrolan.pengirim', 'Guru');
                    })
                    ->select(
                        'obrolan.id_siswa',
                        DB::raw('(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan) as tanggal_konseling')
                    )
                    ->first();

                if (! $sumber || ! $sumber->tanggal_konseling) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'id_siswa' => 'Konseling Chat belum dibalas, masih Anonim, atau sudah pernah dibuatkan laporan.',
                    ]);
                }

                $d['id_siswa'] = $sumber->id_siswa;
                $d['id_booking'] = null;
            } else {
                // Laporan konseling di luar Booking/Konseling Chat memakai siswa,
                // tanggal, waktu, dan kategori yang dipilih langsung oleh Guru BK.
                $bookingMendatang = DB::table('booking_jadwal')
                    ->where('id_siswa', $d['id_siswa'])
                    ->where('id_guru', auth_id())
                    ->where('id_status_booking', 'ST003')
                    ->where('tgl_rencana_pertemuan', '>', now())
                    ->exists();

                if ($bookingMendatang) {
                    return back()->withInput()->with('error', 'Siswa belum dapat dipilih karena waktu booking konselingnya belum dilalui.');
                }

                $d['id_booking'] = null;
                $d['id_obrolan'] = null;
            }

            $statusSelesai = DB::table('status_progress')
                ->where('nama_status', 'Selesai')
                ->value('id_status');

            if (! $statusSelesai) {
                $statusSelesai = make_id('ST', 'status_progress', 'id_status');
                DB::table('status_progress')->insert([
                    'id_status' => $statusSelesai,
                    'nama_status' => 'Selesai',
                    'warna' => 'success',
                ]);
            }

            $lampiranPath = null;
            if ($r->hasFile('lampiran')) {
                $lampiranPath = Lampiran::simpan($r->file('lampiran'));
            }

            DB::table('laporan_konseling')->insert([
                'id_hasil' => make_id('HS', 'laporan_konseling', 'id_hasil'),
                'id_obrolan' => $d['id_obrolan'] ?? null,
                'id_booking' => $d['id_booking'] ?? null,
                'id_siswa' => $d['id_siswa'],
                'id_guru' => auth_id(),
                'id_kategori' => $d['id_kategori'],
                'id_status' => $statusSelesai,
                'tanggal_konseling' => $d['tanggal_konseling'],
                'waktu_konseling' => $d['waktu_konseling'],
                'topik_konseling' => $d['topik_konseling'],
                'lampiran' => $lampiranPath,
                'pembahasan_konseling' => $d['pembahasan_konseling'],
                'rencana_tindak_lanjut' => $d['rencana_tindak_lanjut'],
                'tgl_input' => now(),
            ]);

            return redirect()->route('guru.laporan')
                ->with('success', 'Data laporan konseling berhasil ditambahkan.');
        })->name('guru.laporan.store');

        Route::get('/data-laporan-konseling/{id}/edit', function ($id) {
            $laporan = DB::table('laporan_konseling')
                ->join('siswa', 'siswa.id_siswa', '=', 'laporan_konseling.id_siswa')
                ->select('laporan_konseling.*', 'siswa.nama_siswa', 'siswa.kelas')
                ->where('laporan_konseling.id_hasil', $id)
                ->where('laporan_konseling.id_guru', auth_id())
                ->first();

            abort_if(! $laporan, 404);

            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();

            return view('guru.laporan_edit', compact('laporan', 'kategori'));
        })->name('guru.laporan.edit');

        Route::put('/data-laporan-konseling/{id}', function (Request $r, $id) {
            $r->merge(['topik_konseling' => trim((string) $r->topik_konseling)]);
            $d = $r->validate([
                'id_siswa' => 'required',
                'tanggal_konseling' => 'required|date',
                'waktu_konseling' => 'required|date_format:H:i',
                'id_kategori' => 'required|exists:kategori_kasus,id_kategori',
                'topik_konseling' => 'required|string|max:100',
                'pembahasan_konseling' => 'required|string',
                'rencana_tindak_lanjut' => 'required|string',
                'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt|max:2048',
            ]);

            $laporanSudahAda = DB::table('laporan_konseling')
                ->where('id_hasil', '!=', $id)
                ->where('id_guru', auth_id())
                ->where('id_siswa', $d['id_siswa'])
                ->whereDate('tanggal_konseling', $d['tanggal_konseling'])
                ->where('waktu_konseling', $d['waktu_konseling'])
                ->whereRaw('LOWER(TRIM(topik_konseling)) = ?', [mb_strtolower($d['topik_konseling'])])
                ->exists();
            if ($laporanSudahAda) {
                return back()->withInput()->with('error', 'Gagal memperbarui data. Laporan konseling yang sama sudah ada.');
            }

            $statusSelesai = DB::table('status_progress')
                ->where('nama_status', 'Selesai')
                ->value('id_status');

            if (! $statusSelesai) {
                $statusSelesai = make_id('ST', 'status_progress', 'id_status');
                DB::table('status_progress')->insert([
                    'id_status' => $statusSelesai,
                    'nama_status' => 'Selesai',
                    'warna' => 'success',
                ]);
            }

            $updateLaporan = [
                'id_siswa' => $d['id_siswa'],
                'id_kategori' => $d['id_kategori'],
                'tanggal_konseling' => $d['tanggal_konseling'],
                'waktu_konseling' => $d['waktu_konseling'],
                'topik_konseling' => $d['topik_konseling'],
                'pembahasan_konseling' => $d['pembahasan_konseling'],
                'rencana_tindak_lanjut' => $d['rencana_tindak_lanjut'],
                'id_status' => $statusSelesai,
            ];

            $lampiranLama = null;
            if ($r->hasFile('lampiran')) {
                $lampiranLama = DB::table('laporan_konseling')->where('id_hasil', $id)->where('id_guru', auth_id())->value('lampiran');
                $updateLaporan['lampiran'] = Lampiran::simpan($r->file('lampiran'));
            }

            DB::table('laporan_konseling')->where('id_hasil', $id)->where('id_guru', auth_id())->update($updateLaporan);
            Lampiran::hapus([$lampiranLama]);

            return redirect()->route('guru.laporan')->with('success', 'Data laporan konseling berhasil diperbarui.');
        })->name('guru.laporan.update');

        Route::delete('/data-laporan-konseling/{id}', function ($id) {
            $laporan = DB::table('laporan_konseling')->where('id_hasil', $id)->where('id_guru', auth_id());
            $lampiran = $laporan->value('lampiran');
            $laporan->delete();
            Lampiran::hapus([$lampiran]);
            return back()->with('success', 'Laporan konseling berhasil dihapus.');
        })->name('guru.laporan.destroy');

        Route::get('/respon-obrolan-siswa', function () {
            return redirect()->route('guru.respon.konseling');
        })->name('guru.respon');

        Route::get('/respon-obrolan-siswa/konseling-chat/{id?}', function ($id = null) {
            $rooms = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->where('obrolan.id_guru', auth_id())
                ->where('obrolan.opsi_chat', false)
                ->where('obrolan.status_room', 'Aktif')
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa');
                })
                ->select(
                    'obrolan.*',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'guru_bk.nama_guru',
                    DB::raw("(select max(case when opsi_anonim = 1 then 1 else 0 end) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa') as is_anonim"),
                    DB::raw("(select isi_pesan from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_message"),
                    DB::raw("(select lampiran_nama from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_attachment_name"),
                    DB::raw("(select dikirim_pada from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_time"),
                    DB::raw("(select count(*) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa' and is_read = 0) as unread_count")
                )
                ->orderByRaw("CASE
                    WHEN obrolan.status_room <> 'Selesai' AND (select count(*) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa' and is_read = 0) > 0 THEN 0
                    WHEN obrolan.status_room <> 'Selesai' THEN 1
                    ELSE 2
                END")
                ->orderByDesc(DB::raw("(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan)"))
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy('siswa.nama_siswa')
                ->get();

            $activeRoom = $id ? $rooms->firstWhere('id_obrolan', $id) : $rooms->first();
            $messages = collect();

            if ($activeRoom) {
                DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->where('pengirim', 'Siswa')
                    ->update(['is_read' => true]);

                $messages = DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->orderBy('dikirim_pada')
                    ->get();
            }

            $jenis = 'konseling';
            return view('chat.guru_respon', compact('rooms', 'activeRoom', 'messages', 'jenis'));
        })->name('guru.respon.konseling');

        Route::get('/respon-obrolan-siswa/e-curhat/{id?}', function ($id = null) {
            $rooms = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->where('obrolan.id_guru', auth_id())
                ->where('obrolan.opsi_chat', true)
                ->where('obrolan.status_room', 'Aktif')
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('pesan_obrolan')
                        ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                        ->where('pesan_obrolan.pengirim', 'Siswa');
                })
                ->select(
                    'obrolan.*',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'guru_bk.nama_guru',
                    DB::raw("(select max(case when opsi_anonim = 1 then 1 else 0 end) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa') as is_anonim"),
                    DB::raw("(select isi_pesan from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_message"),
                    DB::raw("(select lampiran_nama from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_attachment_name"),
                    DB::raw("(select dikirim_pada from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_time"),
                    DB::raw("(select count(*) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa' and is_read = 0) as unread_count")
                )
                ->orderByRaw("CASE
                    WHEN obrolan.status_room <> 'Selesai' AND (select count(*) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa' and is_read = 0) > 0 THEN 0
                    WHEN obrolan.status_room <> 'Selesai' THEN 1
                    ELSE 2
                END")
                ->orderByDesc(DB::raw("(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan)"))
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy('siswa.nama_siswa')
                ->get();

            $activeRoom = $id ? $rooms->firstWhere('id_obrolan', $id) : $rooms->first();
            $messages = collect();

            if ($activeRoom) {
                DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->where('pengirim', 'Siswa')
                    ->update(['is_read' => true]);

                $messages = DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->orderBy('dikirim_pada')
                    ->get();
            }

            $jenis = 'ecurhat';
            return view('chat.guru_respon', compact('rooms', 'activeRoom', 'messages', 'jenis'));
        })->name('guru.respon.ecurhat');


        Route::post('/respon-obrolan-siswa/{id}/akhiri', function ($id) {
            $room = DB::table('obrolan')
                ->where('id_obrolan', $id)
                ->where('id_guru', auth_id())
                ->first();

            abort_if(! $room, 404);

            DB::table('obrolan')
                ->where('id_obrolan', $id)
                ->where('id_guru', auth_id())
                ->update([
                    'status_room' => 'Selesai',
                    'ditutup_pada' => now(),
                ]);

            $route = $room->opsi_chat ? 'guru.respon.ecurhat' : 'guru.respon.konseling';

            return redirect()->route($route)->with('success', 'Obrolan berhasil diakhiri dan dipindahkan ke Riwayat Obrolan.');
        })->name('guru.respon.akhiri');

        Route::get('/data-laporan-konseling/download-excel', function (Request $r) {
            $items = DB::table('laporan_konseling')
                ->join('siswa', 'siswa.id_siswa', '=', 'laporan_konseling.id_siswa')
                ->leftJoin('kategori_kasus', 'kategori_kasus.id_kategori', '=', 'laporan_konseling.id_kategori')
                ->leftJoin('status_progress', 'status_progress.id_status', '=', 'laporan_konseling.id_status')
                ->select(
                    'laporan_konseling.*',
                    'siswa.id_siswa',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'siswa.jenis_kelamin',
                    'siswa.tempat_lahir',
                    'siswa.tanggal_lahir',
                    'kategori_kasus.nama_kategori',
                    'status_progress.nama_status'
                )
                ->where('laporan_konseling.id_guru', auth_id())
                ->where(function ($q) {
                    $q->whereNull('laporan_konseling.id_obrolan')
                      ->orWhereExists(function ($sub) {
                          $sub->select(DB::raw(1))
                              ->from('obrolan')
                              ->whereColumn('obrolan.id_obrolan', 'laporan_konseling.id_obrolan')
                              ->where('obrolan.opsi_chat', false);
                      });
                })
                ->where('status_progress.nama_status', 'Selesai')
                ->when($r->start_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '>=', $r->start_date))
                ->when($r->end_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '<=', $r->end_date))
                ->when($r->search, function ($q, $search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('laporan_konseling.id_hasil', 'like', "%{$search}%")
                            ->orWhere('siswa.nama_siswa', 'like', "%{$search}%")
                            ->orWhere('siswa.kelas', 'like', "%{$search}%")
                            ->orWhere('kategori_kasus.nama_kategori', 'like', "%{$search}%")
                            ->orWhere('laporan_konseling.topik_konseling', 'like', "%{$search}%");
                    });
                })
                ->orderByDesc('laporan_konseling.tanggal_konseling')
                ->orderByDesc('laporan_konseling.waktu_konseling')
                ->orderByDesc('laporan_konseling.id_hasil')
                ->get();

            $html = '<html><head><meta charset="UTF-8"></head><body>';
            $html .= '<h3>Data Laporan Konseling</h3>';
            $html .= '<table border="1">';
            $html .= '<tr><th>ID Laporan</th><th>ID Siswa</th><th>Nama Siswa</th><th>Kelas Siswa</th><th>Jenis Kelamin</th><th>Tempat Lahir</th><th>Tanggal Lahir</th><th>Hari/Tanggal/Waktu Konseling</th><th>Kategori</th><th>Status</th><th>Topik</th><th>Pembahasan</th><th>Tindak Lanjut</th><th>Tanggal Input</th></tr>';

            foreach ($items as $i) {
                $html .= '<tr>';
                $html .= '<td>'.e($i->id_hasil).'</td>';
                $html .= '<td>'.e($i->id_siswa).'</td>';
                $html .= '<td>'.e($i->nama_siswa).'</td>';
                $html .= '<td>'.e($i->kelas).'</td>';
                $html .= '<td>'.e($i->jenis_kelamin ?? '-').'</td>';
                $html .= '<td>'.e($i->tempat_lahir ?? '-').'</td>';
                $html .= '<td>'.e($i->tanggal_lahir ?? '-').'</td>';
                $html .= '<td>'.e(\Carbon\Carbon::parse($i->tanggal_konseling ?: $i->tgl_input)->translatedFormat('l, d F Y').' '.($i->waktu_konseling ? substr($i->waktu_konseling, 0, 5) : '-')).'</td>';
                $html .= '<td>'.e($i->nama_kategori ?? '-').'</td>';
                $html .= '<td>'.e($i->nama_status ?? '-').'</td>';
                $html .= '<td>'.e($i->topik_konseling ?: '-').'</td>';
                $html .= '<td>'.e($i->pembahasan_konseling ?: '-').'</td>';
                $html .= '<td>'.e($i->rencana_tindak_lanjut).'</td>';
                $html .= '<td>'.e($i->tgl_input).'</td>';
                $html .= '</tr>';
            }

            $html .= '</table></body></html>';

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename=data_laporan_konseling.xls',
            ]);
        })->name('guru.laporan.download.excel');

        Route::get('/data-laporan-konseling/download-pdf', function (Request $r) {
            $items = DB::table('laporan_konseling')
                ->join('siswa', 'siswa.id_siswa', '=', 'laporan_konseling.id_siswa')
                ->leftJoin('kategori_kasus', 'kategori_kasus.id_kategori', '=', 'laporan_konseling.id_kategori')
                ->leftJoin('status_progress', 'status_progress.id_status', '=', 'laporan_konseling.id_status')
                ->select(
                    'laporan_konseling.*',
                    'siswa.id_siswa',
                    'siswa.nama_siswa',
                    'siswa.kelas',
                    'siswa.jenis_kelamin',
                    'siswa.tempat_lahir',
                    'siswa.tanggal_lahir',
                    'kategori_kasus.nama_kategori',
                    'status_progress.nama_status'
                )
                ->where('laporan_konseling.id_guru', auth_id())
                ->where(function ($q) {
                    $q->whereNull('laporan_konseling.id_obrolan')
                      ->orWhereExists(function ($sub) {
                          $sub->select(DB::raw(1))
                              ->from('obrolan')
                              ->whereColumn('obrolan.id_obrolan', 'laporan_konseling.id_obrolan')
                              ->where('obrolan.opsi_chat', false);
                      });
                })
                ->where('status_progress.nama_status', 'Selesai')
                ->when($r->start_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '>=', $r->start_date))
                ->when($r->end_date, fn($q) => $q->whereDate('laporan_konseling.tanggal_konseling', '<=', $r->end_date))
                ->when($r->search, function ($q, $search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('laporan_konseling.id_hasil', 'like', "%{$search}%")
                            ->orWhere('siswa.nama_siswa', 'like', "%{$search}%")
                            ->orWhere('siswa.kelas', 'like', "%{$search}%")
                            ->orWhere('kategori_kasus.nama_kategori', 'like', "%{$search}%")
                            ->orWhere('laporan_konseling.topik_konseling', 'like', "%{$search}%");
                    });
                })
                ->orderByDesc('laporan_konseling.tanggal_konseling')
                ->orderByDesc('laporan_konseling.waktu_konseling')
                ->orderByDesc('laporan_konseling.id_hasil')
                ->get();

            $escapePdf = function ($text) {
                $text = preg_replace('/[^\x20-\x7E]/', ' ', (string) $text);
                return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
            };

            $textLine = function (&$content, $x, $y, $text, $size = 9, $bold = false) use ($escapePdf) {
                $font = $bold ? 'F2' : 'F1';
                $content .= "BT /{$font} {$size} Tf {$x} {$y} Td (".$escapePdf($text).") Tj ET\n";
            };

            $centerText = function (&$content, $y, $text, $size = 12, $bold = false) use ($escapePdf) {
                $font = $bold ? 'F2' : 'F1';
                $approxWidth = strlen((string) $text) * ($size * 0.50);
                $x = max(32, (595 - $approxWidth) / 2);
                $content .= "BT /{$font} {$size} Tf {$x} {$y} Td (".$escapePdf($text).") Tj ET\n";
            };

            $line = function (&$content, $x1, $y1, $x2, $y2) {
                $content .= "{$x1} {$y1} m {$x2} {$y2} l S\n";
            };

            $rect = function (&$content, $x, $y, $w, $h) {
                $content .= "{$x} {$y} {$w} {$h} re S\n";
            };

            $wrap = function ($text, $max = 78) {
                $text = trim(preg_replace('/\s+/', ' ', (string) $text));
                if ($text === '') return ['-'];
                return explode("\n", wordwrap($text, $max, "\n", true));
            };

            $pages = [];
            if ($items->count() === 0) {
                $pages[] = null;
            } else {
                foreach ($items as $item) {
                    $pages[] = $item;
                }
            }

            $objects = [];
            $pdf = "%PDF-1.4\n";
            $objectNo = 1;
            $catalogNo = $objectNo++;
            $pagesNo = $objectNo++;
            $fontNo = $objectNo++;
            $fontBoldNo = $objectNo++;

            $pageObjectNos = [];
            $embeddedAttachments = [];

            $objects[$fontNo] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Roman >>";
            $objects[$fontBoldNo] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold >>";

            foreach ($pages as $idx => $i) {
                $content = "0.65 w\n";
                $attachmentImage = null;
                $attachment = $i ? Lampiran::ambil($i->lampiran) : null;

                if ($attachment) {
                    ['nama' => $attachmentName, 'isi' => $attachmentData] = $attachment;
                    $embeddedFileNo = $objectNo++;
                    $fileSpecNo = $objectNo++;
                    $safeAttachmentName = $escapePdf(($i->id_hasil ?: 'laporan').'-'.$attachmentName);

                    $objects[$embeddedFileNo] = "<< /Type /EmbeddedFile /Length ".strlen($attachmentData)." >>\nstream\n{$attachmentData}\nendstream";
                    $objects[$fileSpecNo] = "<< /Type /Filespec /F ({$safeAttachmentName}) /UF ({$safeAttachmentName}) /Desc (Lampiran laporan konseling) /EF << /F {$embeddedFileNo} 0 R /UF {$embeddedFileNo} 0 R >> >>";
                    $embeddedAttachments[] = [$safeAttachmentName, $fileSpecNo];

                    $extension = strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION));
                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) && extension_loaded('gd')) {
                        $sourceImage = @imagecreatefromstring($attachmentData);
                        if ($sourceImage !== false) {
                            $sourceWidth = imagesx($sourceImage);
                            $sourceHeight = imagesy($sourceImage);
                            $pixelScale = min(1600 / max(1, $sourceWidth), 1200 / max(1, $sourceHeight), 1);
                            $imageWidth = max(1, (int) round($sourceWidth * $pixelScale));
                            $imageHeight = max(1, (int) round($sourceHeight * $pixelScale));
                            $displayScale = min(300 / max(1, $sourceWidth), 150 / max(1, $sourceHeight));
                            $drawWidth = max(1, (int) round($sourceWidth * $displayScale));
                            $drawHeight = max(1, (int) round($sourceHeight * $displayScale));
                            $preview = imagecreatetruecolor($imageWidth, $imageHeight);
                            $white = imagecolorallocate($preview, 255, 255, 255);
                            imagefill($preview, 0, 0, $white);
                            imagecopyresampled($preview, $sourceImage, 0, 0, 0, 0, $imageWidth, $imageHeight, $sourceWidth, $sourceHeight);
                            ob_start();
                            imagejpeg($preview, null, 94);
                            $jpegData = ob_get_clean();
                            imagedestroy($preview);
                            imagedestroy($sourceImage);

                            $imageNo = $objectNo++;
                            $imageName = 'Lampiran'.($idx + 1);
                            $objects[$imageNo] = "<< /Type /XObject /Subtype /Image /Width {$imageWidth} /Height {$imageHeight} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($jpegData)." >>\nstream\n{$jpegData}\nendstream";
                            $attachmentImage = compact('imageNo', 'imageName', 'drawWidth', 'drawHeight');
                        }
                    }
                }

                $centerText($content, 750, "LAPORAN PELAKSANAAN LAYANAN", 12, true);
                $centerText($content, 732, "KONSELING INDIVIDUAL", 12, true);
                $centerText($content, 714, "SEMESTER GANJIL/GENAP TAHUN PELAJARAN 2026/2027", 12, true);

                $idHasil = $i ? $i->id_hasil : '-';
                $idSiswa = $i ? $i->id_siswa : '-';
                $nama = $i ? $i->nama_siswa : '-';
                $kelas = $i ? $i->kelas : '-';
                $jenisKelamin = $i ? ($i->jenis_kelamin ?: '-') : '-';
                $ttl = $i
                    ? trim(($i->tempat_lahir ?: '-').' / '.($i->tanggal_lahir ? \Carbon\Carbon::parse($i->tanggal_lahir)->translatedFormat('d F Y') : '-'))
                    : '-';
                $hariTanggal = $i ? \Carbon\Carbon::parse($i->tanggal_konseling ?: $i->tgl_input)->translatedFormat('l, d F Y').' pukul '.($i->waktu_konseling ? substr($i->waktu_konseling, 0, 5) : '-') : '-';
                $kategoriKasus = $i ? ($i->nama_kategori ?: '-') : '-';
                $topikKonseling = $i ? ($i->topik_konseling ?: '-') : '-';
                $pembahasanKonseling = $i ? ($i->pembahasan_konseling ?: '-') : 'Belum ada laporan berstatus Selesai.';
                $tindakLanjut = $i ? ($i->rencana_tindak_lanjut ?: '-') : '-';
                $lampiran = $attachment
                    ? $attachment['nama']
                    : ($i && $i->lampiran ? 'File lampiran tidak ditemukan' : '-');

                $rows = [
                    ['1.', 'ID Laporan', $idHasil],
                    ['2.', 'ID Siswa', $idSiswa],
                    ['3.', 'Nama Siswa', $nama],
                    ['4.', 'Kelas Siswa', $kelas],
                    ['5.', 'Jenis Kelamin', $jenisKelamin],
                    ['6.', 'Tempat / Tanggal Lahir', $ttl],
                    ['7.', 'Hari / Tanggal Konseling', $hariTanggal],
                    ['8.', 'Kategori Kasus', $kategoriKasus],
                    ['9.', 'Topik Konseling', $topikKonseling],
                    ['10.', 'Pembahasan Konseling', $pembahasanKonseling],
                    ['11.', 'Tindak Lanjut / Rencana', $tindakLanjut],
                    ['12.', 'Lampiran Jika Ada', $lampiran],
                ];

                $x = 32;
                $yTop = 682;
                $w = 531;
                $noW = 26;
                $labelW = 145;
                $batasBawah = 45;
                $contents = [];
                $cursorY = $pageTop = $yTop;
                $tutupTabel = function () use (&$content, &$cursorY, &$pageTop, $line, $rect, $x, $w, $noW, $labelW) {
                    if ($cursorY >= $pageTop) return;
                    $rect($content, $x, $cursorY, $w, $pageTop - $cursorY);
                    $line($content, $x + $noW, $pageTop, $x + $noW, $cursorY);
                    $line($content, $x + $noW + $labelW, $pageTop, $x + $noW + $labelW, $cursorY);
                };
                $halamanBaru = function () use (&$content, &$contents, &$cursorY, &$pageTop, $tutupTabel) {
                    $tutupTabel();
                    $contents[] = $content;
                    $content = "0.65 w\n";
                    $cursorY = $pageTop = 800;
                };

                foreach ($rows as $idxRow => $row) {
                    $gambar = $idxRow === 11 ? $attachmentImage : null;
                    $sisaBaris = $gambar ? [] : $wrap($row[2], 72);
                    $awalBaris = true;

                    do {
                        $tinggi = max(28, 14 + (count($sisaBaris) * 10), $gambar ? $gambar['drawHeight'] + 14 : 0);
                        $ruang = $cursorY - $batasBawah;
                        $muat = count($sisaBaris);
                        if ($tinggi > $ruang) {
                            $muat = (int) floor(($ruang - 14) / 10);
                            // Teks panjang dipotong antarhalaman; baris pendek/gambar pindah utuh.
                            if ($gambar || $muat < 3) {
                                $halamanBaru();
                                continue;
                            }
                            $tinggi = 14 + ($muat * 10);
                        }

                        $rowTop = $cursorY;
                        $cursorY -= $tinggi;
                        if ($rowTop < $pageTop) {
                            $line($content, $x, $rowTop, $x + $w, $rowTop);
                        }
                        if ($awalBaris) {
                            $textLine($content, $x + 8, $rowTop - 12, $row[0], 8);
                            $textLine($content, $x + $noW + 7, $rowTop - 12, $row[1], 8);
                            $awalBaris = false;
                        }
                        foreach (array_splice($sisaBaris, 0, $muat) as $nomorBaris => $lineTxt) {
                            $textLine($content, $x + $noW + $labelW + 7, $rowTop - 12 - ($nomorBaris * 10), $lineTxt, 8);
                        }
                        if ($gambar) {
                            $content .= "q {$gambar['drawWidth']} 0 0 {$gambar['drawHeight']} ".($x + $noW + $labelW + 7).' '.($cursorY + 7)." cm /{$gambar['imageName']} Do Q\n";
                        }
                    } while ($awalBaris || $sisaBaris);
                }

                // Tanda tangan butuh ruang sampai y=165.
                if ($cursorY < 165) {
                    $halamanBaru();
                } else {
                    $tutupTabel();
                }

                $footerY = 150;
                $tanggalBuat = \Carbon\Carbon::now()->translatedFormat('l, d F Y');
                $textLine($content, 32, $footerY, 'Mengetahui,', 9);
                $textLine($content, 32, $footerY-14, 'Kepala SMPN 31 Kota Tangerang', 9);

                $textLine($content, 405, $footerY, 'Tangerang, '.$tanggalBuat, 9);
                $textLine($content, 405, $footerY-14, 'Guru BK/Konselor', 9);

                $textLine($content, 32, $footerY-78, 'Mohamad Soedarman, S.Pd', 9, true);
                $line($content, 32, $footerY-82, 190, $footerY-82);
                $textLine($content, 32, $footerY-94, 'NIP. 197411102013121006', 8);

                $line($content, 405, $footerY-82, 563, $footerY-82);
                $textLine($content, 405, $footerY-94, 'NIP.', 8);

                $contents[] = $content;
                $xObjectResource = $attachmentImage
                    ? " /XObject << /{$attachmentImage['imageName']} {$attachmentImage['imageNo']} 0 R >>"
                    : '';
                foreach ($contents as $isiHalaman) {
                    $pageNo = $objectNo++;
                    $contentNo = $objectNo++;
                    $pageObjectNos[] = $pageNo;
                    $objects[$contentNo] = "<< /Length ".strlen($isiHalaman)." >>\nstream\n{$isiHalaman}\nendstream";
                    $objects[$pageNo] = "<< /Type /Page /Parent {$pagesNo} 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontNo} 0 R /F2 {$fontBoldNo} 0 R >>{$xObjectResource} >> /Contents {$contentNo} 0 R >>";
                }
            }

            $kids = implode(' ', array_map(fn($n) => "{$n} 0 R", $pageObjectNos));
            $objects[$pagesNo] = "<< /Type /Pages /Kids [{$kids}] /Count ".count($pageObjectNos)." >>";
            $embeddedNames = implode(' ', array_map(fn($attachment) => "({$attachment[0]}) {$attachment[1]} 0 R", $embeddedAttachments));
            $catalogNames = $embeddedNames !== '' ? " /Names << /EmbeddedFiles << /Names [{$embeddedNames}] >> >>" : '';
            $objects[$catalogNo] = "<< /Type /Catalog /Pages {$pagesNo} 0 R{$catalogNames} >>";

            ksort($objects);
            $offsets = [0];
            foreach ($objects as $n => $body) {
                $offsets[$n] = strlen($pdf);
                $pdf .= "{$n} 0 obj\n{$body}\nendobj\n";
            }

            $xref = strlen($pdf);
            $pdf .= "xref\n0 ".(count($objects)+1)."\n";
            $pdf .= "0000000000 65535 f \n";
            for ($i=1; $i<=count($objects); $i++) {
                $pdf .= str_pad((string) $offsets[$i], 10, '0', STR_PAD_LEFT)." 00000 n \n";
            }
            $pdf .= "trailer\n<< /Size ".(count($objects)+1)." /Root {$catalogNo} 0 R >>\nstartxref\n{$xref}\n%%EOF";

            return response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename=laporan_pelaksanaan_layanan_konseling.pdf',
            ]);
        })->name('guru.laporan.download.pdf');

        Route::get('/data-kategori-kasus', function (Request $r) {
            $kategori = DB::table('kategori_kasus')
                ->when($r->search, function ($q) use ($r) {
                    $q->where('nama_kategori', 'like', "%{$r->search}%")
                      ->orWhere('deskripsi', 'like', "%{$r->search}%")
                      ->orWhere('id_kategori', 'like', "%{$r->search}%");
                })
                ->orderBy('id_kategori')
                ->paginate(10)
                ->withQueryString();

            $totalKategori = DB::table('kategori_kasus')->count();

            return view('guru.kategori', compact('kategori', 'totalKategori'));
        })->name('guru.kategori');

        Route::get('/data-kategori-kasus/create', function () {
            $editKategori = null;
            return view('guru.kategori_form', compact('editKategori'));
        })->name('guru.kategori.create');

        Route::get('/data-kategori-kasus/{id}/edit', function ($id) {
            $editKategori = DB::table('kategori_kasus')->where('id_kategori', $id)->first();
            abort_if(!$editKategori, 404);
            return view('guru.kategori_form', compact('editKategori'));
        })->name('guru.kategori.edit');

        Route::patch('/data-kategori-kasus/laporan/{id}', function (Request $r, $id) {
            $d = $r->validate([
                'id_kategori' => 'required',
                'catatan_pembaruan' => 'nullable|string',
            ]);

            $statusSelesai = DB::table('status_progress')
                ->where('nama_status', 'Selesai')
                ->value('id_status');

            if (! $statusSelesai) {
                $statusSelesai = 'ST001';
                DB::table('status_progress')->updateOrInsert(
                    ['id_status' => $statusSelesai],
                    ['nama_status' => 'Selesai', 'warna' => 'success']
                );
            }

            $update = [
                'id_kategori' => $d['id_kategori'],
                'id_status' => $statusSelesai,
            ];

            if ($r->filled('catatan_pembaruan')) {
                $update['rencana_tindak_lanjut'] = $r->catatan_pembaruan;
            }

            DB::table('laporan_konseling')
                ->where('id_hasil', $id)
                ->where('id_guru', auth_id())
                ->whereNull('id_obrolan')
                ->update($update);

            return redirect()->route('guru.laporan')
                ->with('success', 'Data konseling selesai dan tampil di Data Laporan Konseling.');
        })->name('guru.laporan.progress.update');


        Route::post('/data-kategori-kasus', function (Request $r) {
            $r->merge([
                'nama_kategori' => trim((string) $r->nama_kategori),
                'deskripsi' => trim((string) $r->deskripsi),
            ]);
            $d = $r->validate([
                'nama_kategori' => 'required|string|max:30', // batas kolom booking_jadwal.jenis_konseling
                'deskripsi' => 'required|string',
            ], [
                'nama_kategori.required' => 'Data harus di isi',
                'nama_kategori.max' => 'Nama kategori maksimal 30 karakter.',
                'deskripsi.required' => 'Deskripsi harus di isi',
            ]);

            $exists = DB::table('kategori_kasus')
                ->whereRaw('LOWER(TRIM(nama_kategori)) = ?', [mb_strtolower($d['nama_kategori'])])
                ->exists();

            if ($exists) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal menambahkan kategori. Data kategori sudah ada.');
            }

            try {
                DB::table('kategori_kasus')->insert([
                    'id_kategori' => make_id('KT', 'kategori_kasus', 'id_kategori'),
                    'nama_kategori' => $d['nama_kategori'],
                    'deskripsi' => $d['deskripsi'] ?? null,
                ]);
            } catch (\Throwable $e) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal menambahkan kategori. Silakan coba lagi.');
            }

            return redirect()->route('guru.kategori')->with('success', 'Kategori kasus berhasil ditambahkan.');
        })->name('guru.kategori.store');

        Route::put('/data-kategori-kasus/{id}', function (Request $r, $id) {
            $r->merge([
                'nama_kategori' => trim((string) $r->nama_kategori),
                'deskripsi' => trim((string) $r->deskripsi),
            ]);
            $d = $r->validate([
                'nama_kategori' => 'required|string|max:30', // batas kolom booking_jadwal.jenis_konseling
                'deskripsi' => 'required|string',
            ], [
                'nama_kategori.required' => 'Data harus di isi',
                'nama_kategori.max' => 'Nama kategori maksimal 30 karakter.',
                'deskripsi.required' => 'Deskripsi harus di isi',
            ]);

            $exists = DB::table('kategori_kasus')
                ->where('id_kategori', '!=', $id)
                ->whereRaw('LOWER(TRIM(nama_kategori)) = ?', [mb_strtolower($d['nama_kategori'])])
                ->exists();

            if ($exists) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal memperbarui kategori. Data kategori sudah ada.');
            }

            try {
                DB::transaction(function () use ($d, $id) {
                    $namaLama = DB::table('kategori_kasus')->where('id_kategori', $id)->value('nama_kategori');
                    DB::table('kategori_kasus')->where('id_kategori', $id)->update([
                        'nama_kategori' => $d['nama_kategori'],
                        'deskripsi' => $d['deskripsi'] ?? null,
                    ]);
                    // Booking dan kuesioner menyimpan nama kategori, jadi ikut diganti.
                    if ($namaLama !== null && $namaLama !== $d['nama_kategori']) {
                        DB::table('booking_jadwal')->where('jenis_konseling', $namaLama)->update(['jenis_konseling' => $d['nama_kategori']]);
                        DB::table('data_kuesioner')->where('kategori', $namaLama)->update(['kategori' => $d['nama_kategori']]);
                    }
                });
            } catch (\Throwable $e) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal memperbarui kategori. Silakan coba lagi.');
            }

            return redirect()->route('guru.kategori')->with('success', 'Kategori kasus berhasil diperbarui.');
        })->name('guru.kategori.update');

        Route::delete('/data-kategori-kasus/{id}', function ($id) {
            try {
                DB::table('kategori_kasus')->where('id_kategori', $id)->delete();
            } catch (\Throwable $e) {
                return back()->with('error', 'Gagal menghapus kategori. Silakan coba lagi.');
            }

            return redirect()->route('guru.kategori')->with('success', 'Kategori kasus berhasil dihapus.');
        })->name('guru.kategori.destroy');

    });

    /*
    |--------------------------------------------------------------------------
    | SISWA - sesuai use case siswa
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:siswa')->group(function () {
        Route::get('/ajukan-booking-jadwal', function () {
            $gurus = DB::table('guru_bk')->orderBy('nama_guru')->get();
            $kuesioner = DB::table('hasil_kuesioner')
                ->where('hasil_kuesioner.id_siswa', auth_id())
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('booking_jadwal')
                        ->whereColumn('booking_jadwal.id_hasil_kuesioner', 'hasil_kuesioner.id_hasil_kuesioner');
                })
                ->latest('hasil_kuesioner.created_at')
                ->get();
            $kategori = DB::table('kategori_kasus')->orderBy('nama_kategori')->get();

            $slotTimes = [
                '08:00' => '08:00 - 08:30',
                '08:30' => '08:30 - 09:00',
                '09:00' => '09:00 - 09:30',
                '09:30' => '09:30 - 10:00',
                '10:00' => '10:00 - 10:30',
                '10:30' => '10:30 - 11:00',
                '11:00' => '11:00 - 11:30',
            ];

            $bookingSlotCounts = DB::table('booking_jadwal')
                ->select(
                    'id_guru',
                    DB::raw('DATE(tgl_rencana_pertemuan) as tanggal'),
                    DB::raw("DATE_FORMAT(tgl_rencana_pertemuan, '%H:%i') as jam"),
                    DB::raw('COUNT(*) as total')
                )
                ->whereIn('id_status_booking', ['ST002', 'ST003'])
                ->groupBy('id_guru', DB::raw('DATE(tgl_rencana_pertemuan)'), DB::raw("DATE_FORMAT(tgl_rencana_pertemuan, '%H:%i')"))
                ->get()
                ->mapWithKeys(fn ($row) => [
                    $row->id_guru.'|'.$row->tanggal.'|'.$row->jam => (int) $row->total,
                ])
                ->toArray();

            return view('siswa.booking_create', compact('gurus', 'kuesioner', 'kategori', 'slotTimes', 'bookingSlotCounts'));
        })->name('siswa.booking.create');

        Route::post('/ajukan-booking-jadwal', function (Request $r) {
            $d = $r->validate([
                'id_guru' => 'required|exists:guru_bk,id_guru',
                'tanggal' => 'required|date_format:Y-m-d',
                'jam' => 'required',
                'jenis_konseling' => 'required|exists:kategori_kasus,nama_kategori',
                'topik_konseling' => 'required|string|max:150',
                'alasan_pengajuan' => 'required|string',
                'id_hasil_kuesioner' => 'nullable|string',
            ]);

            if (! empty($d['id_hasil_kuesioner']) && ! DB::table('hasil_kuesioner')
                ->where('id_hasil_kuesioner', $d['id_hasil_kuesioner'])
                ->where('id_siswa', auth_id())
                ->exists()) {
                return back()->withInput()->with('error', 'Hasil kuesioner yang dipilih tidak valid.');
            }

            if (! empty($d['id_hasil_kuesioner']) && DB::table('booking_jadwal')->where('id_hasil_kuesioner', $d['id_hasil_kuesioner'])->exists()) {
                return back()->withInput()->with('error', 'Hasil kuesioner tersebut sudah dipakai pada booking lain.');
            }

            $tanggalDipilih = \Carbon\Carbon::parse($d['tanggal']);
            if ($tanggalDipilih->isWeekend()) {
                return back()->withInput()->with('error', 'Tidak ada kegiatan BK pada hari Sabtu dan Minggu. Silakan pilih hari lain.');
            }

            $slotSeninKamis = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00'];
            $slotJumat = ['08:00', '08:30', '09:00', '09:30', '10:00'];
            $slotTersedia = $tanggalDipilih->isFriday() ? $slotJumat : $slotSeninKamis;

            if (! in_array($d['jam'], $slotTersedia, true)) {
                return back()->withInput()->with('error', 'Waktu yang dipilih tidak tersedia pada hari tersebut. Silakan pilih slot waktu yang tersedia.');
            }

            $waktuBooking = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $d['tanggal'].' '.$d['jam']);
            if ($waktuBooking->lessThanOrEqualTo(now())) {
                return back()->withInput()->with('error', 'Tanggal dan waktu booking harus berada di masa depan. Silakan pilih jadwal yang belum lewat.');
            }

            $dt = $waktuBooking->format('Y-m-d H:i:s');
            $tersimpan = DB::transaction(function () use ($d, $dt) {
                // Kunci data guru agar dua siswa tidak mendapat slot yang sama bersamaan.
                DB::table('guru_bk')->where('id_guru', $d['id_guru'])->lockForUpdate()->first();

                $jumlahBookingSlot = DB::table('booking_jadwal')
                    ->where('id_guru', $d['id_guru'])
                    ->where('tgl_rencana_pertemuan', $dt)
                    ->whereIn('id_status_booking', ['ST002', 'ST003'])
                    ->count();

                if ($jumlahBookingSlot >= 1) {
                    return false;
                }

                DB::table('booking_jadwal')->insert([
                    'id_booking' => make_id('BK', 'booking_jadwal', 'id_booking'),
                    'id_hasil_kuesioner' => $d['id_hasil_kuesioner'] ?? null,
                    'id_siswa' => auth_id(),
                    'id_guru' => $d['id_guru'],
                    'tgl_rencana_pertemuan' => $dt,
                    'jenis_konseling' => $d['jenis_konseling'],
                    'topik_konseling' => $d['topik_konseling'],
                    'alasan_pengajuan' => $d['alasan_pengajuan'],
                    'id_status_booking' => 'ST002',
                    'created_at' => now(),
                ]);

                return true;
            });

            if (! $tersimpan) {
                return back()->withInput()->with('error', 'Slot waktu tersebut sudah dipilih siswa lain. Silakan pilih hari atau jam lain.');
            }

            return redirect()->route('siswa.booking.index')->with('success', 'Pengajuan booking berhasil dikirim dengan status Menunggu Konfirmasi.');
        })->name('siswa.booking.store');

        Route::get('/riwayat-booking', function (Request $request) {
            $baseQuery = DB::table('booking_jadwal')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                ->where('id_siswa', auth_id())
                ->select('booking_jadwal.*', 'guru_bk.nama_guru', 'status_booking_master.nama_status as status_booking', 'status_booking_master.warna as warna_status_booking');

            $totalItems = (clone $baseQuery)->count();
            $approvedCount = (clone $baseQuery)->where('booking_jadwal.id_status_booking', 'ST003')->count();
            $pendingCount = (clone $baseQuery)->where('booking_jadwal.id_status_booking', 'ST002')->count();

            if ($request->filled('status')) {
                $baseQuery->where('booking_jadwal.id_status_booking', $request->status);
            }
            if ($request->filled('q')) {
                $q = $request->q;
                $baseQuery->where(function ($query) use ($q) {
                    $query->where('booking_jadwal.id_booking', 'like', "%{$q}%")
                          ->orWhere('guru_bk.nama_guru', 'like', "%{$q}%")
                          ->orWhere('booking_jadwal.jenis_konseling', 'like', "%{$q}%");
                });
            }

            $items = $baseQuery
                ->latest('booking_jadwal.created_at')
                ->orderBy('guru_bk.nama_guru')
                ->paginate(10);

            $selectedBooking = null;
            if ($request->filled('detail')) {
                $selectedBooking = DB::table('booking_jadwal')
                    ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                    ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                    ->where('booking_jadwal.id_siswa', auth_id())
                    ->where('booking_jadwal.id_booking', $request->detail)
                    ->select('booking_jadwal.*', 'guru_bk.nama_guru', 'status_booking_master.nama_status as status_booking', 'status_booking_master.warna as warna_status_booking')
                    ->first();
            }
            return view('siswa.booking_history', compact('items', 'totalItems', 'approvedCount', 'pendingCount', 'selectedBooking'));
        })->name('siswa.booking.index');

        Route::get('/isi-kuesioner', function () {
            $questions = DB::table('data_kuesioner')->where('aktif', true)->orderBy('id_kuesioner')->get();
            $items = DB::table('hasil_kuesioner')
                ->where('id_siswa', auth_id())
                ->latest('created_at')
                ->orderBy('id_hasil_kuesioner')
                ->paginate(3, ['*'], 'riwayat');
            return view('siswa.kuesioner_fill', compact('questions', 'items'));
        })->name('siswa.kuesioner');

        Route::post('/isi-kuesioner', function (Request $r) {
            $answers = $r->input('answers', []);
            $questions = DB::table('data_kuesioner')->where('aktif', true)->orderBy('id_kuesioner')->get();
            $questionIds = $questions->pluck('id_kuesioner')->all();
            if (! $questionIds) {
                return back()->with('error', 'Belum ada pertanyaan kuesioner yang aktif.');
            }
            if (count($answers) !== count($questionIds) || array_diff($questionIds, array_keys($answers))) {
                return back()->withInput()->with('error', 'Semua pertanyaan wajib diisi.');
            }

            $score = 0;
            foreach ($questions as $question) {
                $value = filter_var($answers[$question->id_kuesioner], FILTER_VALIDATE_INT);
                if ($value === false || $value < 1 || $value > 5) {
                    return back()->withInput()->with('error', 'Jawaban kuesioner tidak valid.');
                }
                $score += $value * (int) $question->bobot;
            }

            DB::transaction(function () use ($r, $answers, $questions, $score) {
                $resultId = make_id('KQ', 'hasil_kuesioner', 'id_hasil_kuesioner');
                DB::table('hasil_kuesioner')->insert([
                    'id_hasil_kuesioner' => $resultId,
                    'id_siswa' => auth_id(),
                    'skor_jawaban' => $score,
                    'catatan_tambahan' => $r->catatan_tambahan,
                    'created_at' => now(),
                ]);

                foreach ($questions as $question) {
                    $answer = (int) $answers[$question->id_kuesioner];
                    DB::table('detail_hasil_kuesioner')->insert([
                        'id_hasil_kuesioner' => $resultId,
                        'id_kuesioner' => $question->id_kuesioner,
                        'jawaban' => (string) $answer,
                        'skor' => $answer * (int) $question->bobot,
                    ]);
                }
            });

            return back()->with('success', 'Kuesioner berhasil dikirim. Skor yang diperoleh: ' . $score);
        })->name('siswa.kuesioner.store');

        Route::get('/konseling-chat-e-curhat', function (Request $request) {
            $gurus = DB::table('guru_bk')->orderBy('nama_guru')->get();
            $kuesioner = DB::table('hasil_kuesioner')
                ->where('id_siswa', auth_id())
                ->latest('created_at')
                ->get();

            $rooms = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->where('obrolan.id_siswa', auth_id())
                ->where('obrolan.status_room', 'Aktif')
                ->select('obrolan.*', 'siswa.nama_siswa', 'siswa.kelas', 'guru_bk.nama_guru',
                    DB::raw("(select max(case when opsi_anonim = 1 then 1 else 0 end) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa') as is_anonim"),
                    DB::raw("(select isi_pesan from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_message"),
                    DB::raw("(select lampiran_nama from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_attachment_name"),
                    DB::raw("(select dikirim_pada from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_time")
                )
                ->orderByDesc(DB::raw("(select max(dikirim_pada) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan)"))
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy('guru_bk.nama_guru')
                ->get();

            $activeRoom = null;
            if ($request->filled('room')) {
                $activeRoom = $rooms->firstWhere('id_obrolan', $request->room);
            }
            if (! $activeRoom && $rooms->count() > 0) {
                $activeRoom = $rooms->first();
            }

            $messages = collect();
            if ($activeRoom) {
                DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->where('pengirim', 'Guru')
                    ->update(['is_read' => true]);

                $messages = DB::table('pesan_obrolan')
                    ->where('id_obrolan', $activeRoom->id_obrolan)
                    ->orderBy('dikirim_pada')
                    ->get();
            }

            $chatClosed = now()->hour >= 21;

            return view('chat.start', compact('gurus', 'kuesioner', 'rooms', 'activeRoom', 'messages', 'chatClosed'));
        })->name('chat.start');

        Route::post('/konseling-chat-e-curhat', function (Request $r) {
            if (now()->hour >= 21) {
                return back()
                    ->withInput()
                    ->with('error', 'Batas waktu obrolan telah berakhir. Obrolan baru dapat dibuat kembali sebelum pukul 21.00 WIB.');
            }

            $d = $r->validate([
                'id_guru' => 'required|exists:guru_bk,id_guru',
                'opsi_chat' => 'required|in:0,1',
                'opsi_anonim' => 'required|in:0,1',
                'isi_pesan' => 'nullable|string|required_without:lampiran',
                'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt|max:2048',
            ]);

            $lampiranChat = $r->hasFile('lampiran')
                ? Lampiran::simpan($r->file('lampiran'))
                : null;

            $id = make_id('RM', 'obrolan', 'id_obrolan');
            DB::table('obrolan')->insert([
                'id_obrolan' => $id,
                'id_siswa' => auth_id(),
                'id_guru' => $d['id_guru'],
                'opsi_chat' => $d['opsi_chat'],
                'status_room' => 'Aktif',
                'dibuat_pada' => now(),
            ]);

            DB::table('pesan_obrolan')->insert([
                'id_obrolan' => $id,
                'opsi_anonim' => $d['opsi_anonim'],
                'pengirim' => 'Siswa',
                'isi_pesan' => $d['isi_pesan'] ?? '',
                'lampiran' => $lampiranChat,
                'lampiran_nama' => $r->hasFile('lampiran') ? $r->file('lampiran')->getClientOriginalName() : null,
                'dikirim_pada' => now(),
                'is_read' => false,
            ]);

            return redirect()->route('chat.room', $id)->with('success', 'Pesan berhasil dikirim dan diteruskan ke Guru BK.');
        })->name('chat.start.store');
    });

    /*
    |--------------------------------------------------------------------------
    | CHAT SHARED - siswa dan guru bk
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:siswa,guru_bk')->group(function () {
        Route::get('/riwayat-obrolan', function (Request $request) {
            $opsiRiwayat = $request->input('opsi', 'konseling');
            $pencarianRiwayat = trim((string) $request->input('q', ''));

            $historyCounts = DB::table('obrolan')
                ->when(auth_role() === 'siswa', fn($q) => $q->where('id_siswa', auth_id()))
                ->when(auth_role() === 'guru_bk', fn($q) => $q->where('id_guru', auth_id()))
                ->where('status_room', 'Selesai')
                ->selectRaw('COUNT(*) as total')
                ->selectRaw('SUM(CASE WHEN opsi_chat = 0 THEN 1 ELSE 0 END) as konseling')
                ->selectRaw('SUM(CASE WHEN opsi_chat = 1 THEN 1 ELSE 0 END) as ecurhat')
                ->first();

            $rooms = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->select('obrolan.*', 'siswa.nama_siswa', 'siswa.kelas', 'guru_bk.nama_guru',
                    DB::raw("(select max(case when opsi_anonim = 1 then 1 else 0 end) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa') as is_anonim"),
                    DB::raw("(select isi_pesan from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_message"),
                    DB::raw("(select lampiran_nama from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_attachment_name"),
                    DB::raw("(select dikirim_pada from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan order by dikirim_pada desc limit 1) as last_time"),
                    DB::raw("(select count(*) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan) as total_messages")
                )
                ->when(auth_role() === 'siswa', fn($q) => $q->where('obrolan.id_siswa', auth_id()))
                ->when(auth_role() === 'guru_bk', fn($q) => $q->where('obrolan.id_guru', auth_id()))
                ->where('obrolan.status_room', 'Selesai')
                ->when(auth_role() === 'siswa', function ($query) use ($opsiRiwayat) {
                    $query->where('obrolan.opsi_chat', $opsiRiwayat === 'ecurhat');
                })
                ->when($pencarianRiwayat !== '', function ($query) use ($pencarianRiwayat) {
                    $query->where(function ($searchQuery) use ($pencarianRiwayat) {
                        $searchQuery->where('obrolan.id_obrolan', 'like', "%{$pencarianRiwayat}%")
                            ->orWhere('guru_bk.nama_guru', 'like', "%{$pencarianRiwayat}%")
                            ->orWhere(function ($namaQuery) use ($pencarianRiwayat) {
                                // Nama siswa pada obrolan anonim tidak boleh dapat ditebak
                                // Guru BK melalui hasil pencarian.
                                $namaQuery->where('siswa.nama_siswa', 'like', "%{$pencarianRiwayat}%")
                                    ->when(auth_role() === 'guru_bk', fn ($q) => $q->whereNotExists(function ($anonimQuery) {
                                        $anonimQuery->select(DB::raw(1))
                                            ->from('pesan_obrolan')
                                            ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                                            ->where('pesan_obrolan.pengirim', 'Siswa')
                                            ->where('pesan_obrolan.opsi_anonim', true);
                                    }));
                            })
                            ->orWhereRaw("DATE_FORMAT(obrolan.dibuat_pada, '%d-%m-%Y') LIKE ?", ["%{$pencarianRiwayat}%"])
                            ->orWhereExists(function ($messageQuery) use ($pencarianRiwayat) {
                                $messageQuery->select(DB::raw(1))
                                    ->from('pesan_obrolan')
                                    ->whereColumn('pesan_obrolan.id_obrolan', 'obrolan.id_obrolan')
                                    ->where(function ($messageSearch) use ($pencarianRiwayat) {
                                        $messageSearch->where('pesan_obrolan.isi_pesan', 'like', "%{$pencarianRiwayat}%")
                                            ->orWhere('pesan_obrolan.lampiran_nama', 'like', "%{$pencarianRiwayat}%");
                                    });
                            });
                    });
                })
                ->orderByDesc('obrolan.ditutup_pada')
                ->orderByDesc('obrolan.dibuat_pada')
                ->orderBy(auth_role() === 'siswa' ? 'guru_bk.nama_guru' : 'siswa.nama_siswa')
                ->paginate(auth_role() === 'siswa' ? 1000 : 10)
                ->withQueryString();

            $selectedRoom = null;
            if ($request->filled('room')) {
                $selectedRoom = $rooms->getCollection()->firstWhere('id_obrolan', $request->room);
            }
            if (! $selectedRoom && $rooms->count() > 0) {
                $selectedRoom = $rooms->first();
            }

            $selectedMessages = collect();
            if ($selectedRoom) {
                $selectedMessages = DB::table('pesan_obrolan')
                    ->where('id_obrolan', $selectedRoom->id_obrolan)
                    ->orderBy('dikirim_pada')
                    ->get();
            }

            return view('chat.history', compact('rooms', 'selectedRoom', 'selectedMessages', 'historyCounts', 'opsiRiwayat', 'pencarianRiwayat'));
        })->name('chat.history');

        Route::get('/obrolan/{id}', function ($id) {
            $room = DB::table('obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->where('id_obrolan', $id)
                ->select('obrolan.*', 'siswa.nama_siswa', 'siswa.kelas', 'guru_bk.nama_guru', DB::raw("(select max(case when opsi_anonim = 1 then 1 else 0 end) from pesan_obrolan where pesan_obrolan.id_obrolan = obrolan.id_obrolan and pengirim = 'Siswa') as is_anonim"))
                ->first();

            abort_if(! $room, 404);

            if (auth_role() === 'siswa') abort_unless($room->id_siswa === auth_id(), 403);
            if (auth_role() === 'guru_bk') abort_unless($room->id_guru === auth_id(), 403);

            if (auth_role() === 'guru_bk') {
                DB::table('pesan_obrolan')->where('id_obrolan', $id)->where('pengirim', 'Siswa')->update(['is_read' => true]);
            } elseif (auth_role() === 'siswa') {
                DB::table('pesan_obrolan')->where('id_obrolan', $id)->where('pengirim', 'Guru')->update(['is_read' => true]);
            }

            $messages = DB::table('pesan_obrolan')->where('id_obrolan', $id)->orderBy('dikirim_pada')->get();
            return view('chat.room', compact('room', 'messages'));
        })->name('chat.room');


        Route::post('/obrolan/{id}/privasi', function (Request $r, $id) {
            $d = $r->validate([
                'opsi_anonim' => 'required|in:0,1',
            ]);

            abort_unless(auth_role() === 'siswa', 403);

            $room = DB::table('obrolan')->where('id_obrolan', $id)->first();
            abort_unless($room && $room->id_siswa === auth_id(), 403);

            DB::table('pesan_obrolan')
                ->where('id_obrolan', $id)
                ->where('pengirim', 'Siswa')
                ->update([
                    'opsi_anonim' => (int) $d['opsi_anonim'],
                ]);

            return back()->with('success', $d['opsi_anonim'] ? 'Privasi obrolan diubah menjadi Anonim.' : 'Privasi obrolan diubah menjadi Open Identity.');
        })->name('chat.privacy.update');

        Route::post('/obrolan/{id}', function (Request $r, $id) {
            $r->validate([
                'isi_pesan' => 'nullable|string|required_without:lampiran',
                'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt|max:2048',
            ], [
                'isi_pesan.required_without' => 'Tulis pesan atau pilih lampiran terlebih dahulu.',
                'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
                'lampiran.mimes' => 'Format lampiran harus berupa gambar, PDF, Word, Excel, atau TXT.',
            ]);
            $room = DB::table('obrolan')->where('id_obrolan', $id)->first();
            abort_if(! $room, 404);

            if (auth_role() === 'siswa') abort_unless($room->id_siswa === auth_id(), 403);
            if (auth_role() === 'guru_bk') abort_unless($room->id_guru === auth_id(), 403);

            if (auth_role() === 'siswa' && now()->hour >= 21) {
                return back()
                    ->withInput()
                    ->with('error', 'Batas waktu obrolan telah berakhir. Pesan dapat dikirim kembali sebelum pukul 21.00 WIB.');
            }

            if ($room->status_room === 'Selesai') {
                return back()
                    ->withInput()
                    ->with('error', 'Obrolan sudah diakhiri. Pesan tidak bisa dikirim.');
            }

            $lampiranChat = $r->hasFile('lampiran')
                ? Lampiran::simpan($r->file('lampiran'))
                : null;

            DB::table('pesan_obrolan')->insert([
                'id_obrolan' => $id,
                'opsi_anonim' => auth_role() === 'siswa' ? $r->has('opsi_anonim') : false,
                'pengirim' => auth_role() === 'siswa' ? 'Siswa' : 'Guru',
                'isi_pesan' => $r->isi_pesan ?? '',
                'lampiran' => $lampiranChat,
                'lampiran_nama' => $r->hasFile('lampiran') ? $r->file('lampiran')->getClientOriginalName() : null,
                'dikirim_pada' => now(),
                'is_read' => false,
            ]);

            if (auth_role() === 'guru_bk') {
                $route = $room->opsi_chat ? 'guru.respon.ecurhat' : 'guru.respon.konseling';
                return redirect()->route($route, $id)->with('success', 'Pesan berhasil dikirim.');
            }

            return back()->with('success', 'Pesan berhasil dikirim.');
        })->name('chat.send');
    });
});
