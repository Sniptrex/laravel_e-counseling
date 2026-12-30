@extends('layouts.app')
@section('content')
@if($role === 'admin')
    <div class="mb-4">
        <div style="font-size:34px;font-weight:bold;line-height:1.15">Selamat Pagi Admin</div>
        <div style="font-size:21px;color:#5d6d70;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
        <div style="font-size:21px;color:#5d6d70;margin-top:22px">Ringkasan data user pada sistem.</div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat d-flex align-items-center gap-3">
                <div class="mock-menu-icon" style="width:58px;height:58px;font-size:28px"><i class="bi bi-people"></i></div>
                <div>
                    <small>Total User</small>
                    <h2>{{ $stats['siswa'] + $stats['guru'] + $stats['admin'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat d-flex align-items-center gap-3">
                <div class="mock-menu-icon" style="width:58px;height:58px;font-size:28px"><i class="bi bi-mortarboard"></i></div>
                <div>
                    <small>Total Guru</small>
                    <h2>{{ $stats['guru'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat d-flex align-items-center gap-3">
                <div class="mock-menu-icon" style="width:58px;height:58px;font-size:28px"><i class="bi bi-person"></i></div>
                <div>
                    <small>Total Siswa</small>
                    <h2>{{ $stats['siswa'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat d-flex align-items-center gap-3">
                <div class="mock-menu-icon" style="width:58px;height:58px;font-size:28px"><i class="bi bi-person-badge"></i></div>
                <div>
                    <small>Total Admin</small>
                    <h2>{{ $stats['admin'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="cardx">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <div class="mock-panel-title">Aktivitas Login User</div>
                <div class="text-muted small">10 aktivitas login terbaru pada sistem.</div>
            </div>
            <span class="badge rounded-pill text-bg-light border px-3 py-2">
                <i class="bi bi-clock-history me-1"></i> Terbaru
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>ID Login</th>
                        <th>Role</th>
                        <th>IP Address</th>
                        <th>Waktu Login</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($loginActivities as $activity)
                    @php
                        $roleLabel = $activity->role === 'guru_bk' ? 'Guru BK' : ($activity->role === 'siswa' ? 'Siswa' : 'Admin');
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $activity->user_name }}</td>
                        <td>{{ $activity->user_id }}</td>
                        <td><span class="badge text-bg-light border">{{ $roleLabel }}</span></td>
                        <td>{{ $activity->ip_address ?: '-' }}</td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($activity->logged_in_at)->translatedFormat('d M Y') }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->logged_in_at)->format('H:i:s') }} WIB</small>
                        </td>
                        <td>
                            @if(is_null($activity->logged_out_at))
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Logout</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada aktivitas login yang tercatat.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $loginActivities->links('vendor.pagination.custom') }}
    </div>

@elseif($role === 'guru_bk')
    @php
        $ringkasan = [
            ['Total Siswa', $stats['siswa'], 'bi-people', '#d9ece9', '#0f766e'],
            ['Menunggu Konfirmasi', $stats['menunggu'], 'bi-hourglass-split', '#fde6da', '#9a4a1f'],
            ['Jadwal Disetujui', $stats['jadwal_disetujui'], 'bi-calendar-check', '#d9ece9', '#0f766e'],
            ['Laporan Konseling', $stats['laporan'], 'bi-journal-text', '#d9ece9', '#0f766e'],
        ];
        $warnaKelas = ['VII' => '#0f766e', 'VIII' => '#f59e72', 'IX' => '#8cc5bd'];
        $batasVII = $siswaDistribution['VII']['persen'];
        $batasVIII = $batasVII + $siswaDistribution['VIII']['persen'];
        $diagramDistribusi = $totalSiswaTerklasifikasi > 0
            ? "conic-gradient(#0f766e 0% {$batasVII}%, #f59e72 {$batasVII}% {$batasVIII}%, #8cc5bd {$batasVIII}% 100%)"
            : 'conic-gradient(#dfe9e7 0% 100%)';
    @endphp
    <style>
        .guru-dash .cardx,.guru-dash .stat{border-radius:14px}
        .guru-dash .stat{height:100%}
        .guru-dash .stat .mock-menu-icon{width:58px;height:58px;font-size:26px;margin:0;flex:none}
        .guru-dash .stat small{display:block;line-height:1.2}
        .guru-card{display:flex;flex-direction:column}
        .guru-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
        .guru-card-head .mock-panel-title{margin:0;line-height:1.2}
        .guru-card-head .btn{flex:none}
        .guru-dash .guru-terdaftar-content{flex:1}
        .guru-dash .guru-pie{display:flex;align-items:center;justify-content:center}
        .guru-pie-total{width:92px;height:92px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;line-height:1.1}
        .guru-pie-total b{font-size:26px}
        .guru-pie-total span{font-size:14px;color:#5d6d70}
        .guru-kelas{flex:1;min-width:0;display:flex;flex-direction:column;gap:16px}
        .guru-kelas-label{display:flex;justify-content:space-between;flex-wrap:wrap;column-gap:10px;font-size:16px;margin-bottom:5px}
        .guru-track{height:10px;border-radius:999px;background:#eaf1f0;overflow:hidden}
        .guru-track span{display:block;height:100%;border-radius:999px}
        .guru-statistik-kasus .guru-track{height:14px}
        .guru-kosong{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#5d6d70;padding:18px 0}
        .guru-kosong i{font-size:42px;color:#8a9b9b;line-height:1;margin-bottom:10px}
        .guru-chat-tiles{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .guru-chat-tile{display:flex;align-items:center;gap:12px;padding:14px;border-radius:12px;background:#f4f8f7;color:var(--text);text-decoration:none;line-height:1.15}
        .guru-chat-tile:hover{background:#e8f3f1;color:var(--text)}
        .guru-chat-tile i{font-size:26px}
        .guru-chat-tile b{display:block;font-size:24px}
        .guru-chat-tile span{font-size:15px;color:#5d6d70}
        .guru-booking-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 0;border-top:1px solid #eaf1f0;color:var(--text);text-decoration:none}
        .guru-booking-item:first-of-type{border-top:0}
        .guru-booking-item:hover .guru-booking-nama{text-decoration:underline}
        .guru-booking-nama{font-weight:700;line-height:1.25}
        .guru-booking-item small{color:#5d6d70;font-size:15px}
        .guru-booking-item .badge{flex:none;max-width:110px;white-space:normal}
        .guru-dash .guru-status-card,.guru-dash .guru-statistik-kasus{min-height:0}
        @media(max-width:600px){.guru-kelas{flex:1 1 100%}.guru-dash .guru-pie{margin:0 auto}.guru-chat-tile{padding:12px 10px;gap:9px}}
    </style>

    <div class="guru-dash">
    <div class="mb-4">
        <div style="font-size:34px;font-weight:bold;line-height:1.15">Selamat Datang, Guru BK</div>
        <div style="font-size:21px;color:#5d6d70;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>

    <div class="row g-4 mb-4">
        @foreach($ringkasan as [$label, $jumlah, $ikon, $latar, $warna])
            <div class="col-xl-3 col-md-6">
                <div class="stat d-flex align-items-center gap-3">
                    <div class="mock-menu-icon" style="background:{{ $latar }};color:{{ $warna }}"><i class="bi {{ $ikon }}"></i></div>
                    <div>
                        <small>{{ $label }}</small>
                        <h2>{{ $jumlah }}</h2>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="cardx guru-terdaftar-card guru-card h-100">
                <div class="mock-panel-title">Distribusi Siswa Terdaftar</div>
                <div class="guru-terdaftar-content">
                    <div class="guru-pie" style="background:{{ $diagramDistribusi }}">
                        <div class="guru-pie-total"><b>{{ $totalSiswaTerklasifikasi }}</b><span>siswa</span></div>
                    </div>
                    <div class="guru-kelas">
                        @foreach($siswaDistribution as $tingkat => $data)
                            <div>
                                <div class="guru-kelas-label">
                                    <span>Kelas {{ $tingkat }}</span>
                                    <span><b>{{ $data['jumlah'] }} siswa</b> ({{ number_format($data['persen'], 1, ',', '.') }}%)</span>
                                </div>
                                <div class="guru-track"><span style="width:{{ $data['persen'] }}%;background:{{ $warnaKelas[$tingkat] }}"></span></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="cardx guru-jadwal-card guru-card h-100">
                <div class="guru-card-head">
                    <div class="mock-panel-title">Jadwal Pertemuan Hari Ini</div>
                    <a href="{{ route('jadwal.validasi') }}" class="btn btn-sm btn-darkx px-3">Lihat Jadwal</a>
                </div>
                @if($booking->isEmpty())
                    <div class="guru-kosong">
                        <i class="bi bi-calendar2-x"></i>
                        <div>Tidak ada jadwal pertemuan hari ini.</div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Siswa</th><th>Jam</th><th>Status</th></tr></thead>
                            <tbody>
                            @foreach($booking as $b)
                                <tr>
                                    <td>{{ $b->nama_siswa }}</td>
                                    <td>{{ \Carbon\Carbon::parse($b->tgl_rencana_pertemuan)->format('H:i') }}</td>
                                    <td><span class="badge text-bg-{{ $b->warna_status_booking }}">{{ $b->status_booking }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6 d-flex flex-column gap-4">
            <div class="cardx guru-statistik-kasus guru-card flex-grow-1">
                <div class="guru-card-head">
                    <div class="mock-panel-title">Statistik Kategori Kasus</div>
                    <a href="{{ route('guru.kategori') }}" class="btn btn-sm btn-darkx px-3">Detail Kategori</a>
                </div>
                @forelse($kategoriStats as $k)
                    <div class="chart-row">
                        <div class="chart-label">{{ $k->nama_kategori ?: 'Belum Dikategori' }} ({{ $k->total }})</div>
                        <div class="guru-track"><span style="width:{{ round(($k->total / $kategoriMax) * 100) }}%;background:#0f766e"></span></div>
                    </div>
                @empty
                    <div class="guru-kosong">
                        <i class="bi bi-bar-chart"></i>
                        <div>Belum ada laporan konseling berkategori untuk Guru BK ini.</div>
                    </div>
                @endforelse
            </div>

            <div class="cardx guru-status-card">
                <div class="guru-card-head">
                    <div class="mock-panel-title">Obrolan Aktif</div>
                    <a href="{{ route('guru.respon') }}" class="btn btn-sm btn-darkx px-3">Respon Obrolan</a>
                </div>
                <div class="guru-chat-tiles">
                    <a href="{{ route('guru.respon.konseling') }}" class="guru-chat-tile">
                        <i class="bi bi-chat-dots" style="color:#0f766e"></i>
                        <div><b>{{ $chatStatus['konseling'] }}</b><span>Chat Konseling</span></div>
                    </a>
                    <a href="{{ route('guru.respon.ecurhat') }}" class="guru-chat-tile">
                        <i class="bi bi-chat-heart" style="color:#9a4a1f"></i>
                        <div><b>{{ $chatStatus['ecurhat'] }}</b><span>E-Curhat</span></div>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="cardx guru-card h-100">
                <div class="mock-panel-title mb-2">Booking Terbaru</div>
                @forelse($bookingTerbaru as $b)
                    <a href="{{ route('jadwal.detail', $b->id_booking) }}" class="guru-booking-item">
                        <div>
                            <div class="guru-booking-nama">{{ $b->nama_siswa }}</div>
                            <small>{{ $b->kelas }} · {{ $b->jenis_konseling }} · {{ \Carbon\Carbon::parse($b->tgl_rencana_pertemuan)->translatedFormat('d M Y, H:i') }}</small>
                        </div>
                        <span class="badge text-bg-{{ $b->warna }}">{{ $b->nama_status }}</span>
                    </a>
                @empty
                    <div class="guru-kosong">
                        <i class="bi bi-inbox"></i>
                        <div>Belum ada pengajuan booking dari siswa.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    </div>

@else
@php
    $articles = [
        ['Cegah Bullying Pada Siswa', 'https://www.halodoc.com/kesehatan/bullying?srsltid=AfmBOoou3TvL82W8XtBqAhBNalUCFv0NBAYUxHEbbl4E_0Fng-6K3wRl', asset('images/edukasi/bullying.png'), 'Pertemanan', 'Kenali tanda perundungan dan berani mencari bantuan.', 'Halodoc'],
        ['Bahaya Merokok Untuk Siswa', 'https://smccu.unesa.ac.id/post/bahaya-merokok-pada-siswa-dan-remaja-menyusup-diam-diam-ke-tubuh-dan-pikiran', asset('images/edukasi/merokok.png'), 'Kesehatan', 'Pahami dampaknya bagi tubuh dan pikiran remaja.', 'UNESA'],
        ['Narkoba Berbahaya Bagi Tubuh', 'https://ayosehat.kemkes.go.id/bahaya-narkoba-bagi-kesehatan-mental', asset('images/edukasi/narkoba.png'), 'Kesehatan Mental', 'Ketahui risikonya dan cara melindungi diri.', 'Ayo Sehat Kemenkes'],
    ];
@endphp
<style>
    .student-stat-card{display:flex;align-items:center;gap:16px;padding:20px 22px;border:1px solid #dfe9e7;border-radius:22px;background:#fff;min-height:118px;box-shadow:0 1px 4px rgba(0,0,0,.03)}
    .student-stat-icon{width:58px;height:58px;min-width:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:bold;flex:0 0 58px}
    .student-stat-content{display:flex;flex-direction:column;justify-content:center;line-height:1.18}
    .student-stat-card h6{margin:2px 0 0;font-size:18px;color:#5d6d70;font-weight:500;line-height:1.2}
    .student-stat-card .count{font-size:24px;font-weight:700;color:#1f2a2e;line-height:1}
    .student-panel{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(19,78,74,.04);height:100%}
    .student-panel-tight{padding:18px 22px}
    .student-panel-title{font-size:24px;font-weight:700;line-height:1.2;margin-bottom:4px}
    .student-panel-sub{font-size:16px;color:#5d6d70;margin-bottom:16px}
    .search-light{background:#f4f8f7;border:1px solid #dfe9e7;border-radius:12px;padding:11px 14px;font-size:16px;width:100%}
    .student-booking-table{width:100%;border-collapse:separate;border-spacing:0;font-size:17px;overflow:hidden;border-radius:12px}
    .student-booking-table th{background:#0f766e;color:#fff;padding:12px 14px;font-weight:700}
    .student-booking-table th:first-child{border-top-left-radius:10px}.student-booking-table th:last-child{border-top-right-radius:10px}
    .student-booking-table td{padding:14px;border-bottom:1px solid #eaf1f0;vertical-align:top}
    .student-booking-table tr:last-child td{border-bottom:none}
    .student-status{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:4px 10px;
        border-radius:10px;
        box-sizing:border-box;
        font-size:12px;
        font-weight:700;
        line-height:1.15;
        text-align:center;
        white-space:nowrap;
    }
    .student-status.blue{background:#d9ece9;color:#0f766e}.student-status.yellow{background:#fde6da;color:#9a4a1f}.student-status.green{background:#d9ece9;color:#0f766e}
    .student-action-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .student-quick{border:1px solid #dfe9e7;border-radius:14px;padding:14px 10px;text-align:center;text-decoration:none;color:#1f2a2e;background:#fff;min-height:112px;display:flex;flex-direction:column;justify-content:center}
    .student-quick:hover{background:#e8f3f1;color:#1f2a2e}
    .student-quick i{font-size:28px;color:#0f766e;display:block;margin-bottom:10px}
    .edu{flex:1 0 auto;display:flex;flex-direction:column;gap:12px}
    .edu-geser{flex:1 0 auto;display:flex;min-height:330px;overflow-x:auto;scroll-snap-type:x mandatory;border-radius:14px;background:#134e4a;scrollbar-width:none;overscroll-behavior-x:contain}
    .edu-geser::-webkit-scrollbar{display:none}
    .edu-slide{position:relative;flex:0 0 100%;scroll-snap-align:start;scroll-snap-stop:always;display:flex;flex-direction:column;justify-content:flex-end;align-items:flex-start;padding:20px;overflow:hidden;color:#fff;text-decoration:none;background:#cdeaf5}
    .edu-slide img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 20%;transition:transform .5s ease}
    .edu-slide:hover img{transform:scale(1.04)}
    .edu-slide::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(15,63,60,.96) 0%,rgba(15,63,60,.84) 40%,rgba(15,63,60,0) 66%)}
    .edu-slide>:not(img){position:relative;z-index:1}
    .edu-slide:focus-visible{outline:3px solid #f59e72;outline-offset:-3px}
    .edu-label{padding:4px 12px;margin-bottom:8px;border-radius:999px;background:#f59e72;color:#1f2a2e;font-size:13px;font-weight:700}
    .edu-judul{font-size:21px;font-weight:700;line-height:1.25;color:#fff}
    .edu-ket{margin-top:4px;font-size:15px;line-height:1.4;color:#d9ece9}
    .edu-kaki{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px 12px;width:100%;margin-top:14px}
    .edu-baca{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:10px;background:#fff;color:#134e4a;font-size:15px;font-weight:700}
    .edu-sumber{font-size:13px;color:#d9ece9}
    .edu-pilihan{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
    .edu-pilih{display:flex;flex-direction:column;padding:0;border:2px solid #dfe9e7;border-radius:12px;overflow:hidden;background:#fff;color:#3d4c50;font:inherit;font-size:14px;font-weight:600;line-height:1.25;text-align:left;cursor:pointer;transition:border-color .15s,background .15s}
    .edu-pilih img{width:100%;height:68px;object-fit:cover;object-position:center 30%;background:#cdeaf5}
    .edu-pilih span{padding:8px 10px}
    .edu-pilih:hover{border-color:#a9d2cc}
    .edu-pilih.active{border-color:#0f766e;background:#e8f3f1;color:#134e4a}
    @media(prefers-reduced-motion:reduce){.edu-slide img{transition:none}.edu-slide:hover img{transform:none}}
</style>
<div class="mb-4">
    <div style="font-size:34px;font-weight:700;line-height:1.15">Selamat Datang, Siswa</div>
    <div style="font-size:20px;color:#5d6d70;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#d9ece9;color:#0f766e"><i class="bi bi-list-check"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['booking'] }}</div><h6>Booking Aktif</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#fde6da;color:#9a4a1f"><i class="bi bi-patch-question"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['kuesioner_baru'] }}</div><h6>Kuesioner Baru</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#d9ece9;color:#0f766e"><i class="bi bi-chat-dots"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['chat'] }}</div><h6>Riwayat Obrolan</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#d9ece9;color:#0f766e"><i class="bi bi-chat-square-text"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['chat_aktif'] }}</div><h6>Chat Konseling<br>Tersedia</h6></div>
        </div>
    </div>
</div>
<div class="row g-4 siswa-dash-bawah">
    <div class="col-xl-7">
        <div class="student-panel h-100">
            <div class="student-panel-title">Jadwal & Riwayat Booking</div>
            <div class="student-panel-sub">Pantau pengajuan booking konseling dan jadwal yang akan datang.</div>
            <form method="get" action="{{ route('siswa.booking.index') }}"><input type="search" name="q" class="search-light mb-3" placeholder="Cari jadwal atau riwayat booking..."></form>
            <div class="table-responsive">
                <table class="student-booking-table">
                    <thead>
                        <tr><th>Topik</th><th>Hari/Tanggal</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($booking->take(3) as $b)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $b->jenis_konseling }}</div>
                                <div class="text-muted">Sesi dengan Guru BK {{ $b->nama_guru }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($b->tgl_rencana_pertemuan)->translatedFormat('l, d M Y') }}</td>
                            <td>
                                @php($statusClass = $b->id_status_booking === 'ST003' ? 'blue' : ($b->id_status_booking === 'ST002' ? 'yellow' : ($b->id_status_booking === 'ST001' ? 'green' : 'blue')))
                                <span class="student-status {{ $statusClass }}">{{ $b->status_booking }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada jadwal booking.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('siswa.booking.create') }}" class="btn btn-success px-4" style="background:#0f766e;border-color:#0f766e;border-radius:10px">Ajukan Booking Baru</a>
                <a href="{{ route('siswa.booking.index') }}" class="btn btn-outline-secondary px-4" style="border-radius:10px">Lihat Semua Riwayat</a>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="student-panel student-panel-tight mb-3">
            <div class="student-panel-title">Akses Cepat Siswa</div>
            <div class="student-panel-sub mb-3">Gunakan fitur utama berdasarkan use case pada sistem E-Counseling.</div>
            <div class="student-action-grid">
                <a href="{{ route('siswa.booking.create') }}" class="student-quick"><i class="bi bi-calendar2-plus"></i>Booking Konseling</a>
                <a href="{{ route('siswa.kuesioner') }}" class="student-quick"><i class="bi bi-journal-check"></i>Isi Kuesioner</a>
                <a href="{{ route('chat.start') }}" class="student-quick"><i class="bi bi-chat-square-heart"></i>Konseling Chat<br>/ E-Curhat</a>
            </div>
        </div>
        <div class="student-panel">
            <div class="student-panel-title">Edukasi Digital</div>
            <div class="student-panel-sub">Baca artikel singkat seputar kesehatan mental dan kebiasaan baik siswa.</div>
            <div class="edu">
                <div class="edu-geser" id="eduGeser">
                    @foreach($articles as [$judul, $tautan, $gambar, $label, $ket, $sumber])
                        <a href="{{ $tautan }}" target="_blank" rel="noopener noreferrer" class="edu-slide" draggable="false">
                            <img src="{{ $gambar }}" alt="" draggable="false">
                            <span class="edu-label">{{ $label }}</span>
                            <span class="edu-judul">{{ $judul }}</span>
                            <span class="edu-ket">{{ $ket }}</span>
                            <span class="edu-kaki">
                                <span class="edu-baca">Baca artikel <i class="bi bi-arrow-up-right"></i></span>
                                <span class="edu-sumber">Sumber: {{ $sumber }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
                <div class="edu-pilihan">
                    @foreach($articles as $idx => $article)
                        <button type="button" class="edu-pilih {{ $idx === 0 ? 'active' : '' }}" aria-label="Tampilkan {{ $article[0] }}">
                            <img src="{{ $article[2] }}" alt=""><span>{{ ['Bullying', 'Rokok', 'Narkoba'][$idx] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function(){
    const geser = document.getElementById('eduGeser');
    const pilihan = document.querySelectorAll('.edu-pilih');
    const halus = window.matchMedia('(prefers-reduced-motion:reduce)').matches ? 'auto' : 'smooth';
    pilihan.forEach((tombol, i) => tombol.addEventListener('click', () => geser.scrollTo({left: i * geser.clientWidth, behavior: halus})));
    // Tanda aktif mengikuti slide, baik diklik maupun digeser dengan jari.
    geser.addEventListener('scroll', function(){
        const aktif = Math.round(geser.scrollLeft / geser.clientWidth);
        pilihan.forEach((tombol, i) => tombol.classList.toggle('active', i === aktif));
    }, {passive: true});
})();
</script>
@endif
@endsection
