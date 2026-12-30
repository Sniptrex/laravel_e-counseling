@extends('layouts.app')
@section('content')
<div class="title">Data Kuesioner</div>
<p class="subtitle">Guru BK mengelola daftar kuesioner, tambah kuesioner, cari kuesioner, edit, dan hapus data kuesioner.</p>

<div class="cardx mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-ui-checks-grid text-success"></i> Data Kuesioner</h4>
        <a href="{{ route('kuesioner.master.create') }}" class="btn btn-green">
            <i class="bi bi-plus-circle"></i> Tambah Kuesioner
        </a>
    </div>

    <form class="row g-2 align-items-end">
        <div class="col-md-10">
            <label class="form-label">Cari Kuesioner</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input name="q" value="{{ $q }}" class="form-control" placeholder="Cari ID, pertanyaan, atau kategori kuesioner...">
            </div>
        </div>
        <div class="col-md-2">
            <button class="btn btn-darkx w-100">Cari</button>
        </div>
    </form>
</div>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold" style="font-size:22px">Daftar Kuesioner</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle data-user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pertanyaan</th>
                    <th>Kategori</th>
                    <th>Skor</th>
                    <th width="150">Tindakan</th>
                </tr>
            </thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    <td><span class="badge text-bg-success">{{ $item->id_kuesioner }}</span></td>
                    <td style="white-space:normal;min-width:min(420px,30vw)">{{ $item->pertanyaan }}</td>
                    <td><span class="badge text-bg-info">{{ $item->kategori ?? 'Umum' }}</span></td>
                    <td>{{ $item->bobot }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('kuesioner.master.edit',$item->id_kuesioner) }}" class="btn btn-sm btn-outline-success" title="Edit Kuesioner">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('kuesioner.master.destroy',$item->id_kuesioner) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus kuesioner ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus Kuesioner">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Data kuesioner tidak ditemukan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('vendor.pagination.custom') }}
</div>
@endsection
