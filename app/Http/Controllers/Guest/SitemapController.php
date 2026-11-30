<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\DigitalBook;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = [
                ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => url('book'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => url('buku-digital'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => url('articles'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => url('about'), 'priority' => '0.5', 'changefreq' => 'monthly'],
                ['loc' => url('contact'), 'priority' => '0.5', 'changefreq' => 'monthly'],
                ['loc' => url('how-to-purchase'), 'priority' => '0.5', 'changefreq' => 'monthly'],
                ['loc' => url('testimoni'), 'priority' => '0.4', 'changefreq' => 'monthly'],
                ['loc' => url('faq'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ];

            foreach (Category::select('slug', 'updated_at')->get() as $c) {
                $urls[] = ['loc' => url('categories/' . $c->slug), 'lastmod' => $c->updated_at, 'priority' => '0.7', 'changefreq' => 'weekly'];
            }
            foreach (Product::where('is_active', true)->select('slug', 'updated_at')->get() as $p) {
                $urls[] = ['loc' => url('product/' . $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.8', 'changefreq' => 'weekly'];
            }
            foreach (DigitalBook::where('is_active', true)->select('slug', 'updated_at')->get() as $d) {
                $urls[] = ['loc' => url('buku-digital/' . $d->slug), 'lastmod' => $d->updated_at, 'priority' => '0.8', 'changefreq' => 'weekly'];
            }
            foreach (Article::where('is_published', true)->select('slug', 'updated_at')->get() as $a) {
                $urls[] = ['loc' => url('articles/' . $a->slug), 'lastmod' => $a->updated_at, 'priority' => '0.7', 'changefreq' => 'monthly'];
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $out .= '  <url><loc>' . e($u['loc']) . '</loc>';
                if (! empty($u['lastmod'])) {
                    $out .= '<lastmod>' . $u['lastmod']->toAtomString() . '</lastmod>';
                }
                $out .= '<changefreq>' . $u['changefreq'] . '</changefreq><priority>' . $u['priority'] . '</priority></url>' . "\n";
            }

            return $out . '</urlset>';
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
