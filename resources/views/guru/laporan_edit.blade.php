@extends('layouts.app')
@section('content')
@php($pembahasan = $laporan->pembahasan_konseling)

<div class="title">Edit Laporan Konseling</div>
<p class="subtitle">Perbarui data hasil konseling siswa.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-success"></i> Form Edit Laporan</h4>
        <a href="{{ route('guru.laporan') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
    @include('partials.form_errors', ['action' => 'diperbarui'])

    <form method="post" action="{{ route('guru.laporan.update', $laporan->id_hasil) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="id_siswa" value="{{ old('id_siswa', $laporan->id_siswa) }}">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Siswa</label>
                <input class="form-control" value="{{ $laporan->nama_siswa }} ({{ $laporan->kelas }})" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal dan Waktu Konseling</label>
                <div class="row g-2">
                    <div class="col-7"><input type="date" name="tanggal_konseling" class="form-control" value="{{ old('tanggal_konseling', \Carbon\Carbon::parse($laporan->tanggal_konseling ?: $laporan->tgl_input)->format('Y-m-d')) }}" required></div>
                    <div class="col-5"><input type="time" name="waktu_konseling" class="form-control" value="{{ old('waktu_konseling', $laporan->waktu_konseling ? substr($laporan->waktu_konseling, 0, 5) : '00:00') }}" required></div>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Topik Konseling</label>
                <input name="topik_konseling" class="form-control" value="{{ old('topik_konseling', $laporan->topik_konseling) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori Kasus</label>
                <select name="id_kategori" class="form-select" required>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id_kategori }}" @selected(old('id_kategori', $laporan->id_kategori) == $item->id_kategori)>{{ $item->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Pembahasan Konseling</label>
                <textarea name="pembahasan_konseling" class="form-control" rows="4" required>{{ old('pembahasan_konseling', $pembahasan) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Tindak Lanjut / Rencana</label>
                <textarea name="rencana_tindak_lanjut" class="form-control" rows="4" required>{{ old('rencana_tindak_lanjut', $laporan->rencana_tindak_lanjut) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Lampiran Baru (opsional, maks. 2 MB)</label>
                <input name="lampiran" type="file" class="form-control">
                @if($laporan->lampiran)
                    <a href="{{ \App\Support\Lampiran::url($laporan->lampiran) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-paperclip"></i> Lihat lampiran saat ini</a>
                @endif
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-green px-4"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="{{ route('guru.laporan') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
