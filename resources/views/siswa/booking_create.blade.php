@extends('layouts.app')
@section('content')
<style>
    .booking-panel{background:#fff;border:1px solid #efefef;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(15,23,42,.04);height:auto}
    .booking-subtitle{font-size:16px;color:#667085;margin-bottom:20px}
    .calendar-card{border:1px solid #e9edf5;border-radius:14px;padding:18px;overflow:hidden}
    .calendar-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;color:#475467;font-weight:700}
    .calendar-arrow{width:38px;height:38px;border:0;background:#fff;color:#334155;font-size:28px;line-height:1;display:flex;align-items:center;justify-content:center;border-radius:10px}
    .calendar-arrow:hover{background:#f8fafc;color:#3156d3}
    .calendar-days,.calendar-dates{display:grid;grid-template-columns:repeat(7,1fr);gap:8px;text-align:center}
    .calendar-dates{margin-top:18px}
    .calendar-days span{font-size:14px;font-weight:700;color:#64748b;background:#f8fafc;border-radius:10px;padding:10px 0}
    .calendar-date{font-size:15px;color:#334155;border-radius:10px;padding:9px 0;min-height:40px;background:#fff;border:1px solid #eef2f7;display:block}
    .calendar-dates .calendar-date{pointer-events:none}
    .calendar-date:hover{background:#fff;border-color:#eef2f7;color:#334155}
    .calendar-date.selected{background:#3156d3;border-color:#3156d3;color:#fff;font-weight:700}
    .calendar-date.empty{background:transparent;color:transparent;border-color:transparent;pointer-events:none}
    .calendar-date.sun{color:#ef4444;background:#fff5f5;border-color:#fee2e2}
    .calendar-date.sun.selected{background:#fff5f5;border-color:#fee2e2;color:#ef4444}
    .month-slide{display:none}
    .month-slide.active{display:block}
    .calendar-note{display:none}
    .slot-panel{height:100%;max-height:500px;overflow:hidden}
    .calendar-panel{height:auto;max-height:500px;overflow:hidden}
    .slot-list{display:grid;grid-template-columns:1fr;gap:10px;max-height:405px;overflow-y:auto;padding-right:6px}
    .slot-list.hidden{display:none}
    .slot-empty-message{display:none;padding:18px 16px;border-radius:12px;border:1px dashed #fecaca;background:#fff5f5;color:#dc2626;font-size:15px;font-weight:600;text-align:center}
    .slot-empty-message.show{display:block}
    .slot-item{display:flex;justify-content:flex-start;align-items:center;padding:10px 14px;border-radius:10px;border:1px solid #c6efd2;background:#f0fff4;color:#15803d;font-size:15px;font-weight:600;transition:.2s}
    .slot-item.off{border-color:#eceff4;background:#f8fafc;color:#98a2b3}
    .slot-item.full{border-color:#fecaca;background:#fff1f2;color:#dc2626}
    .slot-item.available{border-color:#c6efd2;background:#f0fff4;color:#15803d}
    .booking-form-card{background:#fff;border:1px solid #efefef;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(15,23,42,.04)}
    .booking-info-strip{background:#e9fbe9;color:#5a7b65;border-radius:999px;padding:10px 16px;font-size:14px;text-align:center;margin-top:14px}
    .booking-form-card .form-label{font-weight:700;color:#475467;font-size:15px}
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
                    <span id="calendarMonthLabel">Januari 2026</span>
                    <button type="button" class="calendar-arrow" id="monthNext" aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div id="calendarSlides">

                    <div class="month-slide active" data-month-index="0">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date sun">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date sun">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date sun">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date sun">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date">31</span></div>
                    </div>
                    <div class="month-slide" data-month-index="1">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date sun">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date sun">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date sun">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date sun">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span></div>
                    </div>
                    <div class="month-slide" data-month-index="2">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date sun">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date sun">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date sun">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date sun">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date sun">29</span><span class="calendar-date">30</span><span class="calendar-date">31</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="3">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date sun">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date sun">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date sun">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date sun">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="4">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date sun">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date sun">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date sun">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date sun">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date sun">31</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="5">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date sun">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date sun">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date sun">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date sun">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="6">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date sun">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date sun">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date sun">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date sun">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date">31</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="7">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date sun">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date sun">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date sun">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date sun">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date sun">30</span><span class="calendar-date">31</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="8">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date sun">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date sun">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date sun">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date sun">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="9">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date sun">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date sun">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date sun">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date sun">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date">31</span></div>
                    </div>
                    <div class="month-slide" data-month-index="10">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date sun">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date">6</span><span class="calendar-date">7</span><span class="calendar-date sun">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date">13</span><span class="calendar-date">14</span><span class="calendar-date sun">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date">20</span><span class="calendar-date">21</span><span class="calendar-date sun">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date">27</span><span class="calendar-date">28</span><span class="calendar-date sun">29</span><span class="calendar-date">30</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
                    <div class="month-slide" data-month-index="11">
                        <div class="calendar-days"><span>M</span><span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span></div>
                        <div class="calendar-dates"><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span><span class="calendar-date">1</span><span class="calendar-date">2</span><span class="calendar-date">3</span><span class="calendar-date">4</span><span class="calendar-date">5</span><span class="calendar-date sun">6</span><span class="calendar-date">7</span><span class="calendar-date">8</span><span class="calendar-date">9</span><span class="calendar-date">10</span><span class="calendar-date">11</span><span class="calendar-date">12</span><span class="calendar-date sun">13</span><span class="calendar-date">14</span><span class="calendar-date">15</span><span class="calendar-date">16</span><span class="calendar-date">17</span><span class="calendar-date">18</span><span class="calendar-date">19</span><span class="calendar-date sun">20</span><span class="calendar-date">21</span><span class="calendar-date">22</span><span class="calendar-date">23</span><span class="calendar-date">24</span><span class="calendar-date">25</span><span class="calendar-date">26</span><span class="calendar-date sun">27</span><span class="calendar-date">28</span><span class="calendar-date">29</span><span class="calendar-date">30</span><span class="calendar-date">31</span><span class="calendar-date empty">.</span><span class="calendar-date empty">.</span></div>
                    </div>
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
                    <option value="" disabled selected hidden>Silahkan pilih Guru BK</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id_guru }}">{{ $g->nama_guru }}</option>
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
                <input type="text" name="topik_konseling" class="form-control" placeholder="Masukkan topik konseling" required>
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
                <textarea name="alasan_pengajuan" rows="3" class="form-control" placeholder="Tuliskan alasan pengajuan" required></textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-3 mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-5" style="border-radius:10px">Batal</a>
            <button class="btn btn-primary px-5" style="border-radius:10px;background:#3156d3;border-color:#3156d3">Ajukan</button>
        </div>
        <div class="booking-info-strip">Status pengajuan akan tersimpan sebagai pending setelah berhasil diajukan.</div>
    </form>
</div>
<script>
(function(){
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    let activeMonth = 0;
    const slides = Array.from(document.querySelectorAll('.month-slide'));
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
        slides.forEach((slide, index) => slide.classList.toggle('active', index === activeMonth));
        if(label) label.textContent = `${monthNames[activeMonth]} 2026`;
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
        activeMonth = (activeMonth - 1 + 12) % 12;
        renderMonth();
    });

    document.getElementById('monthNext')?.addEventListener('click', function(){
        activeMonth = (activeMonth + 1) % 12;
        renderMonth();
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
