@extends('layouts.app')
@section('content')
<style>
    .time-picker-field{position:relative}
    .time-picker-field .form-control{cursor:pointer;padding-right:46px}
    .time-picker-field input[type="time"]::-webkit-calendar-picker-indicator{cursor:pointer;opacity:0;position:absolute;right:0;width:44px;height:100%}
    .time-picker-icon{position:absolute;top:0;right:0;width:44px;height:100%;border:0;background:transparent;color:#5d6d70;display:flex;align-items:center;justify-content:center;font-size:22px;cursor:pointer;z-index:2}
    .time-picker-icon:hover,.time-picker-icon:focus{color:#0f766e;outline:none}
    .custom-time-picker{display:none;position:absolute;right:0;top:calc(100% + 8px);z-index:30;width:250px;padding:14px;background:#fff;border:1px solid #dfe9e7;border-radius:13px;box-shadow:0 14px 32px rgba(19,78,74,.18)}
    .custom-time-picker.show{display:block}
    .custom-time-title{font-size:14px;font-weight:700;color:#3d4c50;margin-bottom:10px}
    .custom-time-controls{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:8px}
    .custom-time-controls .form-select{min-height:42px;padding:7px 30px 7px 10px}
    .custom-time-separator{font-size:22px;font-weight:700;color:#5d6d70}
    .custom-time-apply{width:100%;margin-top:12px;border:0;border-radius:9px;padding:9px;background:#0f766e;color:#fff;font-weight:700}
</style>
@php
    $siswaLainnyaTerpilih = old('id_siswa') && !old('id_booking') && !old('id_obrolan')
        ? $semuaSiswa->firstWhere('id_siswa', old('id_siswa'))
        : null;
    $labelSiswaLainnya = $siswaLainnyaTerpilih
        ? $siswaLainnyaTerpilih->nama_siswa.' ('.$siswaLainnyaTerpilih->kelas.') — '.$siswaLainnyaTerpilih->id_siswa
        : '';
@endphp
<div class="title">Tambah Laporan Konseling</div>
<p class="subtitle">Lengkapi data hasil konseling siswa.</p>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-clipboard2-plus text-success"></i> Form Tambah Laporan</h4>
        <a href="{{ route('guru.laporan') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
    @include('partials.form_errors', ['action' => 'disimpan'])
    <div class="alert alert-info">Pilih siswa dari booking yang waktunya sudah dilalui/Konseling Chat, atau gunakan pilihan <b>Lainnya</b>. Siswa dengan booking mendatang belum dapat dipilih.</div>
    <form method="post" action="{{ route('guru.laporan.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id_booking" id="inputBookingKonseling" value="{{ old('id_booking') }}">
        <input type="hidden" name="id_obrolan" id="inputRoomKonseling" value="{{ old('id_obrolan') }}">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Siswa</label>
                <select id="inputSiswaKonseling" class="form-select @error('id_siswa') is-invalid @enderror" required>
                    <option value="" disabled hidden @selected(!old('id_siswa'))>Pilih Siswa</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->sumber_data }}:{{ $s->id_booking ?? $s->id_obrolan }}" data-id-siswa="{{ $s->id_siswa }}" data-source="{{ $s->sumber_data }}" data-booking="{{ $s->id_booking ?? '' }}" data-room="{{ $s->id_obrolan ?? '' }}" data-tanggal="{{ $s->tanggal_konseling }}" data-kategori="{{ $s->id_kategori ?? '' }}" @selected((old('id_booking') && old('id_booking') == $s->id_booking) || (old('id_obrolan') && old('id_obrolan') == $s->id_obrolan))>
                            {{ $s->nama_siswa }} ({{ $s->kelas }}) - {{ $s->sumber_data === 'chat' ? 'Konseling Chat' : 'Booking' }}
                        </option>
                    @endforeach
                    <option value="lainnya" data-source="lainnya" @selected(old('id_siswa') && !old('id_booking') && !old('id_obrolan'))>Lainnya — Cari nama siswa dan kelas</option>
                </select>
                <input type="hidden" name="id_siswa" id="inputIdSiswa" value="{{ old('id_siswa') }}">
                @error('id_siswa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div id="pencarianSiswaLainnya" class="mt-2 d-none">
                    <input id="inputCariSiswa" type="search" class="form-control" list="daftarSemuaSiswa" autocomplete="off" value="{{ $labelSiswaLainnya }}" placeholder="Ketik nama siswa, kelas, atau ID siswa...">
                    <datalist id="daftarSemuaSiswa">
                        @foreach($semuaSiswa as $itemSiswa)
                            <option value="{{ $itemSiswa->nama_siswa }} ({{ $itemSiswa->kelas }}) — {{ $itemSiswa->id_siswa }}"></option>
                        @endforeach
                    </datalist>
                    <small class="text-muted">Pilih siswa yang sesuai dari hasil pencarian.</small>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hari / Tanggal / Waktu Konseling</label>
                <div class="row g-2">
                    <div class="col-7">
                        <input name="tanggal_konseling" id="inputTanggalKonseling" type="date" class="form-control" value="{{ old('tanggal_konseling') }}" aria-label="Tanggal konseling" required>
                    </div>
                    <div class="col-5">
                        <div class="time-picker-field">
                            <input name="waktu_konseling" id="inputWaktuKonseling" type="time" class="form-control" value="{{ old('waktu_konseling') }}" aria-label="Waktu konseling" required>
                            <button id="tombolPilihWaktu" type="button" class="time-picker-icon" aria-label="Pilih waktu" title="Pilih waktu" aria-expanded="false">
                                <i class="bi bi-clock"></i>
                            </button>
                            <div id="customTimePicker" class="custom-time-picker">
                                <div class="custom-time-title"><i class="bi bi-clock me-1"></i> Pilih waktu konseling</div>
                                <div class="custom-time-controls">
                                    <select id="pilihJam" class="form-select" aria-label="Jam">
                                        @for($jam = 0; $jam < 24; $jam++)
                                            <option value="{{ str_pad($jam, 2, '0', STR_PAD_LEFT) }}">{{ str_pad($jam, 2, '0', STR_PAD_LEFT) }}</option>
                                        @endfor
                                    </select>
                                    <span class="custom-time-separator">:</span>
                                    <select id="pilihMenit" class="form-select" aria-label="Menit">
                                        @foreach(['00','05','10','15','20','25','30','35','40','45','50','55'] as $menit)
                                            <option value="{{ $menit }}">{{ $menit }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button id="terapkanWaktu" type="button" class="custom-time-apply">Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>
                <small id="namaHariKonseling" class="text-muted">Otomatis terisi setelah memilih siswa.</small>
            </div>
            <div class="col-md-6"><label class="form-label">Topik Konseling</label><input name="topik_konseling" id="inputTopikKonseling" value="{{ old('topik_konseling') }}" class="form-control" placeholder="Isi topik secara manual" required></div>
            <div class="col-md-6">
                <label class="form-label">Kategori Kasus</label>
                <select name="id_kategori" id="inputKategoriKasus" class="form-select" required><option value="" disabled hidden @selected(!old('id_kategori'))>Pilih Kategori Kasus</option>@foreach($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(old('id_kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach</select>
                <small class="text-muted">Otomatis untuk booking; dipilih manual untuk Konseling Chat atau pilihan Lainnya.</small>
            </div>
            <div class="col-12"><label class="form-label">Pembahasan Konseling</label><textarea name="pembahasan_konseling" class="form-control" rows="4" required>{{ old('pembahasan_konseling') }}</textarea></div>
            <div class="col-12"><label class="form-label">Tindak Lanjut / Rencana</label><textarea name="rencana_tindak_lanjut" class="form-control" rows="4" required>{{ old('rencana_tindak_lanjut') }}</textarea></div>
            <div class="col-12"><label class="form-label">Lampiran Jika Ada (opsional, maks. 2 MB)</label><input name="lampiran" type="file" class="form-control"></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button class="btn btn-green px-4"><i class="bi bi-save"></i> Simpan</button><a href="{{ route('guru.laporan') }}" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div>

<script>
(function () {
    const siswa = document.getElementById('inputSiswaKonseling');
    const idSiswa = document.getElementById('inputIdSiswa');
    const pencarianSiswa = document.getElementById('pencarianSiswaLainnya');
    const cariSiswa = document.getElementById('inputCariSiswa');
    const tanggal = document.getElementById('inputTanggalKonseling');
    const waktu = document.getElementById('inputWaktuKonseling');
    const tombolPilihWaktu = document.getElementById('tombolPilihWaktu');
    const customTimePicker = document.getElementById('customTimePicker');
    const pilihJam = document.getElementById('pilihJam');
    const pilihMenit = document.getElementById('pilihMenit');
    const terapkanWaktu = document.getElementById('terapkanWaktu');
    const hari = document.getElementById('namaHariKonseling');
    const namaHari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const semuaSiswa = @json($semuaSiswa->mapWithKeys(fn($item) => ["{$item->nama_siswa} ({$item->kelas}) — {$item->id_siswa}" => $item->id_siswa]));
    function tampilkanHari(value) {
        if (!value) { hari.textContent = 'Otomatis terisi setelah memilih siswa.'; return; }
        const date = new Date(value + 'T00:00:00');
        hari.textContent = namaHari[date.getDay()] + ', ' + date.toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'});
    }
    function sinkronkanPilihan(kosongkanTopik) {
        const option = siswa?.selectedOptions[0];
        if (!option) return;
        const pilihanLainnya = option.dataset.source === 'lainnya';
        pencarianSiswa.classList.toggle('d-none', !pilihanLainnya);
        tanggal.readOnly = false;
        waktu.readOnly = false;
        document.getElementById('inputBookingKonseling').value = option.dataset.booking || '';
        document.getElementById('inputRoomKonseling').value = option.dataset.room || '';
        idSiswa.value = pilihanLainnya ? (semuaSiswa[cariSiswa.value] || '') : (option.dataset.idSiswa || '');
        if (pilihanLainnya) {
            if (kosongkanTopik) {
                tanggal.value = '';
                waktu.value = '';
            }
            tampilkanHari(tanggal.value);
            return;
        }
        const nilaiTanggalWaktu = !kosongkanTopik && tanggal.value && waktu.value
            ? tanggal.value + 'T' + waktu.value
            : (option.dataset.tanggal || '').replace(' ', 'T').substring(0, 16);
        tanggal.value = nilaiTanggalWaktu.substring(0, 10);
        waktu.value = nilaiTanggalWaktu.substring(11, 16);
        tampilkanHari(tanggal.value);
        if (option.dataset.source !== 'chat' && option.dataset.kategori) {
            document.getElementById('inputKategoriKasus').value = option.dataset.kategori;
        }
        if (kosongkanTopik) document.getElementById('inputTopikKonseling').value = '';
    }
    cariSiswa?.addEventListener('input', function () {
        idSiswa.value = semuaSiswa[this.value] || '';
    });
    tanggal?.addEventListener('change', function () {
        tampilkanHari(tanggal.value);
    });
    tombolPilihWaktu?.addEventListener('click', function (event) {
        event.stopPropagation();
        const nilai = (waktu.value || '08:00').split(':');
        pilihJam.value = nilai[0] || '08';
        pilihMenit.value = nilai[1] || '00';
        customTimePicker.classList.toggle('show');
        tombolPilihWaktu.setAttribute('aria-expanded', customTimePicker.classList.contains('show') ? 'true' : 'false');
    });
    customTimePicker?.addEventListener('click', function (event) { event.stopPropagation(); });
    terapkanWaktu?.addEventListener('click', function () {
        waktu.value = pilihJam.value + ':' + pilihMenit.value;
        waktu.dispatchEvent(new Event('change', { bubbles:true }));
        customTimePicker.classList.remove('show');
        tombolPilihWaktu.setAttribute('aria-expanded', 'false');
        waktu.focus();
    });
    document.addEventListener('click', function () {
        customTimePicker?.classList.remove('show');
        tombolPilihWaktu?.setAttribute('aria-expanded', 'false');
    });
    siswa?.addEventListener('change', function () { sinkronkanPilihan(true); });
    sinkronkanPilihan(false);
})();
</script>
@endsection
