@extends('layouts.app')
@section('content')
<div class="title">Form Tambah Data User</div>
<p class="subtitle">Tambah data user baru. Data yang dibuat langsung terintegrasi dengan login sistem.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-person-plus text-primary"></i> Form Tambah Data User</h4>
        <a href="{{ route('admin.users',['tab'=>$role]) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><a class="nav-link {{ $role==='siswa'?'active':'' }}" href="{{ route('admin.users.create',['role'=>'siswa']) }}">Form Siswa</a></li>
        <li class="nav-item"><a class="nav-link {{ $role==='guru'?'active':'' }}" href="{{ route('admin.users.create',['role'=>'guru']) }}">Form Guru BK</a></li>
    </ul>

    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i>{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1"><i class="bi bi-x-circle me-2"></i>Data gagal disimpan.</div>
            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" autocomplete="off">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        @if($role==='guru')
            <div class="alert alert-light border">Guru BK yang dibuat di sini langsung bisa login memakai <b>Email</b> atau <b>ID Guru/NIP</b>.</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Foto Profil Guru</label>
                    <input name="foto_profile" type="file" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ID Guru / NIP</label>
                    <input name="id_guru" value="{{ old('id_guru') }}" class="form-control" placeholder="Isi ID Guru / NIP">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Guru BK</label>
                    <input name="nama_guru" value="{{ old('nama_guru') }}" class="form-control" placeholder="Isi Nama Guru BK" autocomplete="off" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Login</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="form-control" placeholder="Isi Email" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">No HP</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="Isi No HP" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Password Login</label>
                    <input name="password" type="password" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" class="form-control" required>
                </div>
            </div>
        @else
            <div class="alert alert-light border">Siswa yang dibuat di sini langsung bisa login memakai <b>ID Siswa/NISN</b> dan password yang dimasukkan.</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Foto Profil Siswa</label>
                    <input name="foto_profile" type="file" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ID Siswa / NISN</label>
                    <input name="id_siswa" value="{{ old('id_siswa') }}" class="form-control" placeholder="Isi ID Siswa / NISN">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Siswa</label>
                    <input name="nama_siswa" value="{{ old('nama_siswa') }}" class="form-control" placeholder="Isi Nama Siswa" autocomplete="off" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="" disabled hidden @selected(!old('kelas'))>Pilih Kelas</option>
                        @foreach(['VII A','VII B','VII C','VII D','VII E','VII F','VIII A','VIII B','VIII C','VIII D','VIII E','VIII F','IX A','IX B','IX C','IX D','IX E','IX F'] as $kelasOption)
                            <option value="{{ $kelasOption }}" @selected(old('kelas')===$kelasOption)>{{ $kelasOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="" disabled hidden @selected(!old('jenis_kelamin'))>Pilih Jenis Kelamin</option>
                        <option @selected(old('jenis_kelamin')==='Laki-laki')>Laki-laki</option>
                        <option @selected(old('jenis_kelamin')==='Perempuan')>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="form-control" placeholder="Isi Tempat Lahir">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" type="date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Password Login</label>
                    <input name="password" type="password" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" class="form-control" required>
                </div>
            </div>
        @endif

        <div class="mt-4">
            <button class="btn btn-green px-5">Simpan</button>
            <a href="{{ route('admin.users',['tab'=>$role]) }}" class="btn btn-outline-secondary px-5">Batal</a>
        </div>
    </form>
</div>
@endsection
