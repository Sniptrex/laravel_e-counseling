@if ($paginator->total() >= $paginator->perPage())
<style>
    .custom-pagination-wrap{display:flex;justify-content:center;align-items:center;margin-top:20px}
    .custom-pagination{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
    .custom-page-link{min-width:46px;height:42px;padding:0 14px;border:1px solid #e5e7eb;border-radius:8px;background:#fff;color:#475467;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;font-weight:700;box-shadow:0 1px 2px rgba(15,23,42,.04)}
    .custom-page-link:hover{background:#f8fafc;color:#1d4ed8}
    .custom-page-link.active{background:#2716d4;color:#fff;border-color:#2716d4}
    .custom-page-link.disabled{color:#cbd5e1;background:#fff;pointer-events:none}
    .custom-page-link i{font-size:19px}
</style>
<nav class="custom-pagination-wrap" role="navigation" aria-label="Pagination Navigation">
    <div class="custom-pagination">
        @if ($paginator->onFirstPage())
            <span class="custom-page-link disabled"><i class="bi bi-chevron-left"></i></span>
        @else
            <a class="custom-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="custom-page-link disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="custom-page-link active">{{ $page }}</span>
                    @else
                        <a class="custom-page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="custom-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i></a>
        @else
            <span class="custom-page-link disabled"><i class="bi bi-chevron-right"></i></span>
        @endif
    </div>

    {{-- Versi ponsel: selalu satu baris, paling banyak lima nomor/elipsis. --}}
    @php
        $hal = $paginator->currentPage();
        $akhir = $paginator->lastPage();
        $ringkas = match (true) {
            $akhir <= 5 => range(1, $akhir),
            $hal <= 3 => [1, 2, 3, null, $akhir],
            $hal >= $akhir - 2 => [1, null, $akhir - 2, $akhir - 1, $akhir],
            default => [1, null, $hal, null, $akhir],
        };
    @endphp
    <div class="custom-pagination custom-pagination-compact">
        @if ($paginator->onFirstPage())
            <span class="custom-page-link disabled"><i class="bi bi-chevron-left"></i></span>
        @else
            <a class="custom-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></a>
        @endif
        @foreach ($ringkas as $nomor)
            @if ($nomor === null)
                <span class="custom-page-gap">&hellip;</span>
            @elseif ($nomor === $hal)
                <span class="custom-page-link active" aria-current="page">{{ $nomor }}</span>
            @else
                <a class="custom-page-link" href="{{ $paginator->url($nomor) }}">{{ $nomor }}</a>
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="custom-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right"></i></a>
        @else
            <span class="custom-page-link disabled"><i class="bi bi-chevron-right"></i></span>
        @endif
    </div>
</nav>
@endif
