@extends('layouts.app')
@section('content')
<style>
    .profile-photo-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
    .profile-photo-action-btn{min-width:220px;font-size:16px;line-height:1.5}
</style>
@php
    $profilePhotoUrl = null;
    if (!empty($user->foto_profile)) {
        $profilePhotoUrl = \Illuminate\Support\Str::startsWith($user->foto_profile, 'uploads/')
            ? asset($user->foto_profile)
            : asset('storage/'.$user->foto_profile);
    }
@endphp
<div class="title">Profil Pengguna</div>
<p class="subtitle">Guru BK atau siswa dapat mengubah foto profil melalui halaman ini.</p>

<div class="cardx profile-photo-page-card">
    <div class="profile-photo-head">
        <div class="profile-photo-preview" id="profilePreviewBox">
            @if($profilePhotoUrl)
                <img id="profilePreviewImage" class="profile-photo-img" src="{{ $profilePhotoUrl }}?v={{ session('auth_photo_version', time()) }}" alt="Foto Profil">
            @else
                <i id="profilePreviewIcon" class="bi bi-person" style="font-size:54px;color:#94a3b8"></i>
            @endif
        </div>
        <div class="profile-photo-info">
            <h4 class="fw-bold mb-1">
                @if($role === 'guru_bk')
                    {{ $user->nama_guru }}
                @elseif($role === 'siswa')
                    {{ $user->nama_siswa }}
                @else
                    {{ $user->nama_admin }}
                @endif
            </h4>
            <div class="text-muted">{{ $role === 'guru_bk' ? 'Guru BK' : ($role === 'siswa' ? 'Siswa' : 'Admin') }}</div>
        </div>
    </div>

    @if($role === 'guru_bk' || $role === 'siswa')
        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input class="form-control bg-light" value="{{ $role === 'guru_bk' ? $user->nama_guru : $user->nama_siswa }}" readonly>
                    <small class="text-muted">Nama tidak bisa diubah atau dihapus melalui halaman profil.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Profil</label>
                    <input id="fotoProfileInput" name="foto_profile" type="file" class="form-control" accept="image/*" required>
                    <small class="text-muted d-block">Upload foto akan mengganti foto profil user. Foto otomatis pas di dalam bulatan profil.</small>
                </div>
            </div>
            <div class="mt-4 profile-photo-actions">
                <button class="btn btn-green px-5 profile-photo-action-btn"><i class="bi bi-save me-1"></i>Simpan Foto Profil</button>
                @if($profilePhotoUrl)
                    <button type="submit" form="formHapusFotoProfil" class="btn btn-outline-danger px-5 profile-photo-action-btn"><i class="bi bi-trash me-1"></i>Hapus Foto Profil</button>
                @endif
            </div>
        </form>
        @if($profilePhotoUrl)
            <form id="formHapusFotoProfil" method="post" action="{{ route('profile.photo.destroy') }}" class="d-none" onsubmit="return confirm('Hapus foto profil saat ini?')">
                @csrf
                @method('DELETE')
            </form>
        @endif
    @else
        <div class="alert alert-info">Profil admin hanya ditampilkan sebagai informasi akun.</div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('fotoProfileInput');
    const previewBox = document.getElementById('profilePreviewBox');

    if (!input || !previewBox) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            previewBox.innerHTML = `<img id="profilePreviewImage" class="profile-photo-img" src="${event.target.result}" alt="Preview Foto Profil">`;
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endsection
