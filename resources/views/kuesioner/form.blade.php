@extends('layouts.app')
@section('content')
<div class="title">Form Tambah Kuesioner</div>
<p class="subtitle">Halaman form tambah kuesioner dibuat terpisah dari halaman Data Kuesioner.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle text-success"></i> Form Tambah Kuesioner</h4>
        <a href="{{ route('kuesioner.master') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
    @include('partials.form_errors', ['action' => 'disimpan'])

    <form method="post" action="{{ route('kuesioner.master.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Pertanyaan Kuesioner</label>
                <textarea name="pertanyaan" class="form-control" rows="5" required placeholder="Masukkan pertanyaan kuesioner...">{{ old('pertanyaan') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori Kasus</label>
                <select name="kategori" class="form-select" required>
                    <option value="" disabled hidden @selected(!old('kategori'))>Pilih Kategori Kasus</option>
                    @foreach($kategori as $kategoriOption)
                        <option value="{{ $kategoriOption->nama_kategori }}" @selected(old('kategori') === $kategoriOption->nama_kategori)>
                            {{ $kategoriOption->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @if($kategori->isEmpty())
                    <div class="form-text text-danger">Belum ada kategori kasus. Tambahkan kategori kasus terlebih dahulu.</div>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Skor</label>
                <input name="bobot" type="number" min="1" max="10" value="{{ old('bobot',1) }}" class="form-control" required>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-green px-5" @disabled($kategori->isEmpty())>Simpan</button>
            <a href="{{ route('kuesioner.master') }}" class="btn btn-outline-secondary px-5">Batal</a>
        </div>
    </form>
</div>
@endsection
