@extends('layouts.app')
@section('content')
@if($role === 'admin')
    <div class="mb-4">
        <div style="font-size:34px;font-weight:bold;line-height:1.15">Selamat Pagi Admin</div>
        <div style="font-size:21px;color:#6b7280;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
        <div style="font-size:21px;color:#6b7280;margin-top:22px">Ringkasan data user pada sistem.</div>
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
    <div class="mb-4">
        <div style="font-size:34px;font-weight:bold;line-height:1.15">Selamat Datang, Guru BK</div>
        <div style="font-size:21px;color:#6b7280;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6 col-lg-12">
            <div class="cardx guru-terdaftar-card">
                <div class="mock-panel-title">Distribusi Siswa Terdaftar</div>
                <div class="guru-terdaftar-content">
                    @php
                        $persenVII = $siswaDistribution['VII']['persen'];
                        $persenVIII = $siswaDistribution['VIII']['persen'];
                        $batasVII = $persenVII;
                        $batasVIII = $persenVII + $persenVIII;
                        $diagramDistribusi = $totalSiswaTerklasifikasi > 0
                            ? "conic-gradient(#18b900 0% {$batasVII}%, #ef233c {$batasVII}% {$batasVIII}%, #4169e1 {$batasVIII}% 100%)"
                            : 'conic-gradient(#e5e7eb 0% 100%)';
                    @endphp
                    <div class="guru-pie" style="background:{{ $diagramDistribusi }}" title="Total {{ $totalSiswaTerklasifikasi }} siswa"></div>
                    <div class="guru-legend">
                        <div><span class="legend-dot" style="background:#18b900"></span>Kelas VII: {{ number_format($siswaDistribution['VII']['persen'], 1, ',', '.') }}% ({{ $siswaDistribution['VII']['jumlah'] }} siswa)</div>
                        <div><span class="legend-dot" style="background:#ef233c"></span>Kelas VIII: {{ number_format($siswaDistribution['VIII']['persen'], 1, ',', '.') }}% ({{ $siswaDistribution['VIII']['jumlah'] }} siswa)</div>
                        <div><span class="legend-dot" style="background:#4169e1"></span>Kelas IX: {{ number_format($siswaDistribution['IX']['persen'], 1, ',', '.') }}% ({{ $siswaDistribution['IX']['jumlah'] }} siswa)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-12">
            <div class="cardx guru-jadwal-card">
                <div class="mock-panel-title mb-3 jadwal-title-nowrap">Jadwal Pertemuan Hari Ini</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Siswa</th><th>Jam</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($booking as $b)
                            <tr>
                                <td>{{ $b->nama_siswa }}</td>
                                <td>{{ \Carbon\Carbon::parse($b->tgl_rencana_pertemuan)->format('H:i') }}</td>
                                <td>{{ $b->status_booking }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada jadwal pertemuan hari ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('jadwal.validasi') }}" class="btn btn-sm btn-darkx mt-3 px-4">Lihat Jadwal</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7 col-lg-12">
            <div class="cardx guru-statistik-kasus">
                <div class="mock-panel-title">Statistik Kategori Kasus</div>
                @forelse($kategoriStats as $k)
                    <div class="chart-row">
                        <div class="chart-label">{{ $k->nama_kategori ?: 'Belum Dikategori' }} ({{ $k->total }})</div>
                        <span class="chart-bar" style="width:{{ max(12, round(($k->total / $kategoriMax) * 100)) }}%"></span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">Belum ada laporan konseling berkategori untuk Guru BK ini.</div>
                @endforelse
                <a href="{{ route('guru.kategori') }}" class="btn btn-sm btn-darkx px-5 mt-2">Detail Kategori</a>
            </div>
        </div>

        <div class="col-xl-5 col-lg-12">
            <div class="cardx guru-status-card">
                <div class="mock-panel-title">Status Konseling dan E-Curhat</div>
                <p>1. Chat Konseling Aktif : <b>{{ $chatStatus['konseling'] }}</b></p>
                <p>2. Chat E-Curhat Aktif : <b>{{ $chatStatus['ecurhat'] }}</b></p>
                <a href="{{ route('guru.respon') }}" class="btn btn-sm btn-darkx px-4">Respon Obrolan</a>
            </div>
        </div>
    </div>

