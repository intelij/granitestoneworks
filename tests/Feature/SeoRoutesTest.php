<?php

use App\Models\PortfolioProject;
use App\Models\Post;

test('sitemap returns xml and contains public urls', function () {
    PortfolioProject::factory()->create(['is_published' => true]);
    Post::factory()->create(['is_published' => true, 'published_at' => now()]);

    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml');

    $content = $response->getContent();

    expect($content)
        ->toContain(url('/kitchen-countertops'))
        ->toContain(url('/tombstones-memorials'))
        ->toContain('/portfolio/')
        ->toContain('/blog/');
});

test('sitemap excludes unpublished content', function () {
    PortfolioProject::factory()->create(['is_published' => false, 'slug' => 'hidden-project']);

    $response = $this->get('/sitemap.xml');

    expect($response->getContent())->not->toContain('hidden-project');
});

test('robots txt is served and references the sitemap', function () {
    $response = $this->get('/robots.txt');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('User-agent: *')
        ->toContain('Disallow: /admin')
        ->toContain('Sitemap: '.url('/sitemap.xml'));
});

test('security headers are present on public pages', function () {
    $response = $this->get('/');

    $response->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
