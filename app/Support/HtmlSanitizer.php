<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Pembersih HTML dari editor (TinyMCE) sebelum disimpan.
 * Hanya tag & atribut yang aman yang dipertahankan, sehingga tidak ada
 * <script>, event handler (onclick, onerror, ...) atau link javascript: yang lolos.
 */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'del', 'ins', 'mark', 'small', 'sub', 'sup',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code', 'span', 'div',
        'a', 'img', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'colgroup', 'col', 'iframe',
    ];

    /** Dibuang beserta seluruh isinya. */
    private const DROP_TAGS = [
        'script', 'style', 'object', 'embed', 'applet', 'form', 'input', 'button', 'textarea', 'select', 'option',
        'noscript', 'template', 'svg', 'math', 'meta', 'link', 'base', 'frame', 'frameset', 'head', 'title',
    ];

    private const ALLOWED_ATTRS = [
        'href', 'src', 'alt', 'title', 'width', 'height', 'style', 'class', 'colspan', 'rowspan', 'target', 'rel',
        'align', 'frameborder', 'allowfullscreen', 'allow', 'loading', 'start', 'type',
    ];

    /** Embed video yang diizinkan (iframe). */
    private const IFRAME_HOSTS = [
        'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com', 'www.google.com',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="__sanitize_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = (new DOMXPath($doc))->query('//div[@id="__sanitize_root"]')->item(0);
        if (!$root) {
            return '';
        }

        self::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE || $child->nodeType === XML_CDATA_SECTION_NODE) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP_TAGS, true)) {
                $node->removeChild($child);
                continue;
            }

            self::walk($child);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                // tag tidak dikenal: buang tag-nya, pertahankan teks di dalamnya
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            if ($tag === 'iframe' && !self::isAllowedIframe($child->getAttribute('src'))) {
                $node->removeChild($child);
                continue;
            }

            self::filterAttributes($child, $tag);
        }
    }

    private static function filterAttributes(DOMElement $el, string $tag): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $value = $attr->value;

            if (!in_array($name, self::ALLOWED_ATTRS, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }
            if (($name === 'href' || $name === 'src') && !self::isSafeUrl($value, $tag === 'img' && $name === 'src')) {
                $el->removeAttribute($attr->name);
                continue;
            }
            if ($name === 'style' && preg_match('/expression|javascript:|vbscript:|url\s*\(|@import|behavior|-moz-binding/i', $value)) {
                $el->removeAttribute($attr->name);
            }
        }

        if ($tag === 'a' && strtolower($el->getAttribute('target')) === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(string $url, bool $allowDataImage): bool
    {
        // buang spasi & karakter kontrol yang bisa dipakai menyamarkan "javascript:"
        $u = preg_replace('/[\x00-\x20\x7F]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($u === '') {
            return false;
        }
        if ($allowDataImage && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $u)) {
            return true;
        }
        if (preg_match('#^(https?:|mailto:|tel:)#i', $u)) {
            return true;
        }
        // URL relatif (tanpa skema) seperti /storage/... atau #bagian
        return !preg_match('#^[a-z][a-z0-9+.\-]*:#i', $u);
    }

    private static function isAllowedIframe(string $src): bool
    {
        $parts = parse_url(trim($src));
        if (!$parts || ($parts['scheme'] ?? '') !== 'https') {
            return false;
        }

        return in_array(strtolower($parts['host'] ?? ''), self::IFRAME_HOSTS, true);
    }
}