@else
@php
    $articles = [
        ['Cegah Bullying Pada Siswa', 'https://www.halodoc.com/kesehatan/bullying?srsltid=AfmBOoou3TvL82W8XtBqAhBNalUCFv0NBAYUxHEbbl4E_0Fng-6K3wRl', asset('images/edukasi/bullying.png')],
        ['Bahaya Merokok Untuk Siswa', 'https://smccu.unesa.ac.id/post/bahaya-merokok-pada-siswa-dan-remaja-menyusup-diam-diam-ke-tubuh-dan-pikiran', asset('images/edukasi/merokok.png')],
        ['Narkoba Berbahaya Bagi Tubuh', 'https://ayosehat.kemkes.go.id/bahaya-narkoba-bagi-kesehatan-mental', asset('images/edukasi/narkoba.png')],
    ];
@endphp
<style>
    .student-stat-card{display:flex;align-items:center;gap:16px;padding:20px 22px;border:1px solid #f0f0f0;border-radius:22px;background:#fff;min-height:118px;box-shadow:0 1px 4px rgba(0,0,0,.03)}
    .student-stat-icon{width:58px;height:58px;min-width:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:bold;flex:0 0 58px}
    .student-stat-content{display:flex;flex-direction:column;justify-content:center;line-height:1.18}
    .student-stat-card h6{margin:2px 0 0;font-size:18px;color:#5d6b86;font-weight:500;line-height:1.2}
    .student-stat-card .count{font-size:24px;font-weight:700;color:#101828;line-height:1}
    .student-panel{background:#fff;border:1px solid #efefef;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(15,23,42,.04);height:100%}
    .student-panel-tight{padding:18px 22px}
    .student-panel-title{font-size:24px;font-weight:700;line-height:1.2;margin-bottom:4px}
    .student-panel-sub{font-size:16px;color:#667085;margin-bottom:16px}
    .search-light{background:#f8fafc;border:1px solid #e7ebf3;border-radius:12px;padding:11px 14px;font-size:16px;width:100%}
    .student-booking-table{width:100%;border-collapse:separate;border-spacing:0;font-size:17px;overflow:hidden;border-radius:12px}
    .student-booking-table th{background:#2342cc;color:#fff;padding:12px 14px;font-weight:700}
    .student-booking-table th:first-child{border-top-left-radius:10px}.student-booking-table th:last-child{border-top-right-radius:10px}
    .student-booking-table td{padding:14px;border-bottom:1px solid #eef2f7;vertical-align:top}
    .student-booking-table tr:last-child td{border-bottom:none}
    .student-status{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        max-width:78px;
        padding:3px 6px;
        border-radius:10px;
        box-sizing:border-box;
        font-size:10px;
        font-weight:700;
        line-height:1.15;
        text-align:center;
        white-space:normal;
        overflow-wrap:normal;
    }
    .student-status.blue{background:#dbeafe;color:#3156d3}.student-status.yellow{background:#ffe7a6;color:#ad7e00}.student-status.green{background:#dcfce7;color:#15803d}
    .student-action-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .student-quick{border:1px solid #e7ebf3;border-radius:14px;padding:14px 10px;text-align:center;text-decoration:none;color:#111827;background:#fff;min-height:112px;display:flex;flex-direction:column;justify-content:center}
    .student-quick:hover{background:#f8fbff;color:#111827}
    .student-quick i{font-size:28px;color:#3454e4;display:block;margin-bottom:10px}
    .article-pill{background:#3156d3;color:#fff;border-radius:999px;padding:9px 15px;font-size:15px;display:block;margin-bottom:12px;text-decoration:none}
    .article-pill:hover{color:#fff;filter:brightness(.96)}
    .edu-info-row{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-top:14px}
    .edu-info-text{font-size:15px;line-height:1.7;color:#667085;max-width:250px;padding-top:0;margin-top:0}
    .edu-visual-wrap{display:flex;flex-direction:column;align-items:flex-start;gap:10px}
    .edu-carousel-frame{width:158px;height:118px;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;background:#f8fafc;display:flex;align-items:center;justify-content:center}
    .edu-carousel-frame img{width:100%;height:100%;object-fit:cover;display:block}
    .edu-carousel-nav{display:flex;gap:18px;color:#667085;font-size:26px;justify-content:space-between;width:158px}
    .edu-carousel-nav button{background:none;border:none;padding:0;line-height:1;color:#667085;display:flex;align-items:center;justify-content:center}
    .edu-carousel-nav button:hover{color:#3156d3}
    @media (max-width: 991px){
        .edu-info-row{align-items:flex-start;flex-direction:column}
        .edu-visual-wrap{align-items:flex-start}
        .edu-info-text{padding-top:0;max-width:none}
    }
</style>
<div class="mb-4">
    <div style="font-size:34px;font-weight:700;line-height:1.15">Selamat Datang, Siswa</div>
    <div style="font-size:20px;color:#6b7280;margin-top:6px">{{ now()->translatedFormat('l, d F Y') }}</div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#dbeafe;color:#3454e4"><i class="bi bi-list-check"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['booking'] }}</div><h6>Booking Aktif</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#ffe4ef;color:#ef4b8a"><i class="bi bi-patch-question"></i></div>
            <div class="student-stat-content"><div class="count">{{ max(1, $stats['kuesioner']) }}</div><h6>Kuesioner Baru</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#dcfce7;color:#16a34a"><i class="bi bi-chat-dots"></i></div>
            <div class="student-stat-content"><div class="count">{{ $stats['chat'] }}</div><h6>Riwayat Obrolan</h6></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="student-stat-card">
            <div class="student-stat-icon" style="background:#efe6ff;color:#8b5cf6"><i class="bi bi-chat-square-text"></i></div>
            <div class="student-stat-content"><div class="count">{{ max(1, $stats['chat_aktif']) }}</div><h6>Chat Konseling<br>Tersedia</h6></div>
        </div>
    </div>
</div>
<div class="row g-4 align-items-start">
    <div class="col-xl-7">
        <div class="student-panel h-100">
            <div class="student-panel-title">Jadwal & Riwayat Booking</div>
            <div class="student-panel-sub">Pantau pengajuan booking konseling dan jadwal yang akan datang.</div>
            <input type="text" class="search-light mb-3" placeholder="Cari jadwal atau riwayat booking...">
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
                <a href="{{ route('siswa.booking.create') }}" class="btn btn-success px-4" style="background:#0ea51a;border-color:#0ea51a;border-radius:10px">Ajukan Booking Baru</a>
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
            <div class="student-panel-sub">Beberapa artikel tentang edukasi untuk siswa.</div>
            @foreach($articles as $idx => $article)
                <a href="{{ $article[1] }}" target="_blank" rel="noopener noreferrer" class="article-pill" data-edu-target="{{ $idx }}">{{ $article[0] }}</a>
            @endforeach
            <div class="edu-info-row">
                <div class="edu-info-text">Baca informasi singkat mengenai dukungan kesehatan mental, kebiasaan baik, dan motivasi belajar siswa.</div>
                <div class="edu-visual-wrap">
                    <div class="edu-carousel-frame">
                        <a id="eduCarouselLink" href="{{ $articles[0][1] }}" target="_blank" rel="noopener noreferrer">
                            <img id="eduCarouselImage" src="{{ $articles[0][2] }}" alt="Edukasi Digital">
                        </a>
                    </div>
                    <div class="edu-carousel-nav">
                        <button type="button" id="eduPrev"><i class="bi bi-chevron-left"></i></button>
                        <button type="button" id="eduNext"><i class="bi bi-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function(){
    const eduItems = @json($articles);
    let eduIndex = 0;
    const img = document.getElementById('eduCarouselImage');
    const link = document.getElementById('eduCarouselLink');
    const pills = document.querySelectorAll('[data-edu-target]');
    function renderEdu(index){
        const item = eduItems[index];
        if(!item || !img || !link) return;
        img.src = item[2];
        img.alt = item[0];
        link.href = item[1];
        pills.forEach((pill, i) => pill.style.opacity = i === index ? '1' : '0.88');
    }
    document.getElementById('eduPrev')?.addEventListener('click', function(){
        eduIndex = (eduIndex - 1 + eduItems.length) % eduItems.length;
        renderEdu(eduIndex);
    });
    document.getElementById('eduNext')?.addEventListener('click', function(){
        eduIndex = (eduIndex + 1) % eduItems.length;
        renderEdu(eduIndex);
    });
    pills.forEach((pill, i) => pill.addEventListener('mouseenter', function(){ eduIndex = i; renderEdu(eduIndex); }));
    renderEdu(0);
})();
</script>
@endif
@endsection
