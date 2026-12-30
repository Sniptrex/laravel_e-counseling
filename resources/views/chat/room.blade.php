@extends('layouts.app')
@section('content')
@if(session('auth_role') === 'guru_bk')
<div class="title">Detail Obrolan {{ $room->id_obrolan }}</div>
<p class="subtitle">Menampilkan seluruh teks chat sesuai activity riwayat obrolan dan respon obrolan.</p>
<div class="chat-grid">
    <div class="cardx chat-list">
        <h4 class="fw-bold">Ringkasan Obrolan</h4>
        <div class="border rounded p-3 mb-2">
            <small class="text-muted">Siswa</small><br>
            <strong>{{ !empty($room->is_anonim) ? 'Anonim' : $room->nama_siswa }}</strong>
        </div>
        <div class="border rounded p-3 mb-2">
            <small class="text-muted">Guru BK</small><br>
            <strong>{{ $room->nama_guru }}</strong>
        </div>
        <div class="border rounded p-3 mb-2">
            <small class="text-muted">Jenis Layanan</small><br>
            <strong>{{ $room->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }}</strong>
        </div>
        <div class="border rounded p-3 mb-2">
            <small class="text-muted">Status</small><br>
            <strong>{{ $room->status_room }}</strong>
        </div>
        <a href="{{ route('chat.history') }}" class="btn btn-outline-secondary w-100 mt-3">Kembali</a>
    </div>
    <div class="cardx">
        <div class="chat-box mb-3">
            @forelse($messages as $m)
                @php($mine = $m->pengirim==='Guru')
                <div class="msg {{ $mine ? 'me' : 'other' }}">
                    <strong>
                        @if($m->pengirim==='Siswa' && $m->opsi_anonim)
                            Anonim
                        @else
                            {{ $m->pengirim }}
                        @endif
                    </strong>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($m->dikirim_pada)->format('H:i') }}</small>
                    <div>{{ $m->isi_pesan }}</div>
                    @include('chat.partials.attachment', ['message' => $m])
                </div>
            @empty
                <p class="text-center text-muted">Belum ada pesan.</p>
            @endforelse
            <div id="chatAttachmentPreviewRoomGuru" class="pending-attachment-preview"></div>
        </div>
        @if($room->status_room === 'Selesai')
            <div class="alert alert-warning mb-0">Obrolan sudah diakhiri. Guru BK dan siswa tidak bisa mengirim pesan lagi.</div>
        @else
            <form method="post" action="{{ route('chat.send',$room->id_obrolan) }}" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <input name="isi_pesan" class="form-control" placeholder="Tulis pesan atau pilih lampiran...">
                    <input id="lampiranRoomGuru" name="lampiran" type="file" class="form-control" style="max-width:240px" data-preview-target="chatAttachmentPreviewRoomGuru">
                    <button class="btn btn-green">Kirim</button>
                </div>
            </form>
        @endif
    </div>
