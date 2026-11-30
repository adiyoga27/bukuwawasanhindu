<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#14182a">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $book->title }} · Baca Buku</title>
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bar: 56px; --bg: #1b1f2e; --ink: #e8eaf2; --muted: #9aa1b8; --acc: #ffd166; }
        * { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; background: var(--bg); color: var(--ink); font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; overscroll-behavior: none; }
        body.light { --bg: #eceef4; --ink: #1f2433; --muted: #6b7280; }
        .bar { position: fixed; z-index: 10; top: 0; left: 0; right: 0; height: calc(var(--bar) + env(safe-area-inset-top)); padding: env(safe-area-inset-top) .5rem 0; display: flex; align-items: center; gap: .35rem; background: rgba(20, 24, 42, .92); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); color: #fff; transition: transform .25s; }
        .bar.hide { transform: translateY(-100%); }
        .bar a, .bar button { flex: 0 0 auto; width: 40px; height: 40px; border-radius: 10px; border: none; background: transparent; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem; cursor: pointer; text-decoration: none; }
        .bar a:hover, .bar button:hover { background: rgba(255, 255, 255, .1); }
        .title { flex: 1; min-width: 0; font-size: .92rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding: 0 .3rem; }
        .title small { display: block; font-weight: 400; font-size: .72rem; color: #aab0c6; }
        .pager { display: flex; align-items: center; gap: .3rem; font-size: .85rem; color: #cfd3e2; flex: 0 0 auto; }
        .pager input { width: 52px; height: 32px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, .2); background: rgba(255, 255, 255, .08); color: #fff; text-align: center; font-size: .85rem; -moz-appearance: textfield; }
        .pager input::-webkit-outer-spin-button, .pager input::-webkit-inner-spin-button { -webkit-appearance: none; }
        .zoom { display: none; align-items: center; gap: .1rem; }
        .zoom span { font-size: .78rem; color: #cfd3e2; min-width: 42px; text-align: center; }
        @media (min-width: 640px) { .zoom { display: flex; } .bar { padding-left: 1rem; padding-right: 1rem; } }
        .dl { background: var(--acc) !important; color: #14182a !important; width: auto !important; padding: 0 .8rem; font-size: .85rem !important; font-weight: 600; gap: .4rem; }
        @media (max-width: 480px) { .dl span { display: none; } .dl { width: 40px !important; padding: 0; } }

        #viewer { padding: calc(var(--bar) + env(safe-area-inset-top) + 12px) 8px calc(70px + env(safe-area-inset-bottom)); display: flex; flex-direction: column; align-items: center; gap: 12px; min-height: 100%; }
        .pg { position: relative; background: #fff; box-shadow: 0 4px 18px rgba(0, 0, 0, .3); max-width: none; flex: 0 0 auto; }
        .pg canvas { display: block; width: 100%; height: 100%; }
        .pg .num { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); color: #b8bdcc; font-size: .9rem; }
        body.night .pg canvas { filter: invert(.88) hue-rotate(180deg); }
        body.night .pg { background: #222; }

        .fab { position: fixed; z-index: 10; right: 14px; bottom: calc(14px + env(safe-area-inset-bottom)); display: flex; gap: .5rem; }
        .fab button { width: 46px; height: 46px; border-radius: 50%; border: none; background: rgba(20, 24, 42, .9); color: #fff; box-shadow: 0 6px 18px rgba(0, 0, 0, .35); font-size: 1rem; cursor: pointer; }
        @media (min-width: 640px) { .fab .m { display: none; } }
        .progress { position: fixed; z-index: 11; left: 0; top: calc(var(--bar) + env(safe-area-inset-top)); height: 3px; background: var(--acc); width: 0; transition: width .2s; }
        .bar.hide + .progress { top: 0; }

        .state { position: fixed; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; text-align: center; padding: 2rem; color: var(--muted); }
        .spin { width: 42px; height: 42px; border-radius: 50%; border: 3px solid rgba(255, 255, 255, .15); border-top-color: var(--acc); animation: s 1s linear infinite; }
        @keyframes s { to { transform: rotate(360deg); } }
        .state a { color: var(--acc); }
        .toast { position: fixed; z-index: 12; left: 50%; bottom: calc(80px + env(safe-area-inset-bottom)); transform: translateX(-50%); background: rgba(20, 24, 42, .95); color: #fff; padding: .6rem 1rem; border-radius: 10px; font-size: .85rem; opacity: 0; transition: opacity .3s; pointer-events: none; }
        .toast.show { opacity: 1; }
        @if (!$book->is_downloadable)
            .pg, .pg canvas { -webkit-user-select: none; user-select: none; -webkit-touch-callout: none; }
            @media print { body * { display: none !important; } body::after { content: 'Buku ini tidak dapat dicetak.'; display: block !important; } }
        @endif
    </style>
</head>

<body>
    <header class="bar" id="bar">
        <a href="{{ route('account.library') }}" aria-label="Kembali ke koleksi" title="Kembali"><i class="fas fa-arrow-left"></i></a>
        <div class="title">{{ $book->title }}<small>{{ $book->author ?: 'Buku Wawasan Hindu' }}</small></div>
        <div class="zoom">
            <button type="button" id="zOut" aria-label="Perkecil" title="Perkecil"><i class="fas fa-search-minus"></i></button>
            <span id="zVal">100%</span>
            <button type="button" id="zIn" aria-label="Perbesar" title="Perbesar"><i class="fas fa-search-plus"></i></button>
            <button type="button" id="zFit" aria-label="Pas lebar layar" title="Pas lebar layar"><i class="fas fa-arrows-alt-h"></i></button>
        </div>
        <div class="pager"><input type="number" id="pgIn" min="1" value="1" aria-label="Nomor halaman"> <span>/ <b id="pgTotal">–</b></span></div>
        <button type="button" id="night" aria-label="Mode malam" title="Mode malam"><i class="fas fa-moon"></i></button>
        <button type="button" id="fs" aria-label="Layar penuh" title="Layar penuh"><i class="fas fa-expand"></i></button>
        @if ($book->is_downloadable)
            <a href="{{ route('account.download', $book) }}" class="dl" title="Unduh PDF"><i class="fas fa-download"></i><span>Unduh</span></a>
        @endif
    </header>
    <div class="progress" id="prog"></div>

    <div class="state" id="state"><div class="spin"></div><div>Membuka buku…</div></div>
    <main id="viewer" aria-label="Halaman buku"></main>

    <div class="fab">
        <button type="button" class="m" id="mOut" aria-label="Perkecil"><i class="fas fa-minus"></i></button>
        <button type="button" class="m" id="mIn" aria-label="Perbesar"><i class="fas fa-plus"></i></button>
        <button type="button" id="toTop" aria-label="Ke halaman pertama"><i class="fas fa-angle-double-up"></i></button>
    </div>
    <div class="toast" id="toast"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        (function () {
            var FILE = @json(route('account.read.file', $book));
            var SAVE = @json(route('account.read.progress', $book));
            var CSRF = @json(csrf_token());
            var START = {{ (int) $lastPage }};
            var LOCKED = {{ $book->is_downloadable ? 'false' : 'true' }};
            var KEY = 'bwh-reader';

            var viewer = document.getElementById('viewer'), state = document.getElementById('state');
            var pgIn = document.getElementById('pgIn'), pgTotal = document.getElementById('pgTotal');
            var bar = document.getElementById('bar'), prog = document.getElementById('prog'), toastEl = document.getElementById('toast');
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var doc = null, total = 0, base = null, sizes = {}, pages = [], rendered = {}, zoom = 1, fitScale = 1, current = 1;
            var prefs = {}; try { prefs = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) {}
            if (prefs.night) document.body.classList.add('night');

            function toast(t) { toastEl.textContent = t; toastEl.classList.add('show'); clearTimeout(toast.t); toast.t = setTimeout(function () { toastEl.classList.remove('show'); }, 1600); }
            function fail(msg) { state.innerHTML = '<i class="fas fa-exclamation-triangle" style="font-size:2rem;color:#ffd166"></i><div>' + msg + '</div><a href="' + @json(route('account.library')) + '">Kembali ke koleksi</a>'; state.style.display = 'flex'; }

            if (!window.pdfjsLib) { fail('Penampil buku gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.'); return; }
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

            pdfjsLib.getDocument({ url: FILE, httpHeaders: { 'X-Reader': '1' }, withCredentials: true, disableAutoFetch: true, rangeChunkSize: 262144 }).promise
                .then(function (d) {
                    doc = d; total = d.numPages; pgTotal.textContent = total; pgIn.max = total;
                    return d.getPage(1);
                })
                .then(function (p1) {
                    var vp = p1.getViewport({ scale: 1 });
                    base = { w: vp.width, h: vp.height };
                    sizes[1] = base;
                    computeFit();
                    zoom = prefs.zoom && prefs.zoom > 0.3 && prefs.zoom < 4 ? prefs.zoom : 1;
                    build();
                    state.style.display = 'none';
                    var start = Math.min(Math.max(1, START), total);
                    if (start > 1) { goTo(start, true); toast('Melanjutkan dari halaman ' + start); }
                    update();
                })
                .catch(function (e) { console.error(e); fail('Buku tidak bisa dibuka. Coba muat ulang halaman, atau hubungi admin bila masalah berlanjut.'); });

            function computeFit() { fitScale = Math.min((window.innerWidth - 16) / base.w, 1.6); }
            function scale() { return fitScale * zoom; }
            function sizeOf(n) { var s = sizes[n] || base, k = scale(); return { w: Math.floor(s.w * k), h: Math.floor(s.h * k) }; }

            function build() {
                var frag = document.createDocumentFragment();
                for (var i = 1; i <= total; i++) {
                    var el = document.createElement('div');
                    el.className = 'pg'; el.dataset.n = i;
                    el.innerHTML = '<span class="num">' + i + '</span>';
                    pages[i] = el; frag.appendChild(el);
                }
                viewer.appendChild(frag);
                layout();
            }

            function layout() {
                for (var i = 1; i <= total; i++) { var s = sizeOf(i); pages[i].style.width = s.w + 'px'; pages[i].style.height = s.h + 'px'; }
                document.getElementById('zVal').textContent = Math.round(zoom * 100) + '%';
            }

            function render(n) {
                if (n < 1 || n > total) return;
                var k = scale();
                if (rendered[n] === k) return;
                rendered[n] = k;
                doc.getPage(n).then(function (page) {
                    if (rendered[n] !== k) return;
                    var vp1 = page.getViewport({ scale: 1 });
                    if (!sizes[n] || sizes[n].w !== vp1.width) { sizes[n] = { w: vp1.width, h: vp1.height }; var s = sizeOf(n); pages[n].style.width = s.w + 'px'; pages[n].style.height = s.h + 'px'; }
                    var vp = page.getViewport({ scale: k * dpr });
                    var c = document.createElement('canvas');
                    c.width = Math.floor(vp.width); c.height = Math.floor(vp.height);
                    if (LOCKED) c.addEventListener('contextmenu', function (e) { e.preventDefault(); });
                    return page.render({ canvasContext: c.getContext('2d', { alpha: false }), viewport: vp }).promise.then(function () {
                        if (rendered[n] !== k) return;
                        pages[n].innerHTML = ''; pages[n].appendChild(c);
                    });
                }).catch(function () { delete rendered[n]; });
            }

            function unrender(n) { if (rendered[n] !== undefined) { delete rendered[n]; pages[n].innerHTML = '<span class="num">' + n + '</span>'; } }

            function visiblePage() {
                var mid = window.scrollY + window.innerHeight / 3, lo = 1, hi = total;
                while (lo < hi) { var m = Math.ceil((lo + hi) / 2); if (pages[m].offsetTop <= mid) lo = m; else hi = m - 1; }
                return lo;
            }

            function update() {
                if (!total) return;
                var p = visiblePage();
                for (var i = p - 1; i <= p + 2; i++) render(i);
                for (var j in rendered) if (Math.abs(j - p) > 5) unrender(+j);
                if (p !== current) { current = p; saveSoon(); }
                if (document.activeElement !== pgIn) pgIn.value = p;
                prog.style.width = (total > 1 ? (p - 1) / (total - 1) * 100 : 100) + '%';
            }

            function goTo(n, instant) {
                n = Math.min(Math.max(1, n | 0), total);
                window.scrollTo({ top: pages[n].offsetTop - (parseInt(getComputedStyle(viewer).paddingTop, 10) || 0) + 4, behavior: instant ? 'auto' : 'smooth' });
            }

            var saveTimer;
            function saveSoon() {
                clearTimeout(saveTimer);
                saveTimer = setTimeout(function () {
                    var body = new FormData(); body.append('page', current); body.append('_token', CSRF);
                    fetch(SAVE, { method: 'POST', body: body, credentials: 'same-origin', keepalive: true }).catch(function () {});
                }, 1500);
            }

            function setZoom(z) {
                var anchor = current;
                zoom = Math.min(Math.max(z, 0.4), 3.5);
                prefs.zoom = zoom; try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch (e) {}
                rendered = {};
                layout();
                goTo(anchor, true);
                update();
            }

            // Scroll: tandai halaman, sembunyikan bar saat membaca ke bawah
            var ticking = false, lastY = 0;
            window.addEventListener('scroll', function () {
                var y = window.scrollY;
                bar.classList.toggle('hide', y > lastY + 4 && y > 120);
                if (y < lastY - 4) bar.classList.remove('hide');
                lastY = y;
                if (!ticking) { ticking = true; requestAnimationFrame(function () { ticking = false; update(); }); }
            }, { passive: true });
            viewer.addEventListener('click', function () { bar.classList.toggle('hide'); });

            var rz;
            window.addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(function () { if (!base) return; var a = current; computeFit(); rendered = {}; layout(); goTo(a, true); update(); }, 200); });

            pgIn.addEventListener('change', function () { goTo(+pgIn.value); });
            pgIn.addEventListener('keydown', function (e) { if (e.key === 'Enter') { pgIn.blur(); goTo(+pgIn.value); } });
            document.getElementById('zIn').onclick = document.getElementById('mIn').onclick = function () { setZoom(zoom + 0.2); };
            document.getElementById('zOut').onclick = document.getElementById('mOut').onclick = function () { setZoom(zoom - 0.2); };
            document.getElementById('zFit').onclick = function () { setZoom(1); };
            document.getElementById('toTop').onclick = function () { goTo(1); };
            document.getElementById('night').onclick = function () {
                prefs.night = document.body.classList.toggle('night');
                try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch (e) {}
                toast(prefs.night ? 'Mode malam aktif' : 'Mode malam nonaktif');
            };
            document.getElementById('fs').onclick = function () {
                var d = document, el = d.documentElement;
                if (d.fullscreenElement || d.webkitFullscreenElement) (d.exitFullscreen || d.webkitExitFullscreen).call(d);
                else if (el.requestFullscreen || el.webkitRequestFullscreen) (el.requestFullscreen || el.webkitRequestFullscreen).call(el);
                else toast('Layar penuh tidak didukung di perangkat ini');
            };

            document.addEventListener('keydown', function (e) {
                if (e.target === pgIn) return;
                if (LOCKED && (e.ctrlKey || e.metaKey) && ['s', 'p'].indexOf(e.key.toLowerCase()) > -1) { e.preventDefault(); toast('Buku ini khusus dibaca online'); return; }
                if (e.key === 'ArrowRight' || e.key === 'PageDown') { e.preventDefault(); goTo(current + 1); }
                if (e.key === 'ArrowLeft' || e.key === 'PageUp') { e.preventDefault(); goTo(current - 1); }
            });
            window.addEventListener('pagehide', function () { clearTimeout(saveTimer); if (navigator.sendBeacon && current) { var f = new FormData(); f.append('page', current); f.append('_token', CSRF); navigator.sendBeacon(SAVE, f); } });
        })();
    </script>
</body>

</html>
