<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('blog.index'), 'lastmod' => Blog::published()->max('updated_at')],
        ])->merge(
            Blog::published()->latest('published_at')->get(['slug', 'updated_at', 'published_at'])
                ->map(fn ($b) => ['loc' => route('blog.show', $b), 'lastmod' => $b->updated_at ?? $b->published_at])
        );

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . e($u['loc']) . '</loc>'
                . ($u['lastmod'] ? '<lastmod>' . \Illuminate\Support\Carbon::parse($u['lastmod'])->toAtomString() . '</lastmod>' : '')
                . "</url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $body = setting_on('search_indexing')
            ? "User-agent: *\nDisallow: /admin\n\nSitemap: " . route('sitemap') . "\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
