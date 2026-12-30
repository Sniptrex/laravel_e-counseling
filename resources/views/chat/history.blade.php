@extends('layouts.app')
@section('content')
@if(session('auth_role') === 'guru_bk')
<div class="title">Riwayat Obrolan</div>
<p class="subtitle">Guru BK melihat daftar seluruh obrolan siswa.</p>
<div class="cardx">
    <form method="get" action="{{ route('chat.history') }}" class="mb-4">
        <div class="input-group" style="max-width:620px;border:1px solid #dbe3ee;border-radius:12px;overflow:hidden;background:#f8fafc">
            <span class="input-group-text border-0 bg-transparent"><i class="bi bi-search"></i></span>
            <input
                type="search"
                name="q"
                value="{{ $pencarianRiwayat }}"
                class="form-control border-0 bg-transparent"
                placeholder="Cari ID, siswa, pesan, lampiran, atau tanggal..."
                autocomplete="off"
            >
            @if($pencarianRiwayat !== '')
                <a href="{{ route('chat.history') }}" class="btn border-0 d-flex align-items-center" aria-label="Hapus pencarian" title="Hapus pencarian">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
            <button type="submit" class="btn btn-primary px-4" style="background:#132bd2;border-color:#132bd2">Cari</button>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>ID Room</th><th>Siswa</th><th>Kelas</th><th>Guru BK</th><th>Jenis</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($rooms as $room)
                <tr>
                    <td>{{ $room->id_obrolan }}</td>
                    <td>{{ !empty($room->is_anonim) ? 'Anonim' : $room->nama_siswa }}</td>
                    <td>{{ !empty($room->is_anonim) ? '-' : $room->kelas }}</td>
                    <td>{{ $room->nama_guru }}</td>
                    <td>{{ $room->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }}</td>
                    <td><span class="badge text-bg-secondary">{{ $room->status_room }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($room->dibuat_pada)->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('chat.room',$room->id_obrolan) }}" class="btn btn-sm btn-green">Lihat Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">{{ $pencarianRiwayat !== '' ? 'Riwayat yang dicari tidak ditemukan.' : 'Tidak ada riwayat obrolan.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $rooms->links('vendor.pagination.custom') }}
</div>
@else
<style>
    .history-chat-page{background:#f6f7fb;margin:-34px -42px;padding:34px 42px 48px;min-height:calc(100vh - 74px)}
    .history-title{font-size:26px;font-weight:700;margin-bottom:8px}
    .history-subtitle{font-size:16px;color:#667085;margin-bottom:22px}
    .history-stat{background:#fff;border:1px solid #edf1f7;border-radius:16px;padding:16px 20px;display:flex;align-items:center;gap:16px;min-height:84px;box-shadow:0 1px 4px rgba(15,23,42,.03)}
    .history-stat-icon{width:46px;height:46px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px}
    .history-stat-number{font-size:22px;font-weight:800;color:#1f2937;line-height:1}
    .history-stat-label{font-size:15px;color:#667085;margin-top:4px}
    .history-chat-grid{display:grid;grid-template-columns:minmax(320px,.9fr) minmax(0,1.45fr);gap:20px;align-items:stretch;height:clamp(620px,calc(100vh - 250px),780px)}
    .history-panel{background:#fff;border:1px solid #edf1f7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(15,23,42,.04);min-height:0}
    .history-summary-panel,.history-detail-panel{height:100%;display:flex;flex-direction:column;overflow:hidden}
    .history-panel-title{font-size:20px;font-weight:700;margin-bottom:4px}
    .history-panel-sub{font-size:14px;color:#667085;margin-bottom:14px}
    .history-room-search{margin-bottom:14px}
    .history-room-search .input-group{border:1px solid #dbe3ee;border-radius:12px;overflow:hidden;background:#f8fafc}
    .history-room-search .input-group-text,.history-room-search input{border:0;background:transparent;font-size:14px;box-shadow:none}
    .history-room-search .form-control:focus{border:0!important;outline:0!important;box-shadow:none!important;background:transparent}
    .history-option-tabs{display:flex;gap:10px;margin-bottom:14px}
    .history-option-tabs a{flex:1;text-align:center;padding:10px 14px;border-radius:10px;border:1px solid #e1e7f0;background:#fff;color:#334155;text-decoration:none;font-weight:700;font-size:14px}
    .history-option-tabs a.active{background:#132bd2;border-color:#132bd2;color:#fff}
    .history-summary-list{flex:1;min-height:0;overflow-y:auto;padding-right:6px;scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
    .history-summary-list::-webkit-scrollbar{width:6px}
    .history-summary-list::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px}
    .history-date-label{font-size:12px;font-weight:700;line-height:1.2;color:#64748b;margin:3px 4px 8px;padding:5px 9px;border-radius:999px;background:#f1f5f9;width:fit-content}
    .history-summary-pagination{flex:0 0 auto;padding-top:10px}
    .history-room-link{display:flex;align-items:center;gap:13px;padding:13px 14px;border:1px solid #edf1f7;border-radius:14px;text-decoration:none;color:#1f2937;margin-bottom:10px;background:#fff}
    .history-room-link.active{background:#eaf2ff;border-color:#bed3ff}
    .history-avatar{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#dbeafe;color:#3156d3;font-weight:700;flex:0 0 42px}
    .history-avatar.green{background:#dcfce7;color:#16a34a}
    .history-avatar.orange{background:#ffedd5;color:#f97316}
    .history-room-main{min-width:0;flex:1}
    .history-room-name{font-weight:700;font-size:16px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .history-room-last{font-size:14px;color:#667085;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .history-room-meta{text-align:right;font-size:13px;color:#667085;min-width:62px}
    .history-room-badge{display:inline-flex;margin-top:6px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700;background:#d1fadf;color:#15803d}
    .history-read-head{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#fff;border:1px solid #edf1f7;border-radius:14px;padding:14px 16px;margin-bottom:14px}
    .history-read-name{font-weight:700;font-size:17px}
    .history-read-topic{font-size:14px;color:#667085}
    .history-read-status{padding:6px 16px;border-radius:999px;background:#d1fadf;color:#15803d;font-weight:700;font-size:13px}
    .history-read-box{flex:1;min-height:0;overflow-y:auto;overflow-x:hidden;background:#f8fafc;border:1px solid #edf1f7;border-radius:16px;padding:18px;scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
    .history-read-box::-webkit-scrollbar{width:6px}
    .history-read-box::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px}
    .history-bubble{width:fit-content;max-width:74%;padding:6px 9px;border-radius:9px;margin-bottom:7px;font-size:16px;line-height:1.3;overflow-wrap:anywhere}
    .history-bubble.guru{background:#e9edf4;color:#334155;border-bottom-left-radius:5px}
    .history-bubble.siswa{background:rgba(34,197,94,.18);color:#111827;border:1px solid rgba(34,197,94,.35);margin-left:auto;border-bottom-right-radius:5px}
    .history-bubble::after{content:"";display:block;clear:both}
    .history-bubble-time{display:inline-block;float:right;font-size:10px;opacity:.72;margin:2px 0 0 24px;text-align:right;white-space:nowrap;transform:translateY(-1px)}
    .history-read-note{border:1px solid #e1e7f0;border-radius:10px;padding:12px 14px;color:#667085;font-size:14px;margin-top:14px;background:#fff}
    @media(max-width:1100px){.history-chat-grid{grid-template-columns:1fr;height:auto}.history-summary-panel,.history-detail-panel{height:620px}.history-chat-page{margin:-24px -18px;padding:24px 18px}}
</style>
<div class="history-chat-page">
    <div class="history-title">Lihat Riwayat Obrolan</div>
    <div class="history-subtitle">Menampilkan daftar ringkas obrolan. Pilih salah satu riwayat untuk melihat seluruh teks dan media chat.</div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="history-stat">
                <div class="history-stat-icon" style="background:#dbeafe;color:#3156d3"><i class="bi bi-chat-square-text"></i></div>
                <div><div class="history-stat-number">{{ (int) ($historyCounts->total ?? 0) }}</div><div class="history-stat-label">Total Riwayat</div></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="history-stat">
                <div class="history-stat-icon" style="background:#dcfce7;color:#16a34a"><i class="bi bi-chat-left-text"></i></div>
                <div><div class="history-stat-number">{{ (int) ($historyCounts->konseling ?? 0) }}</div><div class="history-stat-label">Konseling Chat</div></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="history-stat">
                <div class="history-stat-icon" style="background:#ffedd5;color:#f97316"><i class="bi bi-chat-heart"></i></div>
                <div><div class="history-stat-number">{{ (int) ($historyCounts->ecurhat ?? 0) }}</div><div class="history-stat-label">E-Curhat</div></div>
            </div>
        </div>
    </div>

    <div class="history-chat-grid">
        <div class="history-panel history-summary-panel">
            <div class="history-panel-title">Daftar Ringkas Obrolan</div>
            <div class="history-panel-sub">Sistem akan menampilkan riwayat chat, atau notifikasi jika tidak ada riwayat.</div>
            <div class="history-room-search">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input id="historyRoomSearch" type="search" class="form-control" placeholder="Cari obrolan..." autocomplete="off">
                </div>
            </div>

            <?php
                $groupedRooms = $rooms->getCollection()->groupBy(function ($room) {
                    return \Carbon\Carbon::parse($room->last_time ?: ($room->ditutup_pada ?: $room->dibuat_pada))->toDateString();
                });
            ?>
            <div class="history-option-tabs">
                <a href="{{ route('chat.history', ['opsi' => 'konseling']) }}" class="{{ $opsiRiwayat === 'konseling' ? 'active' : '' }}">Konseling Chat</a>
                <a href="{{ route('chat.history', ['opsi' => 'ecurhat']) }}" class="{{ $opsiRiwayat === 'ecurhat' ? 'active' : '' }}">E-Curhat</a>
            </div>

            <div class="history-summary-list">
                @forelse($groupedRooms as $tanggalRiwayat => $daftarRiwayat)
                    <?php
                        $tanggalGrup = \Carbon\Carbon::parse($tanggalRiwayat);
                        if ($tanggalGrup->isToday()) {
                            $labelTanggal = 'Hari ini • '.$tanggalGrup->translatedFormat('d F Y');
                        } elseif ($tanggalGrup->isYesterday()) {
                            $labelTanggal = 'Kemarin • '.$tanggalGrup->translatedFormat('d F Y');
                        } else {
                            $labelTanggal = $tanggalGrup->translatedFormat('l • d F Y');
                        }
                    ?>
                    <div class="history-date-group">
                    <div class="history-date-label">{{ $labelTanggal }}</div>

                    @foreach($daftarRiwayat as $room)
                        <?php
                            $avatarClass = $room->opsi_chat ? 'orange' : 'green';
                            $active = optional($selectedRoom)->id_obrolan === $room->id_obrolan;
                        ?>
                        <a href="{{ route('chat.history', ['opsi' => $opsiRiwayat, 'room' => $room->id_obrolan]) }}" class="history-room-link {{ $active ? 'active' : '' }}" data-search="{{ strtolower($room->id_obrolan.' '.$room->nama_guru.' '.($room->last_message ?: '').' '.($room->last_attachment_name ?: '').' '.$labelTanggal) }}">
                            <div class="history-avatar {{ $avatarClass }}">{{ $room->opsi_chat ? 'EC' : 'BK' }}</div>
                            <div class="history-room-main">
                                <div class="history-room-name">{{ $room->nama_guru }}</div>
                                <div class="history-room-last">{{ \Illuminate\Support\Str::limit($room->last_message ?: ($room->last_attachment_name ? 'Lampiran: '.$room->last_attachment_name : 'Belum ada pesan.'), 34) }}</div>
                            </div>
                            <div class="history-room-meta">
                                <div>{{ $room->last_time ? \Carbon\Carbon::parse($room->last_time)->format('H:i') : '-' }}</div>
                                <span class="history-room-badge">{{ $room->status_room }}</span>
                            </div>
                        </a>
                    @endforeach
                    </div>
                @empty
                    <div class="history-read-note text-center">Tidak Ada Riwayat {{ $opsiRiwayat === 'ecurhat' ? 'E-Curhat' : 'Konseling Chat' }}.</div>
                @endforelse
            </div>

            <div class="history-summary-pagination">{{ $rooms->links('vendor.pagination.custom') }}</div>
        </div>

        <div class="history-panel history-detail-panel">
            <div class="history-panel-title">Seluruh Teks dan Media Chat</div>
            <div class="history-panel-sub">Menampilkan detail isi obrolan setelah memilih salah satu ringkasan obrolan.</div>

            @if($selectedRoom)
                <div class="history-read-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="history-avatar {{ $selectedRoom->opsi_chat ? 'orange' : 'green' }}">{{ $selectedRoom->opsi_chat ? 'EC' : 'BK' }}</div>
                        <div>
                            <div class="history-read-name">{{ $selectedRoom->nama_guru }}</div>
                            <div class="history-read-topic">Topik: {{ $selectedRoom->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }} • {{ \Carbon\Carbon::parse($selectedRoom->dibuat_pada)->translatedFormat('l, d M Y') }}</div>
                        </div>
                    </div>
                    <span class="history-read-status">{{ $selectedRoom->status_room }}</span>
                </div>

                <div class="history-read-box">
                    @forelse($selectedMessages as $msg)
                        @php($mine = $msg->pengirim === 'Siswa')
                        <div class="history-bubble {{ $mine ? 'siswa' : 'guru' }}">
                            <div>{{ $msg->isi_pesan }}</div>
                            @include('chat.partials.attachment', ['message' => $msg])
                            <div class="history-bubble-time">{{ \Carbon\Carbon::parse($msg->dikirim_pada)->format('H:i') }}</div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">Belum ada pesan pada riwayat ini.</div>
                    @endforelse
                </div>

                <div class="history-read-note">Mode riwayat hanya untuk melihat seluruh teks dan media chat. Pengiriman pesan dilakukan melalui menu Konseling Chat / E-Curhat.</div>
            @else
                <div class="history-read-note text-center py-5">Pilih salah satu riwayat obrolan untuk melihat isi chat.</div>
            @endif
        </div>
    </div>
</div>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('historyRoomSearch');
    search?.addEventListener('input', function () {
        const keyword = this.value.trim().toLocaleLowerCase('id-ID');
        document.querySelectorAll('.history-date-group').forEach(function (group) {
            let visibleCount = 0;
            group.querySelectorAll('.history-room-link').forEach(function (room) {
                const visible = !keyword || (room.dataset.search || '').includes(keyword);
                room.style.display = visible ? '' : 'none';
                if (visible) visibleCount++;
            });
            group.style.display = visibleCount ? '' : 'none';
        });
    });
});
</script>
@endsection
