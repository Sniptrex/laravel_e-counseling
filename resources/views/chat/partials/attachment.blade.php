@if(!empty($message->lampiran))
    <?php
        $extension = strtolower(pathinfo($message->lampiran_nama ?: $message->lampiran, PATHINFO_EXTENSION));
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    ?>
    <div class="mt-2">
        @if($isImage)
            <a href="{{ \App\Support\Lampiran::url($message->lampiran) }}" target="_blank" rel="noopener" title="Buka lampiran">
                <img src="{{ \App\Support\Lampiran::url($message->lampiran) }}" alt="{{ $message->lampiran_nama ?: 'Lampiran gambar' }}" style="display:block;max-width:240px;max-height:180px;border-radius:10px;border:1px solid rgba(148,163,184,.45);object-fit:cover">
            </a>
        @else
            <a href="{{ \App\Support\Lampiran::url($message->lampiran) }}" target="_blank" rel="noopener" download="{{ $message->lampiran_nama }}" class="btn btn-sm btn-light border text-start">
                <i class="bi bi-paperclip me-1"></i>{{ \Illuminate\Support\Str::limit($message->lampiran_nama ?: basename($message->lampiran), 32) }}
            </a>
        @endif
    </div>
@endif
