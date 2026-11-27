<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Posts/Index', [
            'posts' => Post::latest('updated_at')->paginate(24),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Posts/Form', ['post' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Post::create($this->validated($request));

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created.');
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('Admin/Posts/Form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, updating: true));

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Post deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $updating = false): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'category' => ['required', 'string', 'max:60'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/posts', 'public');
        } else {
            unset($data['image']);
        }

        if (($data['is_published'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = $data['published_at'] ?? now();
        }

        return $data;
    }
}
