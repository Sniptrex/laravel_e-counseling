@extends("layouts.app")
@section("content")
<div class="title">{{ $editKategori ? 'Edit Kategori Kasus' : 'Tambah Kategori Kasus' }}</div>
<p class="subtitle">{{ $editKategori ? 'Perbarui data kategori kasus yang sudah tersedia.' : 'Tambahkan kategori kasus baru untuk kebutuhan konseling.' }}</p>

<div class="kategori-form-page">
    <div class="kategori-form-panel kategori-form-panel-single">
        <div class="kategori-panel-title">{{ $editKategori ? 'Edit Kategori' : 'Tambah Kategori' }}</div>
        <div class="text-muted mb-4" style="font-size:15px">
            {{ $editKategori ? 'Lengkapi perubahan data kategori kasus lalu simpan.' : 'Isi form berikut untuk menambahkan data kategori kasus baru.' }}
        </div>
        @include('partials.form_errors', ['action' => $editKategori ? 'diperbarui' : 'disimpan'])

        <form method="post" action="{{ $editKategori ? route('guru.kategori.update', $editKategori->id_kategori) : route('guru.kategori.store') }}">
            @csrf
            @if($editKategori)
                @method('PUT')
            @endif

            @if($editKategori)
                <div class="mb-3">
                    <label class="form-label">ID Kategori</label>
                    <input class="form-control bg-light" value="{{ $editKategori->id_kategori }}" readonly>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input name="nama_kategori" maxlength="30"
                       value="{{ old('nama_kategori', optional($editKategori)->nama_kategori) }}"
                       class="form-control"
                       placeholder="Isi nama kategori kasus"
                       required
                       oninvalid="this.setCustomValidity('Data harus di isi')"
                       oninput="this.setCustomValidity('')">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="6"
                          placeholder="Isi deskripsi kategori kasus"
                          required
                          oninvalid="this.setCustomValidity('Data harus di isi')"
                          oninput="this.setCustomValidity('')">{{ old('deskripsi', optional($editKategori)->deskripsi) }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('guru.kategori') }}" class="btn btn-outline-secondary px-4">Kembali</a>
                <button class="btn btn-darkx px-5">{{ $editKategori ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
            </div>
        </form>
    </div>
</div>

<style>
    .kategori-form-page{margin-top:22px}
    .kategori-form-panel-single{max-width:760px;background:#fff;border:1px solid #dfe9e7;border-radius:16px;padding:24px;box-shadow:0 8px 24px rgba(19,78,74,.05)}
    .kategori-panel-title{font-size:22px;font-weight:800;color:#1f2a2e}
    .btn-darkx{background:#0f766e;color:#fff;border:0;border-radius:8px}
    .btn-darkx:hover{background:#115e59;color:#fff}
    .form-control,.form-select{border-radius:10px;min-height:48px}
</style>
@endsection
