{{-- Kartu buku digital. $b: DigitalBook, $owned: bool --}}
<article class="ds-card">
    <a href="{{ route('digital.show', $b) }}" class="ds-cover" tabindex="-1" aria-hidden="true">
        <span class="ds-tag ds-tag-ebook"><i class="fas fa-tablet-alt"></i> E-Book</span>
        @if ($b->discountPercent())
            <span class="ds-tag ds-tag-off">-{{ $b->discountPercent() }}%</span>
        @endif
        @if ($owned)
            <span class="ds-tag ds-tag-owned"><i class="fas fa-check"></i> Milik Anda</span>
        @endif
        <img src="{{ $b->cover_url }}" alt="Sampul {{ $b->title }}" width="300" height="400" loading="lazy" decoding="async">
    </a>
    <div class="ds-body">
        @if ($b->category)
            <div class="ds-cat">{{ $b->category->name }}</div>
        @endif
        <h2><a href="{{ route('digital.show', $b) }}">{{ $b->title }}</a></h2>
        <div class="ds-meta">{{ $b->author ? 'oleh ' . $b->author : '' }}{{ $b->author && $b->page_count ? ' · ' : '' }}{{ $b->page_count ? $b->page_count . ' hlm' : '' }}</div>
        @if ($b->is_downloadable)
            <span class="ds-access"><i class="fas fa-download"></i> Baca online + unduh PDF</span>
        @else
            <span class="ds-access online"><i class="fas fa-globe"></i> Baca online</span>
        @endif
        <div class="ds-price">
            @if ($b->isFree())
                <b class="free">Gratis</b>
            @else
                <b>{{ \App\Models\DigitalBook::rupiah($b->finalPrice()) }}</b>
                @if ($b->hasPromo())<s>{{ \App\Models\DigitalBook::rupiah($b->price) }}</s>@endif
            @endif
        </div>
        <div class="ds-actions">
            @if ($owned)
                <a href="{{ route('account.read', $b) }}" class="ds-btn ds-btn-success"><i class="fas fa-book-reader"></i> Baca</a>
            @else
                <form action="{{ route('digital.cart.add', $b) }}" method="POST">
                    @csrf
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="ds-btn ds-btn-primary"><i class="fas fa-bolt"></i> {{ $b->isFree() ? 'Ambil' : 'Beli' }}</button>
                </form>
                <form action="{{ route('digital.cart.add', $b) }}" method="POST">
                    @csrf
                    <button type="submit" class="ds-btn ds-btn-ghost {{ \App\Support\DigitalCart::has($b->id) ? 'in' : '' }}" title="{{ \App\Support\DigitalCart::has($b->id) ? 'Sudah di keranjang' : 'Tambah ke keranjang' }}" aria-label="Tambah ke keranjang">
                        <i class="fas {{ \App\Support\DigitalCart::has($b->id) ? 'fa-check' : 'fa-cart-plus' }}"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
