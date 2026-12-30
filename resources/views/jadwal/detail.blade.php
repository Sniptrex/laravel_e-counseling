@extends('layouts.app')
@section('content')
<div class="jadwal-detail-header">
    <a href="{{ route('jadwal.validasi',['status'=>'ST002']) }}" class="jadwal-back-link">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <div class="title mb-1" style="font-size:22px">Detail Pengajuan Jadwal</div>
        <p class="subtitle mb-0">Lihat detail bookingan jadwal konseling siswa sebelum melakukan validasi.</p>
    </div>
</div>

<div class="cardx jadwal-detail-card">
    <div class="d-flex justify-content-end mb-3">
        @if($booking->id_status_booking === 'ST002')
            <span class="status-waiting">Menunggu Konfirmasi</span>
        @elseif($booking->id_status_booking === 'ST003')
            <span class="badge text-bg-success px-4 py-2">Disetujui</span>
        @elseif($booking->id_status_booking === 'ST004')
            <span class="badge text-bg-danger px-4 py-2">Ditolak</span>
        @else
            <span class="badge text-bg-secondary px-4 py-2">{{ $booking->status_booking }}</span>
        @endif
    </div>

    <div class="jadwal-detail-grid">
        <div>
            <div class="detail-section-title">Data Siswa</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Nama Siswa</div>
                        <div class="detail-value">{{ $booking->nama_siswa }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Kelas</div>
                        <div class="detail-value">{{ $booking->kelas }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">NISN</div>
                        <div class="detail-value">{{ $booking->id_siswa }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Tanggal Lahir</div>
                        <div class="detail-value">
                            {{ $booking->tanggal_lahir ? \Carbon\Carbon::parse($booking->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Jenis Kelamin</div>
                        <div class="detail-value">{{ $booking->jenis_kelamin ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="detail-section-title">Detail Jadwal Konseling</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Topik Konseling</div>
                        <div class="detail-value">{{ $booking->topik_konseling ?: '-' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Kategori Kasus</div>
                        <div class="detail-value">{{ $booking->jenis_konseling }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Hari / Tanggal & Waktu</div>
                        <div class="detail-value">
                            {{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->translatedFormat('l, d F Y') }}<br>
                            {{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->copy()->addMinutes(30)->format('H:i') }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-field">
                        <div class="detail-label">Skor Kuesioner</div>
                        <div class="detail-value">{{ $booking->skor_jawaban ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-field" style="min-height:95px">
                        <div class="detail-label">Alasan Pengajuan</div>
                        <div class="detail-value" style="font-weight:400">
                            {{ $booking->alasan_pengajuan ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($booking->id_status_booking === 'ST002')
        <div class="validation-box">
            <form method="post" action="{{ route('jadwal.status',$booking->id_booking) }}">
                @csrf
                @method('PATCH')

                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label" for="alasanPenolakan">Catatan / Alasan Penolakan</label>
                        <input id="alasanPenolakan" name="alasan_penolakan" value="{{ old('alasan_penolakan', $booking->alasan_penolakan) }}" class="form-control @error('alasan_penolakan') is-invalid @enderror" maxlength="1000" placeholder="Tuliskan alasan jika pengajuan jadwal ditolak...">
                        @error('alasan_penolakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-lg-8">
                        <div class="validation-actions">
                            <a href="{{ route('jadwal.validasi',['status'=>'ST002']) }}" class="btn btn-outline-secondary px-5">Batal</a>
                            <button name="id_status_booking" value="ST004" class="btn btn-soft-danger px-5" onclick="document.getElementById('alasanPenolakan').required = true">
                                <i class="bi bi-x-lg me-2"></i>Tolak
                            </button>
                            <button name="id_status_booking" value="ST003" class="btn btn-purple px-5" onclick="document.getElementById('alasanPenolakan').required = false">
                                <i class="bi bi-check-lg me-2"></i>Setujui
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @elseif($booking->id_status_booking === 'ST003')
        <div class="validation-box">
            @if(\Carbon\Carbon::parse($booking->tgl_rencana_pertemuan)->isFuture())
                <div class="text-muted">Booking dapat ditandai selesai setelah jadwal pertemuannya dilalui.</div>
            @else
                <form method="post" action="{{ route('jadwal.status',$booking->id_booking) }}" onsubmit="return confirm('Tandai booking ini selesai?')">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="id_status_booking" value="ST001">
                    <div class="validation-actions">
                        <a href="{{ route('jadwal.validasi',['status'=>'ST003']) }}" class="btn btn-outline-secondary px-5">Batal</a>
                        <button class="btn btn-purple px-5"><i class="bi bi-check2-all me-2"></i>Tandai Selesai</button>
                    </div>
                </form>
            @endif
        </div>
    @endif

</div>
@endsection
