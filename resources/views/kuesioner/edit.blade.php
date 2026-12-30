@extends('layouts.app')
@section('content')
<div class="title">Form Edit Kuesioner</div>
<p class="subtitle">Halaman form edit kuesioner dibuat terpisah dari halaman Data Kuesioner.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-success"></i> Form Edit Kuesioner</h4>
        <a href="{{ route('kuesioner.master') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
    @include('partials.form_errors', ['action' => 'diperbarui'])

    <form method="post" action="{{ route('kuesioner.master.update',$item->id_kuesioner) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">ID Kuesioner</label>
                <input value="{{ $item->id_kuesioner }}" class="form-control" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori Kasus</label>
                <select name="kategori" class="form-select" required>
                    @foreach($kategori as $kategoriOption)
                        <option value="{{ $kategoriOption->nama_kategori }}" @selected(old('kategori', $item->kategori) === $kategoriOption->nama_kategori)>
                            {{ $kategoriOption->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Skor</label>
                <input name="bobot" type="number" min="1" max="10" value="{{ old('bobot',$item->bobot) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Pertanyaan Kuesioner</label>
                <textarea name="pertanyaan" class="form-control" rows="5" required>{{ old('pertanyaan',$item->pertanyaan) }}</textarea>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-green px-5">Simpan</button>
            <a href="{{ route('kuesioner.master') }}" class="btn btn-outline-secondary px-5">Batal</a>
        </div>
    </form>
</div>
@endsection
