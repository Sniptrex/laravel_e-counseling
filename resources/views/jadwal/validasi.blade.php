@extends('layouts.app')
@section('content')
<div class="title">Jadwal Pertemuan</div>
<p class="subtitle">Validasi pengajuan jadwal konseling siswa berdasarkan daftar menunggu konfirmasi.</p>

<div class="cardx mb-4">
    <div class="d-flex flex-wrap gap-3">
        <a class="btn {{ $status==='ST002'?'btn-green':'btn-outline-success' }}" href="{{ route('jadwal.validasi',['status'=>'ST002']) }}">Menunggu Konfirmasi</a>
        <a class="btn {{ $status==='ST003'?'btn-green':'btn-outline-success' }}" href="{{ route('jadwal.validasi',['status'=>'ST003']) }}">Disetujui</a>
        <a class="btn {{ $status==='ST001'?'btn-green':'btn-outline-success' }}" href="{{ route('jadwal.validasi',['status'=>'ST001']) }}">Selesai</a>
        <a class="btn {{ $status==='ST004'?'btn-green':'btn-outline-danger' }}" href="{{ route('jadwal.validasi',['status'=>'ST004']) }}">Ditolak</a>
    </div>
</div>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold" style="font-size:22px">
            {{ $status === 'ST002' ? 'Daftar Menunggu Konfirmasi' : 'Daftar Jadwal '.(['ST003' => 'Disetujui', 'ST001' => 'Selesai'][$status] ?? 'Ditolak') }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle data-user-table">
            <thead>
                <tr>
                    <th>ID Booking</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jadwal</th>
                    <th>Kategori Kasus</th>
                    <th>Status</th>
                    <th width="120">Detail</th>
                </tr>
            </thead>
            <tbody>
            @forelse($items as $b)
                <tr>
                    <td><span class="badge text-bg-primary">{{ $b->id_booking }}</span></td>
                    <td>{{ $b->nama_siswa }}</td>
                    <td>{{ $b->kelas }}</td>
                    <td>{{ \Carbon\Carbon::parse($b->tgl_rencana_pertemuan)->format('d M Y H:i') }}</td>
                    <td>{{ $b->jenis_konseling }}</td>
                    <td>
                        @if($b->id_status_booking === 'ST002')
                            <span class="badge text-bg-warning">Menunggu Konfirmasi</span>
                        @elseif($b->id_status_booking === 'ST003')
                            <span class="badge text-bg-success">Disetujui</span>
                        @elseif($b->id_status_booking === 'ST004')
                            <span class="badge text-bg-danger">Ditolak</span>
                        @else
                            <span class="badge text-bg-secondary">{{ $b->status_booking }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('jadwal.detail',$b->id_booking) }}" class="btn btn-sm btn-darkx">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data jadwal dengan status ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('vendor.pagination.custom') }}
</div>
@endsection
