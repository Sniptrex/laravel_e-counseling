@extends('layouts.app')
@section('content')
<style>
    body, .main, .content { background:#f4f8f7 !important; }
    .chat-mock-card, .chat-sidebar-panel, .chat-main-panel, .chat-conversation { background:#fff !important; }
    .chat-conversation, .bubble-row, .bubble-row.me{background:transparent !important;}
    .bubble{background:#fff !important;}
    .bubble.me{background:#d9ece9 !important;border-color:#a9d2cc !important;color:#1f2a2e !important;}
    .attach-label{font-size:20px;color:#5d6d70;cursor:pointer;margin:0;display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border:1px solid #dfe9e7;border-radius:9px;background:#fff;}
    .attach-label:hover{background:#f4f8f7;color:#0f766e;}
    .chat-input-wrap .form-control{font-size:16px !important;line-height:1.3 !important;}
    .chat-input-wrap .form-control::placeholder{font-size:16px !important;}
    .chat-input-wrap .send-btn{width:46px;height:46px;flex:0 0 46px;font-size:20px;}
    .chat-input-area .pending-attachment-preview{margin:0 0 12px;max-width:520px;}
    .end-chat-btn{border:0;border-radius:10px;background:#ef4444;color:#fff;font-weight:700;padding:8px 14px;font-size:14px;display:inline-flex;align-items:center;gap:8px}
    .end-chat-btn:hover{background:#dc2626}

    .chat-mock-grid{
        height:calc(100vh - 255px) !important;
        min-height:565px !important;
        max-height:760px !important;
    }
    .chat-sidebar-panel{
        min-height:0 !important;
        overflow-y:auto !important;
        scrollbar-width:thin;
        scrollbar-color:#bccbc8 transparent;
    }
    .chat-sidebar-panel::-webkit-scrollbar{width:7px}
    .chat-sidebar-panel::-webkit-scrollbar-thumb{background:#bccbc8;border-radius:999px}
    .chat-sidebar-panel::-webkit-scrollbar-track{background:transparent}
    .chat-sidebar-date{width:fit-content;margin:10px 4px 8px;padding:5px 10px;border-radius:999px;background:#eaf1f0;color:#5d6d70;font-size:13px;font-weight:700;line-height:1.2}
    .chat-search-wrap{position:relative;margin:10px 12px 12px}
    .chat-search-wrap .bi-search{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#8a9b9b;font-size:15px;pointer-events:none}
    .chat-room-search{width:100%;height:42px;padding:9px 38px 9px 38px;border:1px solid #dfe9e7;border-radius:10px;background:#fff;color:#1f2a2e;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s}
    .chat-room-search:focus{border-color:#0f766e;box-shadow:0 0 0 3px rgba(15,118,110,.12)}
    .chat-room-search::placeholder{color:#8a9b9b}
    .chat-search-clear{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:28px;height:28px;border:0;border-radius:50%;background:transparent;color:#5d6d70;display:none;align-items:center;justify-content:center}
    .chat-search-clear:hover{background:#eaf1f0;color:#1f2a2e}
    .chat-search-empty{display:none;padding:24px 14px;text-align:center;color:#5d6d70;font-size:14px}
    .chat-main-panel{min-height:0 !important;overflow:hidden !important}
    .chat-conversation{min-height:0 !important;overflow-y:auto !important}

    .chat-main-header{
        display:flex !important;
        align-items:center !important;
        justify-content:space-between !important;
        gap:12px !important;
        padding:16px 20px !important;
        overflow:visible !important;
    }
    .chat-user-info{
        display:flex !important;
        align-items:center !important;
        gap:12px !important;
        min-width:0 !important;
        flex:1 !important;
    }
    .chat-user-info .chat-avatar{
        width:52px !important;
        height:52px !important;
        min-width:52px !important;
        flex-shrink:0 !important;
    }
    .chat-student-info{
        min-width:0 !important;
        display:flex !important;
        flex-direction:column !important;
        gap:1px !important;
        white-space:nowrap !important;
        overflow:hidden !important;
    }
    .chat-student-info .student-name{
        font-size:18px !important;
        font-weight:700 !important;
        line-height:1.15 !important;
        color:#1f2a2e !important;
        max-width:210px !important;
        white-space:nowrap !important;
        overflow:hidden !important;
        text-overflow:ellipsis !important;
    }
    .chat-student-info .student-meta{
        font-size:14px !important;
        color:#5d6d70 !important;
        line-height:1.2 !important;
        white-space:nowrap !important;
    }
    .chat-student-info .student-meta .dot{
        color:#0f766e !important;
        font-size:17px !important;
        margin-right:4px !important;
    }
    .chat-student-info .student-meta .dot.offline{color:#8a9b9b !important}
    .chat-main-header > .d-flex{
        flex-shrink:0 !important;
        gap:7px !important;
        white-space:nowrap !important;
    }
    .chat-main-header .topic-badge{
        padding:7px 11px !important;
        min-width:auto !important;
        max-width:160px !important;
        font-size:14px !important;
        line-height:1.15 !important;
        white-space:nowrap !important;
    }
    .chat-main-header .end-chat-btn{
        min-width:116px !important;
        max-width:none !important;
        padding:8px 9px !important;
        line-height:1.15 !important;
        justify-content:center !important;
        gap:5px !important;
        white-space:nowrap !important;
        text-align:center !important;
    }

    @media(max-width:1100px){
        .chat-mock-grid{height:auto !important;max-height:none !important}
        .chat-sidebar-panel{max-height:520px !important;border-right:0 !important;border-bottom:1px solid #dfe9e7}
        .chat-main-panel{min-height:620px !important}
    }

</style>
<div class="respon-clean-page">
<div class="title">Respon Obrolan</div>
<p class="subtitle">Kelola dan balas pesan konseling siswa secara langsung.</p>

<div class="respon-tabs">
    <a href="{{ route('guru.respon.konseling') }}" class="respon-tab {{ $jenis === 'konseling' ? 'active' : '' }}">Konseling Chat</a>
    <a href="{{ route('guru.respon.ecurhat') }}" class="respon-tab {{ $jenis === 'ecurhat' ? 'active' : '' }}">E-Curhat</a>
</div>

<div class="chat-mock-card">
    <div class="chat-mock-grid">
        <div class="chat-sidebar-panel">
            <div class="chat-side-title">Daftar Obrolan</div>
            <div class="chat-search-wrap">
                <i class="bi bi-search"></i>
                <input id="guruChatSearch" type="search" class="chat-room-search" placeholder="Cari obrolan..." autocomplete="off" aria-label="Cari obrolan">
                <button id="guruChatSearchClear" class="chat-search-clear" type="button" title="Hapus pencarian" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
            </div>
            <div id="guruChatSearchEmpty" class="chat-search-empty">
                <i class="bi bi-chat-square-text d-block mb-2" style="font-size:24px"></i>
                Obrolan tidak ditemukan.
            </div>

            <?php
                $groupedRooms = $rooms->groupBy(function ($room) {
                    return \Carbon\Carbon::parse($room->last_time ?: $room->dibuat_pada)->toDateString();
                });
                $roomIndex = 0;
            ?>
            @forelse($groupedRooms as $tanggalRoom => $daftarRoom)
                <?php
                    $tanggalGrup = \Carbon\Carbon::parse($tanggalRoom);
                    if ($tanggalGrup->isToday()) {
                        $labelTanggal = 'Hari ini • '.$tanggalGrup->translatedFormat('d F Y');
                    } elseif ($tanggalGrup->isYesterday()) {
                        $labelTanggal = 'Kemarin • '.$tanggalGrup->translatedFormat('d F Y');
                    } else {
                        $labelTanggal = $tanggalGrup->translatedFormat('l • d F Y');
                    }
                ?>
                <div class="chat-sidebar-date" data-chat-date>{{ $labelTanggal }}</div>

                @foreach($daftarRoom as $room)
                    <?php
                        $initials = collect(explode(' ', trim((!empty($room->is_anonim) ? 'Anonim' : $room->nama_siswa))))->filter()->map(fn($x) => mb_substr($x,0,1))->take(2)->implode('');
                        $routeName = $jenis === 'ecurhat' ? 'guru.respon.ecurhat' : 'guru.respon.konseling';
                        $avatarIndex = $roomIndex++;
                    ?>
                    <a href="{{ route($routeName, $room->id_obrolan) }}"
                       class="chat-contact {{ $activeRoom && $activeRoom->id_obrolan === $room->id_obrolan ? 'active' : '' }}"
                       data-chat-contact
                       data-search="{{ Illuminate\Support\Str::lower(implode(' ', [!empty($room->is_anonim) ? 'Anonim' : $room->nama_siswa, !empty($room->is_anonim) ? '' : ($room->kelas ?? ''), $room->last_message ?? '', $room->last_attachment_name ?? '', $labelTanggal])) }}">
                        <div class="chat-avatar alt{{ $avatarIndex % 4 }}">{{ strtoupper($initials ?: 'S') }}</div>
                        <div class="chat-contact-body">
                            <div class="chat-contact-name">{{ (!empty($room->is_anonim) ? 'Anonim' : $room->nama_siswa) }}</div>
                            <div class="chat-contact-snippet">{{ \Illuminate\Support\Str::limit($room->last_message ?: ($room->last_attachment_name ? 'Lampiran: '.$room->last_attachment_name : 'Belum ada pesan.'), 30) }}</div>
                        </div>
                        <div class="text-end">
                            <div class="chat-time">{{ $room->last_time ? \Carbon\Carbon::parse($room->last_time)->format('H.i') : '-' }}</div>
                            @if($room->unread_count > 0)
                                <span class="unread-pill">{{ $room->unread_count }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            @empty
                <div class="text-center text-muted p-4">
                    Belum ada obrolan dari siswa.
                    <br>
                    Obrolan akan muncul setelah siswa mengirim pesan terlebih dahulu.
                </div>
            @endforelse
        </div>

        <div class="chat-main-panel">
            @if($activeRoom)
                <div class="chat-main-header">
                    <div class="chat-user-info">
                        <button type="button" class="chat-list-toggle" data-chat-list-toggle title="Daftar Obrolan" aria-label="Daftar Obrolan"><i class="bi bi-list-ul"></i></button>
                        @php($activeInitials = collect(explode(' ', trim((!empty($activeRoom->is_anonim) ? 'Anonim' : $activeRoom->nama_siswa))))->filter()->map(fn($x) => mb_substr($x,0,1))->take(2)->implode(''))
                        <div class="chat-avatar">{{ strtoupper($activeInitials ?: 'S') }}</div>
                        <div class="chat-student-info">
                            <div class="student-name">{{ (!empty($activeRoom->is_anonim) ? 'Anonim' : $activeRoom->nama_siswa) }}</div>
                            <div class="student-meta">
                                @if(!empty($activeRoom->is_anonim))
                                    {{-- Status online bisa membocorkan identitas siswa anonim. --}}
                                    <span>Identitas disembunyikan</span>
                                @else
                                    @php($kehadiran = \App\Support\Kehadiran::status('siswa', $activeRoom->id_siswa))
                                    <span class="dot {{ $kehadiran['online'] ? '' : 'offline' }}">●</span>{{ $kehadiran['label'] }}
                                    <span> • Kelas {{ $activeRoom->kelas }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="topic-badge">{{ $jenis === 'ecurhat' ? 'E-Curhat' : 'Konseling Chat' }}</div>
                        <div class="topic-badge">Privasi: {{ !empty($activeRoom->is_anonim) ? 'Anonim' : 'Open ID' }}</div>
                        @if($activeRoom->status_room !== 'Selesai')
                            <form method="post" action="{{ route('guru.respon.akhiri', $activeRoom->id_obrolan) }}" onsubmit="return confirm('Akhiri obrolan ini?')">
                                @csrf
                                <button class="end-chat-btn" type="submit"><i class="bi bi-x-circle"></i><span>Akhiri Obrolan</span></button>
                            </form>
                        @else
                            <span class="badge text-bg-secondary">Obrolan Selesai</span>
                        @endif
                    </div>
                </div>

                <div class="chat-conversation">
                    @php($tanggalPesanTerakhir = null)
                    @forelse($messages as $m)
                        <?php
                            $mine = $m->pengirim === 'Guru';
                            $waktuPesan = \Carbon\Carbon::parse($m->dikirim_pada);
                            $gantiHari = $tanggalPesanTerakhir !== $waktuPesan->toDateString();
                            $tanggalPesanTerakhir = $waktuPesan->toDateString();
                        ?>
                        @if($gantiHari)
                            <div class="day-divider">{{ $waktuPesan->isToday() ? 'Hari ini' : ($waktuPesan->isYesterday() ? 'Kemarin' : $waktuPesan->translatedFormat('l, d F Y')) }}</div>
                        @endif
                        <div class="bubble-row {{ $mine ? 'me' : '' }}">
                            @if(!$mine)
                                @php($msgInitials = collect(explode(' ', trim((!empty($activeRoom->is_anonim) ? 'Anonim' : $activeRoom->nama_siswa))))->filter()->map(fn($x) => mb_substr($x,0,1))->take(2)->implode(''))
                                <div class="chat-avatar" style="width:34px;height:34px;font-size:12px">{{ strtoupper($msgInitials ?: 'S') }}</div>
                            @endif
                            <div class="bubble {{ $mine ? 'me' : '' }}">
                                {{ $m->isi_pesan }}
                                @include('chat.partials.attachment', ['message' => $m])
                                <span class="bubble-time">
                                    {{ \Carbon\Carbon::parse($m->dikirim_pada)->format('H.i') }}
                                    @if($mine)
                                        <i class="bi bi-check2-all"></i>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted">Belum ada pesan.</div>
                    @endforelse
                </div>

                <div class="chat-input-area">
                    @if($activeRoom->status_room === 'Selesai')
                        <div class="alert alert-warning mb-0">
                            Obrolan sudah diakhiri. Guru BK dan siswa tidak bisa mengirim pesan lagi.
                        </div>
                    @else
                        <form method="post" action="{{ route('chat.send',$activeRoom->id_obrolan) }}" enctype="multipart/form-data">
                            @csrf
                            <div id="chatAttachmentPreviewGuru" class="pending-attachment-preview"></div>
                            <div class="chat-input-wrap">
                                <input name="isi_pesan" class="form-control" placeholder="Tulis balasan atau pilih lampiran...">
                                <label for="lampiranGuruChat" class="attach-label" title="Pilih Lampiran"><i class="bi bi-paperclip"></i></label>
                                <input id="lampiranGuruChat" type="file" name="lampiran" class="d-none" data-preview-target="chatAttachmentPreviewGuru">
                                <button class="send-btn" title="Kirim">
                                    <i class="bi bi-send"></i>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @else
                <div class="empty-chat-state">
                    <div>
                        <i class="bi bi-chat-dots" style="font-size:46px"></i>
                        <div class="fw-bold mt-3">Belum ada pesan siswa</div>
                        <div>Daftar obrolan hanya muncul ketika siswa sudah mengechat terlebih dahulu.</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('guruChatSearch');
    const clearButton = document.getElementById('guruChatSearchClear');
    const emptyState = document.getElementById('guruChatSearchEmpty');
    if (!input) return;

    const contacts = Array.from(document.querySelectorAll('[data-chat-contact]'));
    const dateHeadings = Array.from(document.querySelectorAll('[data-chat-date]'));

    function filterChats() {
        const keyword = input.value.trim().toLocaleLowerCase('id-ID');
        let visibleCount = 0;

        contacts.forEach(function (contact) {
            const matches = !keyword || (contact.dataset.search || '').toLocaleLowerCase('id-ID').includes(keyword);
            contact.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
        });

        dateHeadings.forEach(function (heading) {
            let sibling = heading.nextElementSibling;
            let hasVisibleContact = false;
            while (sibling && !sibling.matches('[data-chat-date]')) {
                if (sibling.matches('[data-chat-contact]') && sibling.style.display !== 'none') {
                    hasVisibleContact = true;
                    break;
                }
                sibling = sibling.nextElementSibling;
            }
            heading.style.display = hasVisibleContact ? '' : 'none';
        });

        clearButton.style.display = keyword ? 'inline-flex' : 'none';
        emptyState.style.display = keyword && visibleCount === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', filterChats);
    clearButton.addEventListener('click', function () {
        input.value = '';
        filterChats();
        input.focus();
    });
});
</script>
@endsection