</div>
@else
<style>
    .student-room-shell{background:#f4f8f7;margin:-34px -42px;padding:0 0 38px;min-height:calc(100vh - 74px)}
    .student-room-layout{display:grid;grid-template-columns:330px minmax(0,1fr);background:#fff;border:1px solid #dfe9e7;border-radius:0 0 18px 18px;overflow:hidden;min-height:620px}
    .room-side{border-right:1px solid #dfe9e7;background:#fff;padding:22px}
    .room-main{display:flex;flex-direction:column;background:#fff}
    .room-info-card{border:1px solid #dfe9e7;border-radius:14px;padding:14px;margin-bottom:12px}
    .room-head{display:flex;align-items:center;gap:13px;padding:18px 22px;border-bottom:1px solid #dfe9e7}
    .room-avatar{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#d9ece9;color:#0f766e;font-weight:700}
    .room-avatar.yellow{background:#fde6da;color:#9a4a1f}
    .room-body{flex:1;background:#f4f8f7;padding:22px;overflow:auto;min-height:410px}
    .date-pill{margin:0 auto 18px;background:#eaf1f0;color:#5d6d70;border-radius:999px;padding:7px 18px;width:max-content;font-size:13px}
    .room-bubble{width:fit-content;max-width:64%;border-radius:9px;padding:6px 9px;margin-bottom:7px;line-height:1.3;font-size:16px;overflow-wrap:anywhere}
    .room-bubble.other{background:#fff;border:1px solid #dfe9e7;border-bottom-left-radius:5px;color:#3d4c50}
    .room-bubble.me{background:#d9ece9;color:#1f2a2e;border:1px solid #a9d2cc;margin-left:auto;border-bottom-right-radius:5px}
    .room-bubble::after{content:"";display:block;clear:both}
    .room-time{display:inline-block;float:right;font-size:10px;opacity:.72;margin:2px 0 0 24px;text-align:right;white-space:nowrap;transform:translateY(-1px)}
    .room-reply{display:flex;gap:10px;align-items:center;border-top:1px solid #dfe9e7;padding:18px 22px;background:#fff}
    .room-reply input{border:1px solid #dfe9e7;border-radius:12px;height:46px;padding:0 15px;flex:1;font-size:16px;line-height:1.3}
    .room-reply input::placeholder{font-size:16px}
    .room-send{width:46px;height:46px;flex:0 0 46px;border-radius:12px;border:0;background:#0f766e;color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center}
    .room-reply .attach{font-size:20px;color:#5d6d70;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border:1px solid #dfe9e7;border-radius:12px;background:#fff}
    .room-main > .pending-attachment-preview{flex:none;margin:12px 22px 0;max-width:480px}
    .room-reminder{display:flex;align-items:center;gap:10px;padding:12px 22px;background:#fef3ec;border-top:1px solid #fde6da;border-bottom:1px solid #fde6da;color:#9a4a1f;font-size:14px;font-weight:600}
    .room-reminder-close{margin-left:auto;border:0;background:transparent;color:#9a4a1f;width:28px;height:28px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer}
    .room-reminder-close:hover{background:#fde6da}
    @media(max-width:1100px){.student-room-shell{margin:-24px -18px}.student-room-layout{grid-template-columns:1fr}.room-side{border-right:0;border-bottom:1px solid #dfe9e7}}
</style>
<div class="student-room-shell">
    <div class="student-room-layout">
        <div class="room-side">
            <div class="fw-bold mb-3" style="font-size:22px">Informasi Obrolan</div>
            <div class="room-info-card"><small class="text-muted">Guru BK</small><div class="fw-bold">{{ $room->nama_guru }}</div></div>
            <div class="room-info-card"><small class="text-muted">Jenis</small><div class="fw-bold">{{ $room->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }}</div></div>
            <div class="room-info-card">
                <small class="text-muted">Privasi</small>
                @if(session('auth_role') === 'siswa')
                    <form method="post" action="{{ route('chat.privacy.update', $room->id_obrolan) }}" class="mt-2">
                        @csrf
                        <select name="opsi_anonim" class="form-select" onchange="this.form.submit()">
                            <option value="1" {{ !empty($room->is_anonim) ? 'selected' : '' }}>Anonim</option>
                            <option value="0" {{ empty($room->is_anonim) ? 'selected' : '' }}>Open Identity</option>
                        </select>
                    </form>
                @else
                    <div class="fw-bold">{{ !empty($room->is_anonim) ? 'Anonim' : 'Open Identity' }}</div>
                @endif
            </div>
            <div class="room-info-card"><small class="text-muted">Status</small><div class="fw-bold">{{ $room->status_room }}</div></div>
            <a href="{{ route('chat.start', ['room' => $room->id_obrolan]) }}" class="btn btn-primary w-100 mt-3" style="background:#0f766e;border-color:#0f766e;border-radius:10px">Kembali ke Chat</a>
            <a href="{{ route('chat.history', ['opsi' => $room->opsi_chat ? 'ecurhat' : 'konseling', 'room' => $room->id_obrolan]) }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:10px">Lihat Riwayat</a>
        </div>
        <div class="room-main">
            <div class="room-head">
                <div class="room-avatar {{ $room->opsi_chat ? 'yellow' : '' }}">{{ $room->opsi_chat ? 'EC' : 'BK' }}</div>
                <div>
                    <div class="fw-bold" style="font-size:18px">{{ $room->nama_guru }}</div>
                    <div class="text-muted">{{ $room->opsi_chat ? 'E-Curhat' : 'Konseling Chat' }} • {{ $room->status_room }}</div>
                </div>
            </div>
            <div class="room-body">
                <?php
                    $tanggalPesanTerakhir = null;
                ?>
                @forelse($messages as $m)
                    <?php
                        $mine = $m->pengirim === 'Siswa';
                        $waktuPesan = \Carbon\Carbon::parse($m->dikirim_pada);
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
                    <div class="room-bubble {{ $mine ? 'me' : 'other' }}">
                        <div>{{ $m->isi_pesan }}</div>
                        @include('chat.partials.attachment', ['message' => $m])
                        <div class="room-time">{{ $waktuPesan->format('H:i') }} WIB</div>
                    </div>
                @empty
                    <p class="text-center text-muted">Belum ada pesan.</p>
                @endforelse
            </div>
            <div class="room-reminder">
                <i class="bi bi-clock-history"></i>
                <span>Pengingat: batas obrolan hanya sampai jam 21.00 WIB.</span>
                <button type="button" class="room-reminder-close" aria-label="Tutup pengingat" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
            </div>
            @if($room->status_room === 'Selesai')
                <div class="alert alert-warning m-3">Obrolan sudah diakhiri. Guru BK dan siswa tidak bisa mengirim pesan lagi.</div>
            @else
                <div id="chatAttachmentPreviewRoomSiswa" class="pending-attachment-preview"></div>
                <form method="post" action="{{ route('chat.send',$room->id_obrolan) }}" class="room-reply" enctype="multipart/form-data">
                    @csrf
                    <label class="form-check mb-0 d-none"><input type="checkbox" class="form-check-input" name="opsi_anonim" value="1" {{ !empty($room->is_anonim) ? 'checked' : '' }}></label>
                    <input name="isi_pesan" placeholder="Tulis balasan atau pilih lampiran...">
                    <label for="lampiranRoomChat" class="attach" title="Pilih Lampiran"><i class="bi bi-paperclip"></i></label>
                    <input id="lampiranRoomChat" name="lampiran" type="file" class="d-none" data-preview-target="chatAttachmentPreviewRoomSiswa">
                    <button class="room-send"><i class="bi bi-send"></i></button>
                </form>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
