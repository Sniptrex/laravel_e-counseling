@extends('layouts.app')
@section('content')
<div class="title">Kelola Data Kategori Kasus</div>
<p class="subtitle">Guru BK mengelola data kategori, tambah kategori, cari kategori, edit, dan hapus data kategori.</p>

<div class="kategori-crud-page">
    <div class="kategori-summary-row">
        <div class="kategori-summary-card">
            <div class="kategori-summary-icon">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div>
                <div class="kategori-summary-number">{{ $totalKategori }}</div>
                <div class="text-muted">Total Kategori</div>
            </div>
        </div>

        <form method="get" action="{{ route('guru.kategori') }}" class="kategori-search-card">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kategori kasus...">
            </div>
            <button class="btn btn-darkx px-4">Cari</button>
            @if(request('search'))
                <a href="{{ route('guru.kategori') }}" class="btn btn-outline-secondary px-4">Reset</a>
            @endif
        </form>
    </div>

    <div class="kategori-panel kategori-table-panel kategori-panel-full">
        <div class="d-flex align-items-center justify-content-between mb-3 gap-3 flex-wrap">
            <div>
                <div class="kategori-panel-title">Data Kategori Kasus</div>
                <div class="text-muted" style="font-size:15px">Daftar kategori yang digunakan pada layanan bimbingan konseling.</div>
            </div>
            <a href="{{ route('guru.kategori.create') }}" class="btn btn-success btn-kategori-add">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table kategori-table align-middle">
                <thead>
                    <tr>
                        <th width="120">ID Kategori</th>
                        <th width="220">Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kategori as $k)
                    <tr>
                        <td class="fw-bold">{{ $k->id_kategori }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->deskripsi ?: '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <a class="btn btn-sm btn-outline-secondary btn-icon-action"
                                   href="{{ route('guru.kategori.edit', $k->id_kategori) }}"
                                   title="Edit Kategori">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form method="post" action="{{ route('guru.kategori.destroy', $k->id_kategori) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger btn-icon-action" title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori kasus.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted mt-2" style="font-size:15px">
            Menampilkan {{ $kategori->firstItem() ?? 0 }} - {{ $kategori->lastItem() ?? 0 }} dari {{ $kategori->total() }} data kategori
        </div>
        {{ $kategori->links('vendor.pagination.custom') }}
    </div>
</div>

<style>
    .kategori-crud-page{margin-top:22px}
    .kategori-summary-row{display:flex;align-items:center;gap:18px;margin-bottom:22px;flex-wrap:wrap}
    .kategori-summary-card{background:#fff;border:1px solid #edf1f7;border-radius:14px;padding:18px 22px;display:flex;align-items:center;gap:16px;min-width:240px;box-shadow:0 8px 24px rgba(15,23,42,.05)}
    .kategori-summary-icon{width:54px;height:54px;border-radius:16px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:26px}
    .kategori-summary-number{font-size:28px;font-weight:800;color:#111827;line-height:1}
    .kategori-search-card{background:#fff;border:1px solid #edf1f7;border-radius:14px;padding:18px;display:flex;align-items:center;gap:12px;flex:1;min-width:360px;box-shadow:0 8px 24px rgba(15,23,42,.05)}
    .kategori-search-card .input-group{max-width:520px}
    .kategori-panel{background:#fff;border:1px solid #edf1f7;border-radius:16px;padding:24px;box-shadow:0 8px 24px rgba(15,23,42,.05)}
    .kategori-panel-full{width:100%}
    .kategori-panel-title{font-size:22px;font-weight:800;color:#111827}
    .kategori-table thead th{background:#233bbd;color:#fff;border:0;font-size:16px;padding:14px 16px}
    .kategori-table thead th:first-child{border-radius:10px 0 0 10px}
    .kategori-table thead th:last-child{border-radius:0 10px 10px 0}
    .kategori-table tbody td{padding:16px;border-bottom:1px solid #eef2f7;vertical-align:middle;font-size:16px}
    .btn-icon-action{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px}
    .btn-darkx{background:#1f2bd7;color:#fff;border:0;border-radius:8px}
    .btn-darkx:hover{background:#1720a8;color:#fff}
    .form-control,.form-select{border-radius:10px;min-height:48px}
    .btn-kategori-add{padding:.55rem 1rem;font-size:15px;border-radius:10px;display:inline-flex;align-items:center;gap:.35rem;white-space:nowrap}
    @media(max-width:768px){
        .kategori-search-card{min-width:100%}
    }
</style>
@endsection
