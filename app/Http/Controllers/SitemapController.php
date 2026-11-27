<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Serve the XML sitemap.
     */
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.8'],
            ['loc' => route('services'), 'priority' => '0.8'],
            ['loc' => route('kitchens'), 'priority' => '0.9'],
            ['loc' => route('memorials'), 'priority' => '0.9'],
            ['loc' => route('portfolio.index'), 'priority' => '0.8'],
            ['loc' => route('stones.index'), 'priority' => '0.7'],
            ['loc' => route('blog.index'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.8'],
            ['loc' => route('quote.create'), 'priority' => '0.9'],
            ['loc' => route('privacy'), 'priority' => '0.2'],
            ['loc' => route('terms'), 'priority' => '0.2'],
        ]);

        PortfolioProject::published()->get(['slug', 'updated_at'])
            ->each(fn (PortfolioProject $project) => $urls->push([
                'loc' => route('portfolio.show', $project),
                'priority' => '0.6',
                'lastmod' => $project->updated_at->toDateString(),
            ]));

        Post::published()->get(['slug', 'updated_at'])
            ->each(fn (Post $post) => $urls->push([
                'loc' => route('blog.show', $post),
                'priority' => '0.6',
                'lastmod' => $post->updated_at->toDateString(),
            ]));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Serve robots.txt dynamically so the sitemap URL matches APP_URL.
     */
    public function robots(): Response
    {
        $sitemap = url('/sitemap.xml');

        return response(<<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /settings
Disallow: /login
Disallow: /dashboard
Disallow: /forgot-password
Disallow: /reset-password
Disallow: /verify-email

Sitemap: {$sitemap}
TXT, 200, ['Content-Type' => 'text/plain']);
    }
}
