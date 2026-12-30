@extends('layouts.app')
@section('content')
<style>
    .booking-panel{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(19,78,74,.04);height:auto}
    .booking-subtitle{font-size:16px;color:#5d6d70;margin-bottom:20px}
    .calendar-card{border:1px solid #dfe9e7;border-radius:14px;padding:18px;overflow:hidden}
    .calendar-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;color:#3d4c50;font-weight:700}
    .calendar-arrow{width:38px;height:38px;border:0;background:#fff;color:#3d4c50;font-size:28px;line-height:1;display:flex;align-items:center;justify-content:center;border-radius:10px}
    .calendar-arrow:hover{background:#f4f8f7;color:#0f766e}
    .calendar-days,.calendar-dates{display:grid;grid-template-columns:repeat(7,1fr);gap:8px;text-align:center}
    .calendar-dates{margin-top:18px}
    .calendar-days span{font-size:14px;font-weight:700;color:#5d6d70;background:#f4f8f7;border-radius:10px;padding:10px 0}
    .calendar-date{font-size:15px;color:#3d4c50;border-radius:10px;padding:9px 0;min-height:40px;background:#fff;border:1px solid #eaf1f0;display:block}
    .calendar-dates .calendar-date{pointer-events:none}
    .calendar-date:hover{background:#fff;border-color:#eaf1f0;color:#3d4c50}
    .calendar-date.selected{background:#0f766e;border-color:#0f766e;color:#fff;font-weight:700}
    .calendar-date.empty{background:transparent;color:transparent;border-color:transparent;pointer-events:none}
    .calendar-date.sun{color:#ef4444;background:#fff5f5;border-color:#fee2e2}
    .calendar-date.sun.selected{background:#fff5f5;border-color:#fee2e2;color:#ef4444}
    .calendar-note{display:none}
    .slot-panel{height:100%;max-height:500px;overflow:hidden}
    .calendar-panel{height:auto;max-height:500px;overflow:hidden}
    .slot-list{display:grid;grid-template-columns:1fr;gap:10px;max-height:405px;overflow-y:auto;padding-right:6px}
    .slot-list.hidden{display:none}
    .slot-empty-message{display:none;padding:18px 16px;border-radius:12px;border:1px dashed #fecaca;background:#fff5f5;color:#dc2626;font-size:15px;font-weight:600;text-align:center}
    .slot-empty-message.show{display:block}
    .slot-item{display:flex;justify-content:flex-start;align-items:center;padding:10px 14px;border-radius:10px;border:1px solid #a9d2cc;background:#e8f3f1;color:#0f766e;font-size:15px;font-weight:600;transition:.2s}
    .slot-item.off{border-color:#dfe9e7;background:#f4f8f7;color:#8a9b9b}
    .slot-item.full{border-color:#fecaca;background:#fff1f2;color:#dc2626}
    .slot-item.available{border-color:#a9d2cc;background:#e8f3f1;color:#0f766e}
    .booking-form-card{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(19,78,74,.04)}
    .booking-info-strip{background:#e8f3f1;color:#3d4c50;border-radius:999px;padding:10px 16px;font-size:14px;text-align:center;margin-top:14px}
    .booking-form-card .form-label{font-weight:700;color:#3d4c50;font-size:15px}
    .booking-form-card .form-control,.booking-form-card .form-select{border-radius:10px;height:44px}
    .booking-form-card textarea.form-control{height:auto}
</style>
<div class="mb-4">
    <div style="font-size:32px;font-weight:700;line-height:1.15">Ajukan Booking Jadwal</div>
    <div class="booking-subtitle">Pilih hari, waktu, dan isi parameter pengajuan konseling.</div>
</div>
<div class="row g-4 mb-4 align-items-stretch">
    <div class="col-xl-5">
        <div class="booking-panel calendar-panel">
            <div class="fw-bold mb-3" style="font-size:20px">Kalender Akademik</div>
            <div class="calendar-card">
                <div class="calendar-head">
                    <button type="button" class="calendar-arrow" id="monthPrev" aria-label="Bulan sebelumnya"><i class="bi bi-chevron-left"></i></button>
                    <span id="calendarMonthLabel">{{ now()->translatedFormat('F Y') }}</span>
                    <button type="button" class="calendar-arrow" id="monthNext" aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div id="calendarSlides">
                    <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                    <div class="calendar-dates" id="calendarDates"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="booking-panel slot-panel">
            <div class="fw-bold mb-3" style="font-size:20px">Slot Waktu Guru BK</div>
            <div class="slot-list" id="slotList">
                @foreach($slotTimes as $slotValue => $slotLabel)
                    <div class="slot-item available" data-time="{{ $slotValue }}">
                        <span>{{ $slotLabel }}</span>
                    </div>
                @endforeach
            </div>
            <div id="slotEmptyMessage" class="slot-empty-message">Tidak ada kegiatan BK</div>
        </div>
    </div>
</div>
<div class="booking-form-card">
    <div class="fw-bold mb-3" style="font-size:20px">Form Parameter Pengajuan</div>
    <form method="post" action="{{ route('siswa.booking.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-lg-4">
                <label class="form-label">Guru BK</label>
                <select name="id_guru" class="form-select" required>
                    <option value="" disabled hidden @selected(!old('id_guru'))>Silahkan pilih Guru BK</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id_guru }}" @selected(old('id_guru') === $g->id_guru)>{{ $g->nama_guru }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-4">
                <label class="form-label">Hari</label>
                <input id="bookingDateField" type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ now()->format('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-lg-4">
                <label class="form-label">Waktu</label>
                <select name="jam" id="bookingTimeSelect" class="form-select" required>
                    <option value="" disabled hidden @selected(!old('jam'))>Silahkan pilih waktu</option>
                    @foreach($slotTimes as $slotValue => $slotLabel)
                        <option value="{{ $slotValue }}" @selected(old('jam') === $slotValue)>{{ $slotLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-4">
                <label class="form-label">Topik Konseling</label>
                <input type="text" name="topik_konseling" value="{{ old('topik_konseling') }}" maxlength="150" class="form-control" placeholder="Masukkan topik konseling" required>
            </div>
            <div class="col-lg-4">
                <label class="form-label">Kategori Kasus</label>
                <select name="jenis_konseling" class="form-select" required>
                    <option value="" disabled hidden @selected(!old('jenis_konseling'))>Silahkan pilih kategori kasus</option>
                    @foreach($kategori as $itemKategori)
                        <option value="{{ $itemKategori->nama_kategori }}" @selected(old('jenis_konseling') === $itemKategori->nama_kategori)>
                            {{ $itemKategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-4">
                <label class="form-label">Skor Kuesioner</label>
                <select name="id_hasil_kuesioner" class="form-select">
                    <option value="" disabled hidden @selected(!old('id_hasil_kuesioner'))>Silahkan pilih skor kuesioner</option>
                    <option value="">Tidak pakai skor untuk pengajuan</option>
                    @foreach($kuesioner as $k)
                        <option value="{{ $k->id_hasil_kuesioner }}" @selected(old('id_hasil_kuesioner') === $k->id_hasil_kuesioner)>{{ $k->id_hasil_kuesioner }} - Skor {{ $k->skor_jawaban }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Alasan Pengajuan</label>
                <textarea name="alasan_pengajuan" rows="3" class="form-control" placeholder="Tuliskan alasan pengajuan" required>{{ old('alasan_pengajuan') }}</textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-3 mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-5" style="border-radius:10px">Batal</a>
            <button class="btn btn-primary px-5" style="border-radius:10px;background:#0f766e;border-color:#0f766e">Ajukan</button>
        </div>
        <div class="booking-info-strip">Status pengajuan akan tersimpan sebagai pending setelah berhasil diajukan.</div>
    </form>
</div>
<script>
(function(){
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    // Bulan awal mengikuti tanggal server (WIB); bulan dihitung mulai dari 0.
    let activeYear = {{ now()->year }};
    let activeMonth = {{ now()->month - 1 }};
    const dates = document.getElementById('calendarDates');
    const label = document.getElementById('calendarMonthLabel');
    const field = document.getElementById('bookingDateField');

    const slotCounts = @json($bookingSlotCounts ?? []);
    const maxPerSlot = 1;
    const slotItems = Array.from(document.querySelectorAll('.slot-item[data-time]'));
    const slotList = document.getElementById('slotList');
    const slotEmptyMessage = document.getElementById('slotEmptyMessage');
    const guruSelect = document.querySelector('select[name="id_guru"]');
    const timeSelect = document.getElementById('bookingTimeSelect');

    function renderMonth(){
        if(label) label.textContent = `${monthNames[activeMonth]} ${activeYear}`;
        if(!dates) return;
        const kosong = new Date(activeYear, activeMonth, 1).getDay();
        const jumlahHari = new Date(activeYear, activeMonth + 1, 0).getDate();
        dates.replaceChildren(...Array.from({length: kosong + jumlahHari}, (_, index) => {
            const cell = document.createElement('span');
            cell.className = 'calendar-date' + (index < kosong ? ' empty' : (index % 7 === 0 ? ' sun' : ''));
            cell.textContent = index < kosong ? '.' : index - kosong + 1;
            return cell;
        }));
    }

    function geserBulan(jumlah){
        const dt = new Date(activeYear, activeMonth + jumlah, 1);
        activeYear = dt.getFullYear();
        activeMonth = dt.getMonth();
        renderMonth();
    }

    function isWeekend(dateValue){
        if(!dateValue) return false;
        const dt = new Date(`${dateValue}T00:00:00`);
        const day = dt.getDay();
        return day === 0 || day === 6;
    }

    function isFriday(dateValue){
        if(!dateValue) return false;
        return new Date(`${dateValue}T00:00:00`).getDay() === 5;
    }

    function isTimeAvailableForDay(dateValue, timeValue){
        if(!dateValue) return true;
        if(isWeekend(dateValue)) return false;
        const fridayTimes = ['08:00', '08:30', '09:00', '09:30', '10:00'];
        const mondayThursdayTimes = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00'];
        return (isFriday(dateValue) ? fridayTimes : mondayThursdayTimes).includes(timeValue);
    }

    function isPastSlot(dateValue, timeValue){
        if(!dateValue || !timeValue) return false;
        return new Date(`${dateValue}T${timeValue}:00`).getTime() <= Date.now();
    }

    function syncFieldMonth(){
        if(!field?.value) return;
        const dt = new Date(`${field.value}T00:00:00`);
        if(!Number.isNaN(dt.getTime())){
            activeYear = dt.getFullYear();
            activeMonth = dt.getMonth();
            renderMonth();
        }
    }

    function updateSlotAvailability(){
        const guruId = guruSelect?.value || '';
        const tanggal = field?.value || '';
        const weekend = isWeekend(tanggal);

        if(slotList){
            slotList.classList.toggle('hidden', weekend);
        }
        if(slotEmptyMessage){
            slotEmptyMessage.classList.toggle('show', weekend);
            slotEmptyMessage.textContent = weekend ? 'Tidak ada kegiatan BK' : '';
        }

        slotItems.forEach((item) => {
            const jam = item.dataset.time;
            const key = `${guruId}|${tanggal}|${jam}`;
            const total = parseInt(slotCounts[key] || 0, 10);
            const tersediaUntukHari = isTimeAvailableForDay(tanggal, jam);
            const sudahLewat = isPastSlot(tanggal, jam);
            const penuh = weekend || sudahLewat || !tersediaUntukHari || !!(guruId && tanggal && total >= maxPerSlot);

            item.style.display = tersediaUntukHari ? '' : 'none';

            item.classList.remove('full', 'available', 'off');
            item.classList.add(penuh ? 'full' : 'available');
            item.title = weekend ? 'Tidak ada kegiatan BK pada hari Sabtu dan Minggu' : (sudahLewat ? 'Waktu booking sudah lewat' : (!tersediaUntukHari ? 'Slot tidak tersedia pada hari ini' : (penuh ? 'Slot sudah dipilih siswa lain' : '')));
        });

        if(timeSelect){
            Array.from(timeSelect.options).forEach((option) => {
                if(!option.value) return;

                const key = `${guruId}|${tanggal}|${option.value}`;
                const total = parseInt(slotCounts[key] || 0, 10);
                const tersediaUntukHari = isTimeAvailableForDay(tanggal, option.value);
                const sudahLewat = isPastSlot(tanggal, option.value);
                const penuh = weekend || sudahLewat || !tersediaUntukHari || !!(guruId && tanggal && total >= maxPerSlot);

                option.disabled = penuh;
                option.hidden = !tersediaUntukHari;
                option.textContent = option.textContent.replace(' - Penuh', '').replace(' - Sudah lewat', '').replace(' - Tidak ada kegiatan BK', '');

                if(weekend){
                    option.textContent += ' - Tidak ada kegiatan BK';
                } else if(sudahLewat){
                    option.textContent += ' - Sudah lewat';
                } else if(penuh){
                    option.textContent += ' - Penuh';
                }
            });

            if(timeSelect.selectedOptions[0]?.disabled){
                timeSelect.value = '';
            }
        }

        if(field){
            const tanggalLewat = field.value && new Date(`${field.value}T23:59:59`).getTime() < Date.now();
            field.setCustomValidity(tanggalLewat ? 'Tanggal booking tidak boleh berada di masa lalu.' : (weekend ? 'Tidak ada kegiatan BK pada hari Sabtu dan Minggu.' : ''));
        }
    }

    document.getElementById('monthPrev')?.addEventListener('click', function(){
        geserBulan(-1);
    });

    document.getElementById('monthNext')?.addEventListener('click', function(){
        geserBulan(1);
    });

    field?.addEventListener('change', function(){
        syncFieldMonth();
        updateSlotAvailability();
    });
    guruSelect?.addEventListener('change', updateSlotAvailability);

    renderMonth();
    syncFieldMonth();
    updateSlotAvailability();
})();
</script>
@endsection
