@foreach (['success' => 'fa-check-circle', 'error' => 'fa-exclamation-circle', 'info' => 'fa-info-circle'] as $type => $icon)
    @if (session($type))
        <div class="ds-flash {{ $type }}" role="status" data-flash>
            <i class="fas {{ $icon }}"></i>
            <span>{{ session($type) }}</span>
            <button type="button" aria-label="Tutup" onclick="this.parentNode.remove()">&times;</button>
        </div>
    @endif
@endforeach
<script>setTimeout(function () { document.querySelectorAll('[data-flash]').forEach(function (el) { el.style.transition = 'opacity .4s'; el.style.opacity = 0; setTimeout(function () { el.remove(); }, 400); }); }, 5000);</script>
