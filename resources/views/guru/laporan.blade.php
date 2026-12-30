@extends('layouts.app')
@section('content')
<div class="title">Kelola Data Laporan Konseling</div>
<p class="subtitle">Tambah, lihat, ubah, hapus, dan unduh data laporan konseling siswa.</p>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <a class="btn btn-green" href="{{ route('guru.laporan.create') }}">
        <i class="bi bi-plus-lg"></i> Tambah Laporan
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('guru.laporan.download.pdf', request()->only(['start_date', 'end_date', 'search'])) }}" class="btn btn-darkx">
            <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
        </a>
        <a href="{{ route('guru.laporan.download.excel', request()->only(['start_date', 'end_date', 'search'])) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Unduh Excel
        </a>
    </div>
</div>

<div class="cardx mb-4">
    <form method="get" action="{{ route('guru.laporan') }}" class="row g-3 align-items-end">
        <div class="col-xl-5">
            <label class="form-label">Cari Data Laporan</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Hari/tanggal, siswa, atau kategori">
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <label class="form-label">Periode Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <label class="form-label">Periode Selesai</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-4 col-xl-3">
            <button class="btn btn-darkx w-100"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>
</div>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-table text-success"></i> Data Laporan Konseling</h4>
        <span class="badge text-bg-success">{{ $laporan->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Tanggal</th><th>Siswa</th><th class="text-nowrap">Kelas</th><th>Kategori</th><th>Topik</th><th>Status</th><th>Lampiran</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
            @forelse($laporan as $item)
                @php($pembahasan = $item->pembahasan_konseling)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_konseling ?: $item->tgl_input)->translatedFormat('l') }}, <span class="text-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_konseling ?: $item->tgl_input)->format('d-m-Y') }}</span><br><small class="text-muted">{{ $item->waktu_konseling ? substr($item->waktu_konseling, 0, 5) : '-' }}</small></td>
                    <td>{{ $item->nama_siswa }}</td><td class="text-nowrap">{{ $item->kelas }}</td>
                    <td>{{ $item->nama_kategori ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->topik_konseling ?: '-', 35) }}</td>
                    <td><span class="badge text-bg-{{ $item->warna ?: 'secondary' }}">{{ $item->nama_status ?: '-' }}</span></td>
                    <td>
                        @if($item->lampiran)
                            <a href="{{ \App\Support\Lampiran::url($item->lampiran) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-paperclip"></i> Lihat</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('guru.laporan.edit', $item->id_hasil) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="post" action="{{ route('guru.laporan.destroy', $item->id_hasil) }}" onsubmit="return confirm('Hapus data laporan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data laporan konseling.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $laporan->links('vendor.pagination.custom') }}
</div>

@endsection
