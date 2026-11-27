/**
 * SEO Analyzer ala Yoast untuk admin Buku Wawasan Hindu.
 * Vanilla JS, tanpa dependency. Panel di-render oleh resources/views/partials/seo-panel.blade.php
 *
 * Setiap elemen .seo-panel dibaca konfigurasinya dari data-attribute dan
 * dianalisis ulang otomatis setiap kali input / isi editor (TinyMCE) berubah.
 */
(function () {
    'use strict';

    var RATING = { good: 9, ok: 6, bad: 3 };
    var LABEL = { good: 'Baik', ok: 'Cukup', bad: 'Perlu diperbaiki', none: 'Belum dianalisis' };

    // ---------- Helpers ----------
    function normalize(str) {
        return (str || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function slugify(str) {
        return normalize(str).replace(/[^a-z0-9\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    }

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function escapeHtml(str) {
        return (str || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function keywordRegex(keyword, flags) {
        // cocokkan frase utuh (bukan bagian kata lain)
        return new RegExp('(^|[^a-z0-9])' + escapeRegex(normalize(keyword)) + '(?=$|[^a-z0-9])', flags || 'g');
    }

    function contains(text, keyword) {
        if (!keyword) return false;
        return keywordRegex(keyword, '').test(normalize(text));
    }

    function countOccurrences(text, keyword) {
        if (!keyword) return 0;
        var m = normalize(text).match(keywordRegex(keyword, 'g'));
        return m ? m.length : 0;
    }

    function words(text) {
        var t = (text || '').trim();
        return t ? t.split(/\s+/).filter(Boolean) : [];
    }

    function htmlToDoc(html) {
        var div = document.createElement('div');
        div.innerHTML = html || '';
        return div;
    }

    function plainText(html) {
        var doc = htmlToDoc(html);
        // beri spasi antar blok agar kata tidak menempel
        doc.querySelectorAll('p,div,h1,h2,h3,h4,h5,h6,li,br,tr').forEach(function (el) {
            el.insertAdjacentText('afterend', ' ');
        });
        return (doc.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function truncate(str, max) {
        str = str || '';
        return str.length > max ? str.substring(0, max - 1).trim() + '…' : str;
    }

    // ---------- Panel ----------
    function Panel(root) {
        this.root = root;
        this.form = root.closest('form') || document;
        this.cfg = {
            titleSource: root.dataset.titleSource || '',
            editorId: root.dataset.editorId || '',
            baseUrl: root.dataset.baseUrl || '',
            siteName: root.dataset.siteName || '',
            minWords: parseInt(root.dataset.minWords || '300', 10),
            imageSources: root.dataset.imageSources || '',
            mode: root.dataset.mode || 'content' // content | page
        };
        this.el = {
            focus: root.querySelector('.seo-focus'),
            title: root.querySelector('.seo-title'),
            slug: root.querySelector('.seo-slug'),
            desc: root.querySelector('.seo-desc'),
            titleCount: root.querySelector('.seo-title-count'),
            titleBar: root.querySelector('.seo-title-bar'),
            descCount: root.querySelector('.seo-desc-count'),
            descBar: root.querySelector('.seo-desc-bar'),
            prevTitle: root.querySelector('.seo-prev-title'),
            prevUrl: root.querySelector('.seo-prev-url'),
            prevDesc: root.querySelector('.seo-prev-desc'),
            seoList: root.querySelector('.seo-results-seo'),
            readList: root.querySelector('.seo-results-read'),
            seoBadge: root.querySelectorAll('.seo-score-seo'),
            readBadge: root.querySelectorAll('.seo-score-read'),
            genDesc: root.querySelector('.seo-gen-desc'),
            genSlug: root.querySelector('.seo-gen-slug')
        };
        this.signature = null;
        this.slugTouched = false;
        this.bind();
        this.update(true);
    }

    Panel.prototype.sourceTitle = function () {
        var el = this.cfg.titleSource ? this.form.querySelector(this.cfg.titleSource) : null;
        return el ? el.value.trim() : '';
    };

    Panel.prototype.content = function () {
        if (this.cfg.mode === 'page') return '';
        var id = this.cfg.editorId;
        if (id && window.tinymce && tinymce.get(id)) {
            return tinymce.get(id).getContent() || '';
        }
        var ta = id ? document.getElementById(id) : null;
        return ta ? ta.value : '';
    };

    Panel.prototype.hasImage = function () {
        if (!this.cfg.imageSources) return null;
        var form = this.form;
        return this.cfg.imageSources.split(',').some(function (sel) {
            var el = form.querySelector(sel.trim());
            if (!el) return false;
            if (el.tagName === 'INPUT' && el.type === 'file') return el.files && el.files.length > 0;
            if (el.tagName === 'IMG') return !!el.getAttribute('src');
            return !!el.querySelector('img');
        });
    };

    Panel.prototype.bind = function () {
        var self = this;
        var handler = function () { self.update(); };
        this.root.addEventListener('input', handler);
        this.form.addEventListener('input', handler);
        this.form.addEventListener('change', handler);

        if (this.el.slug) {
            this.el.slug.addEventListener('input', function () { self.slugTouched = true; });
            this.el.slug.addEventListener('blur', function () {
                if (self.el.slug.value) self.el.slug.value = slugify(self.el.slug.value);
                self.update();
            });
        }
        if (this.el.genSlug) {
            this.el.genSlug.addEventListener('click', function (e) {
                e.preventDefault();
                self.el.slug.value = slugify(self.sourceTitle());
                self.update();
            });
        }
        if (this.el.genDesc) {
            this.el.genDesc.addEventListener('click', function (e) {
                e.preventDefault();
                var text = plainText(self.content());
                if (!text) return;
                var cut = text.substring(0, 156);
                if (text.length > 156) cut = cut.substring(0, cut.lastIndexOf(' ')) + '…';
                self.el.desc.value = cut;
                self.update();
            });
        }
        // TinyMCE tidak memicu event input pada form → cek berkala (ringan, hanya re-render jika berubah)
        setInterval(handler, 1200);
    };

    Panel.prototype.collect = function () {
        var html = this.content();
        return {
            keyword: (this.el.focus && this.el.focus.value.trim()) || '',
            metaTitle: (this.el.title && this.el.title.value.trim()) || '',
            sourceTitle: this.sourceTitle(),
            slug: (this.el.slug && this.el.slug.value.trim()) || '',
            desc: (this.el.desc && this.el.desc.value.trim()) || '',
            html: html,
            image: this.hasImage()
        };
    };

    Panel.prototype.update = function (force) {
        var d = this.collect();
        var sig = JSON.stringify(d);
        if (!force && sig === this.signature) return;
        this.signature = sig;

        // slug otomatis mengikuti judul selama belum diedit manual & masih kosong
        if (this.el.slug && !this.slugTouched && !this.el.slug.value && d.sourceTitle) {
            this.el.slug.placeholder = slugify(d.sourceTitle);
        }

        var effectiveTitle = d.metaTitle || (d.sourceTitle ? d.sourceTitle + (this.cfg.siteName ? ' | ' + this.cfg.siteName : '') : '');
        var effectiveSlug = d.slug || slugify(d.sourceTitle);
        var text = plainText(d.html);
        var effectiveDesc = d.desc || truncate(text, 160);

        this.renderCounters(d, effectiveTitle);
        this.renderPreview(effectiveTitle, effectiveSlug, effectiveDesc, d.keyword);

        var seo = this.analyzeSeo(d, effectiveTitle, effectiveSlug, text);
        var read = this.cfg.mode === 'page' ? [] : this.analyzeReadability(d.html, text);

        this.renderList(this.el.seoList, seo);
        this.renderList(this.el.readList, read);
        this.renderBadge(this.el.seoBadge, seo);
        this.renderBadge(this.el.readBadge, read);
    };

    Panel.prototype.renderCounters = function (d, effectiveTitle) {
        var tLen = effectiveTitle.length;
        var tState = tLen === 0 ? 'bad' : (tLen < 30 ? 'ok' : (tLen <= 60 ? 'good' : 'bad'));
        setBar(this.el.titleBar, Math.min(100, tLen / 60 * 100), tState);
        if (this.el.titleCount) this.el.titleCount.textContent = tLen + ' / 60 karakter' + (d.metaTitle ? '' : ' (otomatis dari judul)');

        if (this.el.desc) {
            var dLen = d.desc.length;
            var dState = dLen === 0 ? 'bad' : (dLen < 120 ? 'ok' : (dLen <= 160 ? 'good' : 'bad'));
            setBar(this.el.descBar, Math.min(100, dLen / 160 * 100), dState);
            if (this.el.descCount) this.el.descCount.textContent = dLen + ' / 160 karakter (ideal 120–160)';
        }
    };

    Panel.prototype.renderPreview = function (title, slug, desc, keyword) {
        if (this.el.prevTitle) this.el.prevTitle.textContent = truncate(title || 'Judul halaman', 60);
        if (this.el.prevUrl) {
            var url = this.cfg.baseUrl + (this.cfg.mode === 'page' ? '' : slug);
            this.el.prevUrl.textContent = url.replace(/^https?:\/\//, '').replace(/\/$/, '').split('/').join(' › ');
        }
        if (this.el.prevDesc) {
            var html = escapeHtml(truncate(desc || 'Tulis meta description agar Google menampilkan ringkasan yang menarik.', 160));
            if (keyword) {
                html = html.replace(new RegExp('(' + escapeRegex(escapeHtml(keyword)) + ')', 'gi'), '<strong>$1</strong>');
            }
            this.el.prevDesc.innerHTML = html;
        }
    };

    Panel.prototype.analyzeSeo = function (d, title, slug, text) {
        var r = [];
        var kw = d.keyword;
        var isContent = this.cfg.mode !== 'page';
        var doc = htmlToDoc(d.html);
        var wordCount = words(text).length;

        // 1. Focus keyword
        if (!kw) {
            r.push(['bad', 'Focus keyword', 'Belum ada focus keyword. Isi kata kunci utama yang ingin diranking di Google.']);
        } else {
            var kwWords = words(kw).length;
            r.push([kwWords <= 4 ? 'good' : 'ok', 'Panjang focus keyword', kwWords <= 4
                ? 'Panjang focus keyword sudah pas (' + kwWords + ' kata).'
                : 'Focus keyword terlalu panjang (' + kwWords + ' kata). Usahakan maksimal 4 kata.']);
        }

        // 2. Keyword di SEO title
        if (kw) {
            if (normalize(title).indexOf(normalize(kw)) === 0) {
                r.push(['good', 'Keyword di SEO title', 'Focus keyword ada di awal SEO title. Bagus!']);
            } else if (contains(title, kw)) {
                r.push(['ok', 'Keyword di SEO title', 'Focus keyword ada di SEO title, tapi bukan di awal. Pindahkan ke depan untuk hasil lebih baik.']);
            } else {
                r.push(['bad', 'Keyword di SEO title', 'Focus keyword tidak ditemukan di SEO title.']);
            }
        }

        // 3. Panjang SEO title
        var tLen = title.length;
        if (tLen === 0) r.push(['bad', 'Panjang SEO title', 'SEO title masih kosong.']);
        else if (tLen < 30) r.push(['ok', 'Panjang SEO title', 'SEO title terlalu pendek (' + tLen + ' karakter). Manfaatkan ruang hingga ±60 karakter.']);
        else if (tLen <= 60) r.push(['good', 'Panjang SEO title', 'Panjang SEO title ideal (' + tLen + ' karakter).']);
        else r.push(['bad', 'Panjang SEO title', 'SEO title terlalu panjang (' + tLen + ' karakter), akan terpotong di Google. Maksimal ±60 karakter.']);

        // 4. Meta description
        var dLen = d.desc.length;
        if (dLen === 0) r.push(['bad', 'Meta description', 'Meta description kosong. Google akan mengambil potongan teks acak dari halaman.']);
        else if (dLen < 120) r.push(['ok', 'Panjang meta description', 'Meta description terlalu pendek (' + dLen + ' karakter). Ideal 120–160 karakter.']);
        else if (dLen <= 160) r.push(['good', 'Panjang meta description', 'Panjang meta description ideal (' + dLen + ' karakter).']);
        else r.push(['bad', 'Panjang meta description', 'Meta description terlalu panjang (' + dLen + ' karakter), akan terpotong. Maksimal 160 karakter.']);

        // 5. Keyword di meta description
        if (kw && dLen > 0) {
            r.push(contains(d.desc, kw)
                ? ['good', 'Keyword di meta description', 'Focus keyword muncul di meta description.']
                : ['bad', 'Keyword di meta description', 'Focus keyword belum muncul di meta description.']);
        }

        if (isContent) {
            // 6. Keyword di slug
            if (kw) {
                var kwSlug = slugify(kw);
                r.push(slug.indexOf(kwSlug) !== -1
                    ? ['good', 'Keyword di URL (slug)', 'Focus keyword ada di URL.']
                    : ['ok', 'Keyword di URL (slug)', 'Focus keyword tidak ada di URL. Pertimbangkan menambahkannya ke slug.']);
            }

            // 7. Panjang konten
            var min = this.cfg.minWords;
            if (wordCount >= min) r.push(['good', 'Panjang konten', 'Konten berisi ' + wordCount + ' kata. Bagus!']);
            else if (wordCount >= Math.round(min * 0.6)) r.push(['ok', 'Panjang konten', 'Konten berisi ' + wordCount + ' kata. Disarankan minimal ' + min + ' kata.']);
            else r.push(['bad', 'Panjang konten', 'Konten hanya ' + wordCount + ' kata, terlalu sedikit. Disarankan minimal ' + min + ' kata.']);

            if (kw && wordCount > 0) {
                // 8. Keyword di paragraf pertama
                var firstP = '';
                var ps = doc.querySelectorAll('p');
                for (var i = 0; i < ps.length; i++) {
                    if ((ps[i].textContent || '').trim()) { firstP = ps[i].textContent; break; }
                }
                if (!firstP) firstP = text.split(/(?<=[.!?])\s/).slice(0, 2).join(' ');
                r.push(contains(firstP, kw)
                    ? ['good', 'Keyword di paragraf pembuka', 'Focus keyword muncul di paragraf pertama.']
                    : ['bad', 'Keyword di paragraf pembuka', 'Focus keyword tidak ada di paragraf pertama. Sebutkan sejak awal.']);

                // 9. Keyword density
                var occ = countOccurrences(text, kw);
                var density = occ * words(kw).length / wordCount * 100;
                var dTxt = 'Focus keyword muncul ' + occ + 'x (density ' + density.toFixed(1) + '%). ';
                if (occ === 0) r.push(['bad', 'Keyword density', 'Focus keyword tidak muncul sama sekali di konten.']);
                else if (density < 0.5) r.push(['ok', 'Keyword density', dTxt + 'Terlalu jarang, ideal 0,5%–3%.']);
                else if (density <= 3) r.push(['good', 'Keyword density', dTxt + 'Sudah ideal.']);
                else r.push(['bad', 'Keyword density', dTxt + 'Terlalu sering (keyword stuffing). Kurangi hingga di bawah 3%.']);

                // 10. Keyword di subjudul
                var heads = doc.querySelectorAll('h2,h3,h4');
                if (heads.length) {
                    var inHead = Array.prototype.some.call(heads, function (h) { return contains(h.textContent, kw); });
                    r.push(inHead
                        ? ['good', 'Keyword di subjudul', 'Focus keyword muncul di subjudul (H2/H3).']
                        : ['ok', 'Keyword di subjudul', 'Belum ada subjudul (H2/H3) yang memuat focus keyword.']);
                }
            }

            // 11. Gambar
            var imgs = doc.querySelectorAll('img');
            var featured = this.hasImage();
            if (imgs.length || featured) {
                var noAlt = Array.prototype.filter.call(imgs, function (im) { return !(im.getAttribute('alt') || '').trim(); }).length;
                if (noAlt) r.push(['ok', 'Gambar', noAlt + ' gambar di konten belum memiliki teks alt. Isi alt agar terbaca Google Images.']);
                else r.push(['good', 'Gambar', 'Halaman memiliki gambar' + (imgs.length ? ' dengan teks alt.' : ' (thumbnail).')]);
            } else if (featured === false) {
                r.push(['bad', 'Gambar', 'Belum ada gambar / thumbnail. Gambar membantu tampilan di Google & media sosial.']);
            }

            // 12. Link internal & eksternal
            var host = location.host;
            var internal = 0, external = 0;
            doc.querySelectorAll('a[href]').forEach(function (a) {
                var href = a.getAttribute('href');
                if (/^(mailto:|tel:|#|javascript:)/i.test(href)) return;
                if (/^https?:\/\//i.test(href) && href.indexOf(host) === -1) external++;
                else internal++;
            });
            r.push(internal
                ? ['good', 'Link internal', 'Ada ' + internal + ' link internal. Bagus untuk navigasi & SEO.']
                : ['ok', 'Link internal', 'Belum ada link internal. Tautkan ke produk / artikel lain di website ini.']);
            r.push(external
                ? ['good', 'Link keluar', 'Ada ' + external + ' link keluar ke sumber lain.']
                : ['ok', 'Link keluar', 'Belum ada link keluar. Tautkan ke sumber terpercaya bila relevan.']);
        }

        return r;
    };

    Panel.prototype.analyzeReadability = function (html, text) {
        var r = [];
        var wc = words(text).length;
        if (wc === 0) return [['bad', 'Konten', 'Belum ada konten untuk dianalisis.']];

        // Panjang kalimat
        var sentences = text.split(/[.!?…]+\s+|[.!?…]+$/).map(function (s) { return s.trim(); }).filter(Boolean);
        var longS = sentences.filter(function (s) { return words(s).length > 20; }).length;
        var pct = sentences.length ? longS / sentences.length * 100 : 0;
        if (pct <= 25) r.push(['good', 'Panjang kalimat', 'Kalimat cukup ringkas (' + pct.toFixed(0) + '% kalimat lebih dari 20 kata).']);
        else if (pct <= 30) r.push(['ok', 'Panjang kalimat', pct.toFixed(0) + '% kalimat lebih dari 20 kata. Usahakan maksimal 25%.']);
        else r.push(['bad', 'Panjang kalimat', pct.toFixed(0) + '% kalimat lebih dari 20 kata. Pecah kalimat panjang agar mudah dibaca.']);

        // Panjang paragraf
        var doc = htmlToDoc(html);
        var paras = Array.prototype.map.call(doc.querySelectorAll('p'), function (p) { return words(p.textContent).length; }).filter(Boolean);
        if (!paras.length) paras = [wc];
        var longP = paras.filter(function (n) { return n > 150; }).length;
        r.push(longP
            ? ['bad', 'Panjang paragraf', longP + ' paragraf lebih dari 150 kata. Bagi menjadi paragraf yang lebih pendek.']
            : ['good', 'Panjang paragraf', 'Semua paragraf tidak terlalu panjang.']);

        // Distribusi subjudul
        var heads = doc.querySelectorAll('h2,h3,h4').length;
        if (wc > 300 && heads === 0) r.push(['bad', 'Subjudul', 'Teks lebih dari 300 kata tanpa subjudul. Tambahkan H2/H3 untuk memecah konten.']);
        else if (wc > 300 && wc / (heads + 1) > 300) r.push(['ok', 'Subjudul', 'Ada bagian teks lebih dari 300 kata tanpa subjudul.']);
        else r.push(['good', 'Subjudul', 'Distribusi subjudul sudah baik.']);

        // Kalimat berurutan diawali kata yang sama
        var starts = sentences.map(function (s) { return normalize(words(s)[0] || ''); });
        var repeat = 0;
        for (var i = 2; i < starts.length; i++) {
            if (starts[i] && starts[i] === starts[i - 1] && starts[i] === starts[i - 2]) repeat++;
        }
        r.push(repeat
            ? ['ok', 'Variasi awal kalimat', 'Ada 3+ kalimat berurutan yang diawali kata yang sama. Variasikan agar tidak monoton.']
            : ['good', 'Variasi awal kalimat', 'Awal kalimat cukup bervariasi.']);

        return r;
    };

    Panel.prototype.renderList = function (ul, items) {
        if (!ul) return;
        var order = { bad: 0, ok: 1, good: 2 };
        items = items.slice().sort(function (a, b) { return order[a[0]] - order[b[0]]; });
        ul.innerHTML = items.length ? items.map(function (it) {
            return '<li class="seo-item"><span class="seo-dot seo-' + it[0] + '"></span>' +
                '<span><strong>' + escapeHtml(it[1]) + ':</strong> ' + escapeHtml(it[2]) + '</span></li>';
        }).join('') : '<li class="seo-item text-muted">Tidak ada analisis untuk halaman ini.</li>';
    };

    Panel.prototype.renderBadge = function (nodes, items) {
        var state = 'none';
        if (items.length) {
            var avg = items.reduce(function (s, it) { return s + RATING[it[0]]; }, 0) / items.length;
            state = avg >= 7.5 ? 'good' : (avg >= 5.5 ? 'ok' : 'bad');
        }
        nodes.forEach(function (n) {
            n.className = n.className.replace(/\bseo-badge-\w+\b/g, '').trim() + ' seo-badge-' + state;
            n.querySelector('.seo-badge-text') && (n.querySelector('.seo-badge-text').textContent = LABEL[state]);
        });
    };

    function setBar(bar, pct, state) {
        if (!bar) return;
        bar.style.width = pct + '%';
        bar.className = bar.className.replace(/\bseo-bg-\w+\b/g, '').trim() + ' seo-bg-' + state;
    }

    // ---------- Init ----------
    function init(scope) {
        (scope || document).querySelectorAll('.seo-panel').forEach(function (root) {
            if (!root.__seoPanel) root.__seoPanel = new Panel(root);
        });
    }

    window.SeoAnalyzer = {
        init: init,
        refresh: function (root) {
            if (root && root.__seoPanel) { root.__seoPanel.slugTouched = false; root.__seoPanel.update(true); }
        },
        slugify: slugify
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { init(); });
    else init();
})();
