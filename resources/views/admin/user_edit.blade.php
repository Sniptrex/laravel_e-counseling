@extends('layouts.app')
@section('content')
<div class="title">Form Edit Data User</div>
<p class="subtitle">Halaman form edit data user terintegrasi dengan menu Data Siswa dan Data Guru BK.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-primary"></i> Form Edit Data User</h4>
        <a href="{{ route('admin.users',['tab'=>$role]) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <span class="fw-bold" style="font-size:22px">
            {{ $role==='guru' ? 'Form Edit Data Guru BK' : 'Form Edit Data Siswa' }}
        </span>
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link {{ $role==='siswa'?'active':'' }}" href="{{ route('admin.users',['tab'=>'siswa']) }}">Data Siswa</a></li>
            <li class="nav-item"><a class="nav-link {{ $role==='guru'?'active':'' }}" href="{{ route('admin.users',['tab'=>'guru']) }}">Data Guru BK</a></li>
        </ul>
    </div>

    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i>{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1"><i class="bi bi-x-circle me-2"></i>Data gagal diperbarui.</div>
            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('admin.users.update',[$role, $role==='guru' ? $user->id_guru : $user->id_siswa]) }}" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="mb-4 d-flex align-items-center gap-3">
            <div class="profile-photo-preview d-flex align-items-center justify-content-center bg-light">
                @if($fotoUrl = \App\Support\FotoProfil::url($user->foto_profile))
                    <img src="{{ $fotoUrl }}" alt="Foto Profil">
                @else
                    <i class="bi bi-person" style="font-size:38px;color:#94a3b8"></i>
                @endif
            </div>
            <div>
                <label class="form-label">Foto Profil {{ $role==='guru' ? 'Guru BK' : 'Siswa' }}</label>
                <input name="foto_profile" type="file" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
            </div>
        </div>

        @if($role==='guru')
            <div class="alert alert-light border">Perubahan data Guru BK akan langsung digunakan untuk login. Guru BK bisa login memakai <b>Email</b> atau <b>ID Guru/NIP</b>.</div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">ID Guru / NIP</label><input class="form-control" value="{{ $user->id_guru }}" placeholder="Isi ID Guru / NIP" disabled></div>
                <div class="col-md-4"><label class="form-label">Nama Guru BK</label><input name="nama_guru" value="{{ old('nama_guru',$user->nama_guru) }}" class="form-control" placeholder="Isi Nama Guru BK" autocomplete="off" required></div>
                <div class="col-md-4"><label class="form-label">Email Login</label><input name="email" type="email" value="{{ old('email',$user->email) }}" class="form-control" placeholder="Isi Email" required></div>
                <div class="col-md-4"><label class="form-label">No HP</label><input name="no_hp" value="{{ old('no_hp',$user->no_hp) }}" class="form-control" placeholder="Isi No HP" required></div>
                <div class="col-md-4"><label class="form-label">Password Baru</label><input name="password" type="password" class="form-control" placeholder="Kosongkan jika tidak diganti"></div>
            </div>
        @else
            <div class="alert alert-light border">Perubahan data siswa akan langsung digunakan untuk login. Siswa login memakai <b>ID Siswa/NISN</b>.</div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">ID Siswa / NISN</label><input class="form-control" value="{{ $user->id_siswa }}" placeholder="Isi ID Siswa / NISN" disabled></div>
                <div class="col-md-4"><label class="form-label">Nama Siswa</label><input name="nama_siswa" value="{{ old('nama_siswa',$user->nama_siswa) }}" class="form-control" placeholder="Isi Nama Siswa" autocomplete="off" required></div>
                <div class="col-md-4">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="" disabled hidden @selected(!old('kelas',$user->kelas))>Pilih Kelas</option>
                        @foreach(['VII A','VII B','VII C','VII D','VII E','VII F','VIII A','VIII B','VIII C','VIII D','VIII E','VIII F','IX A','IX B','IX C','IX D','IX E','IX F'] as $kelasOption)
                            <option value="{{ $kelasOption }}" @selected(old('kelas',$user->kelas)===$kelasOption)>{{ $kelasOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option @selected(old('jenis_kelamin',$user->jenis_kelamin)==='Laki-laki')>Laki-laki</option>
                        <option @selected(old('jenis_kelamin',$user->jenis_kelamin)==='Perempuan')>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Tempat Lahir</label><input name="tempat_lahir" value="{{ old('tempat_lahir',$user->tempat_lahir) }}" class="form-control" placeholder="Isi Tempat Lahir"></div>
                <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input name="tanggal_lahir" value="{{ old('tanggal_lahir',$user->tanggal_lahir) }}" type="date" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Password Baru</label><input name="password" type="password" class="form-control" placeholder="Kosongkan jika tidak diganti"></div>
            </div>
        @endif

        <div class="mt-4">
            <button class="btn btn-green px-5">Simpan</button>
            <a href="{{ route('admin.users',['tab'=>$role]) }}" class="btn btn-outline-secondary px-5">Batal</a>
        </div>
    </form>
</div>
@endsection
