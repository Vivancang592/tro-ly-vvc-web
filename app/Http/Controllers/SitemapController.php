<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Sơ đồ trang XML cho máy tìm kiếm.
     */
    public function index(): Response
    {
        $urls = collect([
            ['loc' => url('/'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => url('/tai-ve'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => url('/uu-dai'), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('/blog'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => url('/docs'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => url('/lien-he'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => url('/chinh-sach'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => url('/dieu-khoan'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ]);

        Post::published()->orderByDesc('published_at')->get(['slug', 'updated_at', 'published_at'])
            ->each(function (Post $post) use ($urls): void {
                $urls->push([
                    'loc' => route('blog.show', $post),
                    'lastmod' => ($post->updated_at ?? $post->published_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ]);
            });

        Doc::published()->ordered()->get(['slug', 'updated_at'])
            ->each(function (Doc $doc) use ($urls): void {
                $urls->push([
                    'loc' => route('docs.show', $doc),
                    'lastmod' => $doc->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ]);
            });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
