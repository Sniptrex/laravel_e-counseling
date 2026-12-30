@extends('layouts.app')
@section('content')
<div class="title">Data User</div>
<p class="subtitle">Halaman Data User Admin untuk menampilkan, mencari, mengubah, dan menghapus data user.</p>

<div class="alert alert-info">
    <strong>Integrasi Login:</strong> Data siswa dan Guru BK yang dibuat Admin langsung bisa digunakan untuk login.
    Siswa login memakai <b>ID Siswa/NISN</b>, sedangkan Guru BK login memakai <b>Email</b> atau <b>ID Guru</b>.
</div>

<div class="cardx mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-person-lines-fill text-primary"></i> Data User</h4>
        <a href="{{ route('admin.users.create',['role'=>$tab==='guru'?'guru':'siswa']) }}" class="btn btn-green">
            <i class="bi bi-plus-circle"></i> Tambah Data User
        </a>
    </div>

    <form class="row g-2 align-items-end">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="col-md-10">
            <label class="form-label">Pencarian Data User</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input name="q" value="{{ $q }}" class="form-control" placeholder="Cari ID, nama, kelas, atau email user...">
            </div>
        </div>
        <div class="col-md-2"><button class="btn btn-darkx w-100">Cari</button></div>
    </form>
</div>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold" style="font-size:22px">Tabel Data User</span>
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link {{ $tab==='siswa'?'active':'' }}" href="{{ route('admin.users',['tab'=>'siswa']) }}">Data Siswa</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab==='guru'?'active':'' }}" href="{{ route('admin.users',['tab'=>'guru']) }}">Data Guru BK</a></li>
        </ul>
    </div>

    @if($tab==='guru')
        <div class="table-responsive">
            <table class="table table-hover align-middle data-user-table">
                <thead><tr><th>ID Login</th><th>Nama</th><th>Email Login</th><th>No HP</th><th width="150">Aksi</th></tr></thead>
                <tbody>
                @forelse($gurus as $g)
                    <tr>
                        <td><span class="badge text-bg-primary">{{ $g->id_guru }}</span></td>
                        <td>{{ $g->nama_guru }}</td>
                        <td>{{ $g->email }}</td>
                        <td>{{ $g->no_hp }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.edit',['guru',$g->id_guru]) }}" class="btn btn-sm btn-outline-success" title="Edit Data"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.users.destroy',['guru',$g->id_guru]) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus data Guru BK?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus Data"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $gurus->links('vendor.pagination.custom') }}
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle data-user-table">
                <thead><tr><th>ID Login/NISN</th><th>Nama</th><th>Kelas</th><th>Jenis Kelamin</th><th>Tempat / Tanggal Lahir</th><th width="150">Aksi</th></tr></thead>
                <tbody>
                @forelse($siswas as $s)
                    <tr>
                        <td><span class="badge text-bg-primary">{{ $s->id_siswa }}</span></td>
                        <td>{{ $s->nama_siswa }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->tempat_lahir }} / {{ $s->tanggal_lahir }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.edit',['siswa',$s->id_siswa]) }}" class="btn btn-sm btn-outline-success" title="Edit Data"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.users.destroy',['siswa',$s->id_siswa]) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus data siswa?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus Data"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $siswas->links('vendor.pagination.custom') }}
    @endif
</div>
@endsection
