@extends('layouts.app')
@section('content')
<style>
    .kues-panel{background:#fff;border:1px solid #dfe9e7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(19,78,74,.04)}
    .kues-note{background:#e8f3f1;border:1px solid #d9ece9;border-radius:14px;padding:18px;font-size:16px;color:#3d4c50}
    .question-item{border:1px solid #dfe9e7;border-radius:16px;padding:18px;margin-bottom:16px;background:#fff}
    .question-title{font-weight:700;font-size:18px;margin-bottom:12px}
    .answer-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}
    .answer-box{border:1px solid #dfe9e7;border-radius:12px;padding:10px;text-align:center;font-size:14px}
    .answer-box input{margin-bottom:6px}
    .history-score{padding:6px 14px;border-radius:999px;background:#d9ece9;color:#0f766e;font-weight:700;font-size:14px}
    .kues-history-panel{width:100%}
    .kues-history-panel .table th,.kues-history-panel .table td{vertical-align:middle}
    .kues-history-panel .table th:nth-child(2),.kues-history-panel .table td:nth-child(2){text-align:center}
    .kues-pagination .custom-pagination-wrap{margin-top:14px}
    .kues-pagination .custom-pagination{gap:5px;justify-content:center;flex-wrap:nowrap}
    .kues-pagination .custom-page-link{min-width:30px;height:30px;padding:0 7px;border-radius:7px;font-size:12px}
    .kues-pagination .custom-page-link i{font-size:13px}
</style>
<div class="mb-4">
    <div style="font-size:32px;font-weight:700;line-height:1.15">Isi Kuesioner</div>
    <div class="subtitle">Isi kuesioner mandiri sebelum melakukan booking atau konseling.</div>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="kues-panel kues-history-panel">
            <div class="kues-note mb-4">
                <strong>Petunjuk Pengisian</strong>
                <ul class="mb-0 mt-2">
                    <li>Jawablah setiap pertanyaan sesuai kondisi Anda saat ini.</li>
                    <li>Pilih salah satu jawaban dari tidak pernah sampai selalu.</li>
                    <li>Hasil skor akan tersimpan dan dapat digunakan saat booking konseling.</li>
                </ul>
            </div>
            <form method="post" action="{{ route('siswa.kuesioner.store') }}">
                @csrf
                @foreach($questions as $q)
                    <div class="question-item">
                        <div class="question-title">{{ $loop->iteration }}. {{ $q->pertanyaan }}</div>
                        <div class="answer-grid">
                            @foreach([1=>'Tidak Pernah',2=>'Jarang',3=>'Kadang',4=>'Sering',5=>'Selalu'] as $val=>$label)
                                <label class="answer-box">
                                    <input type="radio" name="answers[{{ $q->id_kuesioner }}]" value="{{ $val }}" required>
                                    <div>{{ $label }}</div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="mb-3 mt-3">
                    <label class="form-label fw-bold">Catatan Tambahan</label>
                    <textarea name="catatan_tambahan" class="form-control" rows="4" placeholder="Tuliskan catatan tambahan jika diperlukan..."></textarea>
                </div>
                <div class="d-flex gap-3">
                    <button class="btn btn-primary px-5" style="background:#0f766e;border-color:#0f766e;border-radius:10px">Kirim</button>
                    <button type="reset" class="btn btn-outline-secondary px-5" style="border-radius:10px">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-xl-4 kues-samping">
        <div class="kues-panel mb-4 text-center">
            <div class="text-muted">Pertanyaan Aktif</div>
            <div style="font-size:52px;font-weight:700;color:#0f766e;line-height:1.1">{{ $questions->count() }}</div>
            <div class="text-muted mt-2">Siapkan waktu sejenak untuk menjawab semuanya.</div>
        </div>
        <div class="kues-panel">
            <div class="fw-bold mb-3" style="font-size:22px">Riwayat Kuesioner</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>ID</th><th>Skor</th><th>Hari/Tanggal</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->id_hasil_kuesioner }}</td>
                                <td><span class="history-score">{{ $item->skor_jawaban }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d M Y') }}<br><small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }} WIB</small></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="kues-pagination">{{ $items->onEachSide(1)->links('vendor.pagination.custom') }}</div>
        </div>
    </div>
</div>
@endsection
