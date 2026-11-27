<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\StructuredData;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Blog/Index', [
            'seo' => [
                'title' => 'Guides & Resources | '.config('site.name'),
                'description' => 'Practical guides on granite kitchen tops, countertops, tombstones and memorials in Zimbabwe, covering stone choice, costs, care and ordering from overseas.',
                'canonical' => route('blog.index'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Blog', 'url' => route('blog.index')],
            ])],
            'posts' => Post::published()->latest('published_at')
                ->get(['title', 'slug', 'category', 'excerpt', 'image', 'published_at']),
        ]);
    }

    public function show(Post $post): Response
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        $related = Post::published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get(['title', 'slug', 'category', 'excerpt', 'image', 'published_at']);

        return Inertia::render('Blog/Show', [
            'seo' => [
                'title' => $post->title.' | '.config('site.name'),
                'description' => $post->excerpt ?? Str::limit(strip_tags(Str::markdown($post->body)), 155),
                'canonical' => route('blog.show', $post),
                'ogImage' => $post->image_url ? url($post->image_url) : null,
            ],
            'jsonLd' => [
                StructuredData::article($post),
                StructuredData::breadcrumbs([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Blog', 'url' => route('blog.index')],
                    ['name' => $post->title, 'url' => route('blog.show', $post)],
                ]),
            ],
            'post' => $post,
            'postHtml' => Str::markdown($post->body),
            'related' => $related,
        ]);
    }
}
