@extends('layouts.app')
@section('content')
<style>
    .student-chat-page{background:#f6f7fb;margin:-34px -42px;padding:0 0 38px;min-height:calc(100vh - 74px)}
    .chat-app-wrap{display:grid;grid-template-columns:330px minmax(0,1fr);background:#fff;border:1px solid #edf1f7;border-radius:0 0 18px 18px;overflow:hidden;height:calc(100vh - 110px);min-height:560px;max-height:760px}
    .chat-left{border-right:1px solid #edf1f7;background:#fff;padding:22px;min-height:0;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
    .chat-left::-webkit-scrollbar{width:7px}.chat-left::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px}.chat-left::-webkit-scrollbar-track{background:transparent}
    .chat-section-label{font-size:16px;font-weight:700;color:#334155;margin:8px 0 12px}
    .chat-section-date{font-size:13px;font-weight:700;color:#667085;margin:10px 4px 8px}
    .chat-room-search{position:sticky;top:-22px;z-index:3;background:#fff;padding:22px 0 12px;margin-top:-22px}
    .chat-room-search .input-group{border:1px solid #dbe3ee;border-radius:12px;overflow:hidden;background:#f8fafc}
    .chat-room-search .input-group-text,.chat-room-search input{border:0;background:transparent;font-size:14px;box-shadow:none}
    .chat-room-search .form-control:focus{border:0 !important;outline:0 !important;box-shadow:none !important;background:transparent}
    .chat-room-item{display:flex;gap:12px;align-items:center;padding:14px 12px;border:1px solid #edf1f7;border-radius:14px;text-decoration:none;color:#1f2937;margin-bottom:10px;background:#fff}
    .chat-room-item.active{background:#dbeafe;border-color:#b9d2ff}
    .chat-avatar{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#dcfce7;color:#16a34a;font-weight:700;flex:0 0 42px}
    .chat-avatar.purple{background:#ede9fe;color:#7c3aed}
    .chat-avatar.yellow{background:#fef3c7;color:#d97706}
    .chat-room-main{min-width:0;flex:1}
    .chat-room-name{font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .chat-room-last{font-size:13px;color:#667085;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .chat-room-time{font-size:12px;color:#667085;min-width:48px;text-align:right}
    .chat-main{display:flex;flex-direction:column;background:#fff;min-height:0;overflow:hidden}
    .chat-head{display:flex;align-items:center;gap:13px;padding:18px 22px;border-bottom:1px solid #edf1f7}
    .chat-head-name{font-weight:700;font-size:18px}
    .chat-head-sub{font-size:14px;color:#667085}
    .chat-body{flex:1;background:#f8fafc;padding:22px;overflow-y:auto;min-height:0;scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
    .date-pill{margin:0 auto 18px;background:#e4e9f0;color:#667085;border-radius:999px;padding:7px 18px;width:max-content;font-size:13px}
    .chat-bubble{width:fit-content;max-width:64%;border-radius:9px;padding:6px 9px;margin-bottom:7px;line-height:1.3;font-size:16px;overflow-wrap:anywhere}
    .chat-bubble.other{background:#fff;border:1px solid #dbe2f0;border-bottom-left-radius:5px;color:#334155}
    .chat-bubble.me{background:rgba(34,197,94,.18);color:#111827;border:1px solid rgba(34,197,94,.35);margin-left:auto;border-bottom-right-radius:5px}
    .chat-bubble::after{content:"";display:block;clear:both}
    .chat-time{display:inline-block;float:right;font-size:10px;opacity:.72;margin:2px 0 0 24px;text-align:right;white-space:nowrap;transform:translateY(-1px)}
    .chat-reminder{display:flex;align-items:center;gap:10px;padding:12px 22px;background:#fff7ed;border-top:1px solid #ffedd5;color:#9a3412;font-size:14px;font-weight:600}
    .chat-reminder-close{margin-left:auto;border:0;background:transparent;color:#9a3412;width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer}
    .chat-reminder-close:hover{background:#ffedd5}
    .chat-privacy-form{padding:10px 18px;background:#fff;border-top:1px solid #edf1f7}
    .chat-privacy-form .form-label{font-size:14px;font-weight:600;line-height:1.2;margin-bottom:6px!important}
    .chat-privacy-form .form-select{width:190px;max-width:190px;min-height:38px;padding-top:6px;padding-bottom:6px;border-radius:9px;font-size:14px}
    .chat-privacy-form small{font-size:13px;line-height:1.3}
    .chat-reply{display:flex;gap:10px;align-items:center;border-top:1px solid #edf1f7;padding:18px 22px;background:#fff;flex-wrap:wrap}
    .chat-reply input{border:1px solid #dbe3ee;border-radius:12px;height:46px;padding:0 15px;flex:1;font-size:16px;line-height:1.3}
    .chat-reply input::placeholder{font-size:16px}
    .chat-reply .attach{font-size:20px;color:#64748b;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border:1px solid #dbe3ee;border-radius:12px;cursor:pointer;background:#fff}
    .chat-send-btn{width:46px;height:46px;flex:0 0 46px;border-radius:12px;border:0;background:#132bd2;color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center}
    .chat-empty{height:100%;display:flex;align-items:center;justify-content:center;color:#667085;text-align:center;padding:30px}
    .new-chat-card{background:#fff;border:1px solid #edf1f7;border-radius:18px;padding:22px;box-shadow:0 2px 8px rgba(15,23,42,.04);margin:22px}
    .new-chat-card .form-label{font-weight:700;color:#475467;font-size:15px}
    .new-chat-card .form-control,.new-chat-card .form-select{border-radius:10px;min-height:44px}
    @media(max-width:1100px){.student-chat-page{margin:-24px -18px}.chat-app-wrap{grid-template-columns:1fr;height:auto;max-height:none}.chat-left{border-right:0;border-bottom:1px solid #edf1f7;max-height:520px}.chat-main{min-height:620px}.chat-body{min-height:410px}}
</style>
<div class="student-chat-page">
    @if($activeRoom)
        <div class="chat-app-wrap">
            <div class="chat-left">
                <div class="chat-room-search">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input id="chatRoomSearch" type="search" class="form-control" placeholder="Cari obrolan..." autocomplete="off">
                    </div>
                </div>
                <div class="chat-section-label">Konseling Chat</div>
                <?php
                    $roomKonselingPerHari = $rooms->where('opsi_chat', false)->groupBy(function ($room) {
                        return \Carbon\Carbon::parse($room->last_time ?: $room->dibuat_pada)->toDateString();
                    });
                ?>
                @forelse($roomKonselingPerHari as $tanggalRoom => $daftarRoom)
                    <?php
                        $waktuRoom = \Carbon\Carbon::parse($tanggalRoom);
                        $labelHariRoom = $waktuRoom->isToday() ? 'Hari ini' : ($waktuRoom->isYesterday() ? 'Kemarin' : $waktuRoom->translatedFormat('l'));
                    ?>
                    <div class="chat-date-group">
                        <div class="chat-section-date">{{ $labelHariRoom }} &bull; {{ $waktuRoom->translatedFormat('d F Y') }}</div>
                        @foreach($daftarRoom as $room)
                        <a href="{{ route('chat.start', ['room' => $room->id_obrolan]) }}" class="chat-room-item {{ $activeRoom->id_obrolan === $room->id_obrolan ? 'active' : '' }}" data-search="{{ strtolower($room->nama_guru.' '.($room->last_message ?: '').' '.($room->last_attachment_name ?: '').' '.$labelHariRoom.' '.$waktuRoom->translatedFormat('d F Y')) }}">
                            <div class="chat-avatar">BK</div>
                            <div class="chat-room-main">
                                <div class="chat-room-name">{{ $room->nama_guru }}</div>
                                <div class="chat-room-last">{{ \Illuminate\Support\Str::limit($room->last_message ?: ($room->last_attachment_name ? 'Lampiran: '.$room->last_attachment_name : 'Belum ada pesan.'), 28) }}</div>
                            </div>
                            <div class="chat-room-time">{{ $room->last_time ? \Carbon\Carbon::parse($room->last_time)->format('H:i') : '-' }}</div>
                        </a>
                        @endforeach
                    </div>
                @empty
                    <div class="text-muted small mb-3">Belum ada Konseling Chat.</div>
                @endforelse

                <div class="chat-section-label mt-4">E-Curhat</div>
                <?php
                    $roomEcurhatPerHari = $rooms->where('opsi_chat', true)->groupBy(function ($room) {
                        return \Carbon\Carbon::parse($room->last_time ?: $room->dibuat_pada)->toDateString();
                    });
                ?>
                @forelse($roomEcurhatPerHari as $tanggalRoom => $daftarRoom)
                    <?php
                        $waktuRoom = \Carbon\Carbon::parse($tanggalRoom);
                        $labelHariRoom = $waktuRoom->isToday() ? 'Hari ini' : ($waktuRoom->isYesterday() ? 'Kemarin' : $waktuRoom->translatedFormat('l'));
                    ?>
                    <div class="chat-date-group">
                        <div class="chat-section-date">{{ $labelHariRoom }} &bull; {{ $waktuRoom->translatedFormat('d F Y') }}</div>
                        @foreach($daftarRoom as $room)
                        <a href="{{ route('chat.start', ['room' => $room->id_obrolan]) }}" class="chat-room-item {{ $activeRoom->id_obrolan === $room->id_obrolan ? 'active' : '' }}" data-search="{{ strtolower($room->nama_guru.' '.($room->last_message ?: '').' '.($room->last_attachment_name ?: '').' '.$labelHariRoom.' '.$waktuRoom->translatedFormat('d F Y')) }}">
                            <div class="chat-avatar yellow">EC</div>
                            <div class="chat-room-main">
                                <div class="chat-room-name">{{ $room->nama_guru }}</div>
                                <div class="chat-room-last">{{ \Illuminate\Support\Str::limit($room->last_message ?: ($room->last_attachment_name ? 'Lampiran: '.$room->last_attachment_name : 'Belum ada pesan.'), 28) }}</div>
                            </div>
                            <div class="chat-room-time">{{ $room->last_time ? \Carbon\Carbon::parse($room->last_time)->format('H:i') : '-' }}</div>
                        </a>
                        @endforeach
                    </div>
                @empty
                    <div class="text-muted small mb-3">Belum ada E-Curhat.</div>
                @endforelse

                <a href="#buat-obrolan-baru" class="btn btn-outline-secondary w-100 mt-3" style="border-radius:10px">Buat Obrolan Baru</a>
            </div>

            <div class="chat-main">
                <div class="chat-head">
                    <button type="button" class="chat-list-toggle" data-chat-list-toggle title="Daftar Obrolan" aria-label="Daftar Obrolan"><i class="bi bi-list-ul"></i></button>
                    <div class="chat-avatar {{ $activeRoom->opsi_chat ? 'yellow' : '' }}">{{ $activeRoom->opsi_chat ? 'EC' : 'BK' }}</div>
                    <div>
                        <div class="chat-head-name">{{ $activeRoom->nama_guru }}</div>
                        <div class="chat-head-sub">{{ $activeRoom->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }} • {{ $activeRoom->status_room }}</div>
                    </div>
                </div>
                <div class="chat-body">
                    <?php
                        $tanggalPesanTerakhir = null;
                    ?>
                    @forelse($messages as $msg)
                        <?php
                            $mine = $msg->pengirim === 'Siswa';
                            $waktuPesan = \Carbon\Carbon::parse($msg->dikirim_pada);
                            $tanggalPesan = $waktuPesan->toDateString();
                        ?>
                        @if($tanggalPesanTerakhir !== $tanggalPesan)
                            <?php
                                $klasifikasiHari = $waktuPesan->isToday()
                                    ? 'Hari ini'
                                    : ($waktuPesan->isYesterday() ? 'Kemarin' : $waktuPesan->translatedFormat('l'));
                            ?>
                            <div class="date-pill">{{ $klasifikasiHari }} &bull; {{ $waktuPesan->translatedFormat('d F Y') }}</div>
                            <?php
                                $tanggalPesanTerakhir = $tanggalPesan;
                            ?>
                        @endif
                        <div class="chat-bubble {{ $mine ? 'me' : 'other' }}">
                            <div>{{ $msg->isi_pesan }}</div>
                            @include('chat.partials.attachment', ['message' => $msg])
                            <div class="chat-time">{{ $waktuPesan->format('H:i') }} WIB</div>
                        </div>
                    @empty
                        <div class="chat-empty">Belum ada pesan pada obrolan ini.</div>
                    @endforelse
                    <div id="chatAttachmentPreviewSiswa" class="pending-attachment-preview"></div>
                </div>
                <div class="chat-reminder" data-chat-reminder>
                    <i class="bi bi-clock-history"></i>
                    <span>Pengingat: batas obrolan hanya sampai jam 21.00 WIB.</span>
                    <button type="button" class="chat-reminder-close" data-close-chat-reminder aria-label="Tutup pengingat"><i class="bi bi-x-lg"></i></button>
                </div>
                <form method="post" action="{{ route('chat.privacy.update', $activeRoom->id_obrolan) }}" class="chat-privacy-form">
                    @csrf
                    <label class="form-label mb-1">Ubah Opsi Privasi</label>
                    <div class="d-flex gap-2 align-items-center">
                        <select name="opsi_anonim" class="form-select" onchange="this.form.submit()">
                            <option value="1" {{ !empty($activeRoom->is_anonim) ? 'selected' : '' }}>Anonim</option>
                            <option value="0" {{ empty($activeRoom->is_anonim) ? 'selected' : '' }}>Open Identity</option>
                        </select>
                        <small class="text-muted">Perubahan ini akan terlihat pada tampilan Guru BK.</small>
                    </div>
                </form>
                @if($activeRoom->status_room === 'Selesai')
                    <div class="alert alert-warning mb-0">Obrolan sudah diakhiri. Guru BK dan siswa tidak bisa mengirim pesan lagi.</div>
                @elseif($chatClosed)
                    <div class="alert alert-warning mb-0">Batas waktu obrolan telah berakhir. Pesan dapat dikirim kembali sebelum pukul 21.00 WIB.</div>
                @else
                    <form method="post" action="{{ route('chat.send', $activeRoom->id_obrolan) }}" class="chat-reply" enctype="multipart/form-data">
                        @csrf
                        <input name="isi_pesan" placeholder="Tulis balasan atau pilih lampiran...">
                        <label class="form-check mb-0 d-none">
                            <input type="checkbox" class="form-check-input" name="opsi_anonim" value="1" {{ !empty($activeRoom->is_anonim) ? 'checked' : '' }}>
                        </label>
                        <label class="attach" for="lampiranChat" title="Pilih Lampiran"><i class="bi bi-paperclip"></i></label>
                        <input id="lampiranChat" type="file" name="lampiran" class="d-none" data-preview-target="chatAttachmentPreviewSiswa">
                        <button class="chat-send-btn"><i class="bi bi-send"></i></button>
                    </form>
                @endif
            </div>
        </div>

        <div id="buat-obrolan-baru" class="new-chat-card mt-4">
            <div class="fw-bold mb-3" style="font-size:20px">Buat Obrolan Baru</div>
            @if($chatClosed)
                <div class="alert alert-warning">Pembuatan obrolan baru ditutup setelah pukul 21.00 WIB.</div>
            @endif
            <form method="post" action="{{ route('chat.start.store') }}" enctype="multipart/form-data">
                @csrf
                <fieldset {{ $chatClosed ? 'disabled' : '' }}>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Guru BK Tujuan</label>
                        <select name="id_guru" class="form-select" required>
                            <option value="" disabled selected hidden>Silahkan pilih guru bk</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id_guru }}">{{ $g->nama_guru }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Opsi Layanan</label>
                        <select name="opsi_chat" class="form-select" required>
                            <option value="" disabled selected hidden>Pilih opsi layanan</option>
                            <option value="0">Konseling Chat</option>
                            <option value="1">E-Curhat</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Privasi</label>
                        <select name="opsi_anonim" class="form-select" required>
                            <option value="" disabled selected hidden>Pilih opsi privasi</option>
                            <option value="1">Anonim</option>
                            <option value="0">Open Identity</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pesan atau Keluh Kesah <span class="text-danger">*</span></label>
                        <textarea name="isi_pesan" rows="4" class="form-control" required placeholder="Tuliskan pesan baru..."></textarea>
                    </div>
                    <div class="col-12"><label class="form-label">Lampiran (opsional, maks. 2 MB)</label><input name="lampiran" type="file" class="form-control"></div>
                </div>
                <button class="btn btn-primary mt-3 px-5" style="background:#3156d3;border-color:#3156d3;border-radius:10px">Kirim</button>
                </fieldset>
            </form>
        </div>
    @else
        <div class="new-chat-card">
            <div style="font-size:32px;font-weight:700;line-height:1.15">Konseling Chat / E-Curhat</div>
            <div class="subtitle mb-2">Belum ada obrolan. Buat obrolan baru dengan Guru BK.</div>
            <div class="chat-reminder" data-chat-reminder style="border:1px solid #ffedd5;border-radius:12px;padding:12px 14px;margin-bottom:18px">
                <i class="bi bi-clock-history"></i>
                <span>Pengingat: batas obrolan hanya sampai jam 21.00 WIB.</span>
                <button type="button" class="chat-reminder-close" data-close-chat-reminder aria-label="Tutup pengingat"><i class="bi bi-x-lg"></i></button>
            </div>
            @if($chatClosed)
                <div class="alert alert-warning">Pembuatan obrolan baru ditutup setelah pukul 21.00 WIB.</div>
            @endif
            <form method="post" action="{{ route('chat.start.store') }}" enctype="multipart/form-data">
                @csrf
                <fieldset {{ $chatClosed ? 'disabled' : '' }}>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Guru BK Tujuan</label>
                        <select name="id_guru" class="form-select" required>
                            <option value="" disabled selected hidden>Silahkan pilih guru bk</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id_guru }}">{{ $g->nama_guru }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Opsi Layanan</label>
                        <select name="opsi_chat" class="form-select" required>
                            <option value="" disabled selected hidden>Pilih opsi layanan</option>
                            <option value="0">Konseling Chat</option>
                            <option value="1">E-Curhat</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Privasi</label>
                        <select name="opsi_anonim" class="form-select" required>
                            <option value="" disabled selected hidden>Pilih opsi privasi</option>
                            <option value="1">Anonim</option>
                            <option value="0">Open Identity</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pesan atau Keluh Kesah <span class="text-danger">*</span></label>
                        <textarea name="isi_pesan" rows="8" class="form-control" required placeholder="Tuliskan pesan atau curahan hati Anda di sini..."></textarea>
                    </div>
                    <div class="col-12"><label class="form-label">Lampiran (opsional, maks. 2 MB)</label><input name="lampiran" type="file" class="form-control"></div>
                </div>
                <button class="btn btn-primary mt-3 px-5" style="background:#3156d3;border-color:#3156d3;border-radius:10px">Kirim</button>
                </fieldset>
            </form>
        </div>
    @endif
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const input = document.getElementById('lampiranChat');
  const search = document.getElementById('chatRoomSearch');

  document.querySelectorAll('[data-close-chat-reminder]').forEach(function (button) {
    button.addEventListener('click', function () {
      document.querySelectorAll('[data-chat-reminder]').forEach(function (reminder) {
        reminder.hidden = true;
      });
    });
  });

  search?.addEventListener('input', function () {
    const keyword = this.value.trim().toLocaleLowerCase('id-ID');
    document.querySelectorAll('.chat-date-group').forEach(function (group) {
      let visibleCount = 0;
      group.querySelectorAll('.chat-room-item').forEach(function (room) {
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
