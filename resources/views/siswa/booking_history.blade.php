@extends('layouts.app')
@section('content')
<style>
    .history-panel{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(19,78,74,.04)}
    .history-search{background:#f4f8f7;border:1px solid #dfe9e7;border-radius:12px;padding:11px 14px;font-size:16px;width:100%}
    .history-filter{background:#fff;border:1px solid #dfe9e7;border-radius:12px;padding:11px 16px;font-size:16px;height:48px;min-width:220px;color:#5d6d70}
    .history-filter-search{display:grid;grid-template-columns:minmax(180px,220px) minmax(0,300px);gap:12px;align-items:center;justify-content:end;margin-left:auto;max-width:100%}
    .history-filter-search .history-filter{order:1}
    .history-filter-search .history-search{order:2;min-width:0;max-width:100%}
    .history-table{width:100%;border-collapse:separate;border-spacing:0}
    .history-table th{background:#0f766e;color:#fff;padding:13px 14px;font-size:16px}
    .history-table th:first-child{border-top-left-radius:10px}.history-table th:last-child{border-top-right-radius:10px}
    .history-table td{padding:14px;border-bottom:1px solid #eaf1f0;vertical-align:middle}
    .history-table th:nth-child(5),
    .history-table td:nth-child(5){text-align:center}
    .history-status{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        width:110px;
        min-height:34px;
        padding:5px 10px;
        border-radius:999px;
        box-sizing:border-box;
        font-size:14px;
        font-weight:700;
        line-height:1;
        text-align:center;
        white-space:nowrap;
    }
    .history-status.pending{background:#fde6da;color:#9a4a1f}.history-status.approved{background:#d9ece9;color:#0f766e}.history-status.done{background:#134e4a;color:#fff}.history-status.rejected{background:#fee2e2;color:#dc2626}
    .history-card-mini{border:1px solid #dfe9e7;border-radius:14px;padding:16px;background:#fff;height:100%}
    .history-detail-btn{border:1px solid #dfe9e7;border-radius:10px;padding:6px 12px;text-decoration:none;color:#3d4c50;font-weight:600;display:inline-block;background:#fff;font-size:14px;line-height:1.2;min-width:84px;text-align:center}
    .history-detail-btn:hover,.history-detail-btn.active{background:#e8f3f1;color:#0f766e;border-color:#a9d2cc}
    .history-layout{display:grid;grid-template-columns:minmax(0,1.45fr) minmax(340px,.85fr);gap:20px;align-items:start}
    .history-layout.no-detail{grid-template-columns:1fr}
    .booking-detail-card{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:28px 28px 18px;box-shadow:0 2px 8px rgba(19,78,74,.04)}
    .booking-detail-title{font-size:24px;font-weight:700;line-height:1.2}
    .detail-title-row{display:flex;align-items:center;gap:10px;margin-bottom:2px}
    .detail-close-icon{width:34px;height:34px;border-radius:10px;border:1px solid #dfe9e7;background:#fff;display:inline-flex;align-items:center;justify-content:center;color:#3d4c50;text-decoration:none;font-size:20px}
    .detail-close-icon:hover{background:#f4f8f7;color:#0f766e}
    .booking-detail-sub{font-size:16px;color:#5d6d70;margin-top:6px;margin-bottom:18px}
    .booking-hero{display:flex;align-items:center;gap:16px;border:1px solid #dfe9e7;border-radius:16px;padding:16px 18px;background:#f4f8f7;margin-bottom:14px}
    .booking-hero-badge{width:56px;height:56px;border-radius:50%;background:#d9ece9;color:#0f766e;display:flex;align-items:center;justify-content:center;font-weight:700}
    .booking-hero-main{font-size:16px;color:#5d6d70}
    .booking-hero-main strong{display:block;font-size:22px;color:#1f2a2e;line-height:1.2}
    .detail-label{font-size:15px;color:#5d6d70;font-weight:700;margin-bottom:6px}
    .detail-box{border:1px solid #dfe9e7;border-radius:12px;padding:12px 16px;font-size:15px;color:#3d4c50;background:#fff;min-height:48px;display:flex;align-items:center}
    .status-chip{display:inline-flex;align-items:center;justify-content:center;padding:6px 16px;border-radius:999px;background:#d9ece9;color:#0f766e;font-weight:700;min-width:108px;font-size:14px}
    @media(max-width:1100px){.history-layout{grid-template-columns:1fr}.history-filter-search{grid-template-columns:1fr;width:100%;margin-left:0}.history-filter,.history-search{width:100%;max-width:100%}}
</style>
<div class="mb-4">
    <div style="font-size:32px;font-weight:700;line-height:1.15">Riwayat Booking</div>
    <div class="subtitle">Lihat seluruh riwayat pengajuan booking konseling beserta statusnya.</div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="history-card-mini"><div class="text-muted">Total Pengajuan</div><div style="font-size:28px;font-weight:700">{{ $totalItems }}</div></div></div>
    <div class="col-md-4"><div class="history-card-mini"><div class="text-muted">Disetujui</div><div style="font-size:28px;font-weight:700">{{ $approvedCount }}</div></div></div>
    <div class="col-md-4"><div class="history-card-mini"><div class="text-muted">Menunggu</div><div style="font-size:28px;font-weight:700">{{ $pendingCount }}</div></div></div>
</div>

<div class="history-layout {{ $selectedBooking ? '' : 'no-detail' }}">
    <div class="history-panel">
        <form class="d-flex flex-wrap justify-content-between gap-3 align-items-center mb-3" method="get" action="{{ route('siswa.booking.index') }}">
            <div class="fw-bold" style="font-size:22px">Daftar Riwayat Booking</div>
            <div class="history-filter-search">
                <select name="status" class="history-filter" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="ST002" {{ request('status') === 'ST002' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="ST003" {{ request('status') === 'ST003' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ST001" {{ request('status') === 'ST001' ? 'selected' : '' }}>Selesai</option>
                    <option value="ST004" {{ request('status') === 'ST004' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <input name="q" value="{{ request('q') }}" type="text" class="history-search" style="max-width:320px" placeholder="Cari riwayat booking...">
            </div>
        </form>
        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>ID Booking</th>
                        <th>Guru BK</th>
                        <th>Hari/Tanggal</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        @php
                            $statusClass = $item->id_status_booking === 'ST002' ? 'pending' : ($item->id_status_booking === 'ST003' ? 'approved' : ($item->id_status_booking === 'ST001' ? 'done' : 'rejected'));
                        @endphp
                        <tr>
                            <td class="fw-bold">{{ $item->id_booking }}</td>
                            <td>{{ $item->nama_guru }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl_rencana_pertemuan)->translatedFormat('l, d M Y') }}<br><small class="text-muted">{{ \Carbon\Carbon::parse($item->tgl_rencana_pertemuan)->format('H:i') }} WIB</small></td>
                            <td>{{ $item->jenis_konseling }}</td>
                            <td>
                                <span class="history-status {{ $statusClass }}">
                                    {{ $item->id_status_booking === 'ST002' ? 'Menunggu' : $item->status_booking }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('siswa.booking.index', array_merge(request()->query(), ['detail' => $item->id_booking])) }}" class="history-detail-btn {{ optional($selectedBooking)->id_booking === $item->id_booking ? 'active' : '' }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada riwayat booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $items->withQueryString()->links('vendor.pagination.custom') }}</div>
    </div>

    @if($selectedBooking)
    <div class="booking-detail-card">
        <div class="detail-title-row">
            <a class="detail-close-icon" href="{{ route('siswa.booking.index', request()->except('detail')) }}" title="Tutup Detail">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="booking-detail-title">Detail Jadwal Booking</div>
        </div>
        <div class="booking-detail-sub">Menampilkan detail jadwal booking beserta status pengajuannya.</div>

        <div class="booking-hero">
            <div class="booking-hero-badge">BK</div>
            <div class="booking-hero-main">
                <strong>{{ $selectedBooking->jenis_konseling }}</strong>
                Booking {{ $selectedBooking->id_booking }}<br>
                Status pengajuan telah dipilih
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <div class="detail-label">Hari/Tanggal</div>
                <div class="detail-box">{{ \Carbon\Carbon::parse($selectedBooking->tgl_rencana_pertemuan)->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="col-12">
                <div class="detail-label">Waktu</div>
                <div class="detail-box">{{ \Carbon\Carbon::parse($selectedBooking->tgl_rencana_pertemuan)->format('H:i') }} - {{ \Carbon\Carbon::parse($selectedBooking->tgl_rencana_pertemuan)->copy()->addMinutes(30)->format('H:i') }} WIB</div>
            </div>
            <div class="col-12">
                <div class="detail-label">Guru BK</div>
                <div class="detail-box">{{ $selectedBooking->nama_guru }}</div>
            </div>
            <div class="col-12">
                <div class="detail-label">Status Pengajuan</div>
                <div class="status-chip">{{ $selectedBooking->status_booking }}</div>
            </div>
            @if($selectedBooking->id_status_booking === 'ST004')
            <div class="col-12">
                <div class="detail-label">Catatan Penolakan</div>
                <div class="detail-box">{{ $selectedBooking->alasan_penolakan ?: 'Tidak ada catatan penolakan.' }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
