{{-- Satu buku di "Buku Saya". $b: DigitalBook (dengan pivot) --}}
@php
    $last = (int) ($b->pivot->last_page ?? 0);
    $pct = $b->page_count && $last ? min(100, round($last / $b->page_count * 100)) : 0;
@endphp
<article class="u-bookrow">
    <a href="{{ route('account.read', $b) }}" class="u-bookrow-cover" aria-label="Baca {{ $b->title }}">
        <img src="{{ $b->cover_url }}" alt="" loading="lazy" decoding="async">
    </a>
    <div>
        <h3>{{ $b->title }}</h3>
        @if ($b->author)<div class="u-bookrow-meta">{{ $b->author }}</div>@endif
        <div class="u-bookrow-meta">
            @if ($last > 1)
                <i class="fas fa-bookmark" style="color:#15803d"></i> Sampai halaman {{ $last }}{{ $b->page_count ? ' dari ' . $b->page_count : '' }}
            @else
                <i class="far fa-bookmark"></i> Belum dibaca
            @endif
        </div>
        @if ($pct)<div class="u-progress" aria-hidden="true"><span style="width:{{ $pct }}%"></span></div>@endif
    </div>
    <div class="u-bookrow-actions">
        <a href="{{ route('account.read', $b) }}" class="u-btn u-btn-green"><i class="fas fa-book-open"></i> {{ $last > 1 ? 'Lanjut Baca' : 'Baca' }}</a>
        @if ($b->is_downloadable)
            <a href="{{ route('account.download', $b) }}" class="u-btn u-btn-outline" aria-label="Simpan file PDF {{ $b->title }}"><i class="fas fa-download"></i> Simpan</a>
        @endif
    </div>
</article>
