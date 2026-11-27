<?php

use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Stone;
use Inertia\Testing\AssertableInertia as Assert;

test('all public pages load successfully', function (string $route) {
    $this->get(route($route))->assertOk();
})->with([
    'home',
    'about',
    'services',
    'kitchens',
    'memorials',
    'portfolio.index',
    'stones.index',
    'blog.index',
    'contact',
    'quote.create',
    'privacy',
    'terms',
]);

test('home page renders with expected props', function () {
    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('seo.title')
            ->has('seo.description')
            ->has('seo.canonical')
            ->has('services')
            ->has('faqs')
            ->has('process')
        );
});

test('kitchen page includes service structured data', function () {
    $this->get(route('kitchens'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('KitchenTops')
            ->has('jsonLd', 2)
            ->where('jsonLd.0.@type', 'Service')
        );
});

test('portfolio detail page resolves by slug', function () {
    $project = PortfolioProject::factory()->create(['is_published' => true]);

    $this->get(route('portfolio.show', $project))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Show')
            ->where('project.slug', $project->slug)
        );
});

test('unpublished portfolio project returns 404', function () {
    $project = PortfolioProject::factory()->create(['is_published' => false]);

    $this->get(route('portfolio.show', $project))->assertNotFound();
});

test('portfolio can be filtered by category', function () {
    PortfolioProject::factory()->create([
        'is_published' => true,
        'category' => 'kitchen',
    ]);
    PortfolioProject::factory()->create([
        'is_published' => true,
        'category' => 'memorial',
    ]);

    $this->get(route('portfolio.index', ['category' => 'memorial']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->where('activeCategory', 'memorial')
            ->has('projects', 1)
        );
});

test('stone collection can be filtered by colour', function () {
    Stone::factory()->create(['is_published' => true, 'colour' => 'Black']);
    Stone::factory()->create(['is_published' => true, 'colour' => 'White']);

    $this->get(route('stones.index', ['colour' => 'Black']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Stones/Index')
            ->where('activeColour', 'Black')
            ->has('stones', 1)
        );
});

test('blog post renders markdown body', function () {
    $post = Post::factory()->create([
        'is_published' => true,
        'body' => '## Heading two',
        'published_at' => now(),
    ]);

    $this->get(route('blog.show', $post))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Blog/Show')
            ->where('post.slug', $post->slug)
            ->where('postHtml', fn ($html) => str_contains($html, '<h2'))
        );
});
