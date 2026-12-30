@extends('layouts.app')
@section('content')
<style>
    .booking-detail-card{background:#fff;border:1px solid #efefef;border-radius:18px;padding:28px 28px 18px;box-shadow:0 2px 8px rgba(15,23,42,.04);max-width:720px}
    .booking-detail-title{font-size:28px;font-weight:700;line-height:1.2}
    .booking-detail-sub{font-size:16px;color:#667085;margin-top:6px;margin-bottom:18px}
    .booking-hero{display:flex;align-items:center;gap:16px;border:1px solid #dbe3ee;border-radius:16px;padding:16px 18px;background:#fbfcfe;margin-bottom:14px}
    .booking-hero-badge{width:56px;height:56px;border-radius:50%;background:#c9f3dd;color:#15915d;display:flex;align-items:center;justify-content:center;font-weight:700}
    .booking-hero-main{font-size:16px;color:#667085}
    .booking-hero-main strong{display:block;font-size:28px;color:#1f2937;line-height:1.2}
    .detail-label{font-size:15px;color:#667085;font-weight:700;margin-bottom:6px}
    .detail-box{border:1px solid #dbe3ee;border-radius:12px;padding:12px 16px;font-size:15px;color:#344054;background:#fff;min-height:48px;display:flex;align-items:center}
    .status-chip{display:inline-flex;align-items:center;justify-content:center;padding:9px 22px;border-radius:999px;background:#dbeafe;color:#3156d3;font-weight:700;min-width:130px}
</style>
<div class="booking-detail-card">
    <div class="booking-detail-title">Detail Jadwal Booking</div>
    <div class="booking-detail-sub">Menampilkan detail jadwal booking beserta status pengajuannya.</div>

    <div class="booking-hero">
        <div class="booking-hero-badge">BK</div>
        <div class="booking-hero-main">
            <strong>{{ $booking->jenis_konseling }}</strong>
            Booking {{ $booking->id_booking }}<br>
            Status pengajuan telah dipilih
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="detail-label">Hari/Tanggal</div>
            <div class="detail-box">{{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->translatedFormat('l, d F Y') }}</div>
        </div>
        <div class="col-12">
            <div class="detail-label">Waktu</div>
            <div class="detail-box">{{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->copy()->addMinutes(30)->format('H:i') }} WIB</div>
        </div>
        <div class="col-12">
            <div class="detail-label">Guru BK</div>
            <div class="detail-box">{{ $booking->nama_guru }}</div>
        </div>
        <div class="col-12">
            <div class="detail-label">Status Pengajuan</div>
            <div class="status-chip">{{ $booking->status_booking }}</div>
        </div>
    </div>
</div>
@endsection
