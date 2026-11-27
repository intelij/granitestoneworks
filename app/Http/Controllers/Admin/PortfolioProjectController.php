<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioProjectController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Projects/Index', [
            'projects' => PortfolioProject::query()
                ->when($request->query('category'), fn ($query, $category) => $query->where('category', $category))
                ->orderBy('category')
                ->orderBy('sort_order')
                ->paginate(24)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Projects/Form', [
            'project' => null,
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PortfolioProject::create($this->validated($request));

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portfolio project created.');
    }

    public function edit(PortfolioProject $project): Response
    {
        return Inertia::render('Admin/Projects/Form', [
            'project' => $project,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, PortfolioProject $project): RedirectResponse
    {
        $data = $this->validated($request, updating: true, project: $project);

        if (array_key_exists('image', $data) && $project->image && $data['image'] !== $project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portfolio project updated.');
    }

    public function destroy(PortfolioProject $project): RedirectResponse
    {
        Storage::disk('public')->delete(array_filter([
            $project->image,
            ...($project->gallery ?? []),
        ]));

        $project->delete();

        return back()->with('success', 'Portfolio project deleted.');
    }

    /**
     * @return array<int, string>
     */
    private function categories(): array
    {
        return [
            PortfolioProject::CATEGORY_KITCHEN,
            PortfolioProject::CATEGORY_MEMORIAL,
            PortfolioProject::CATEGORY_OTHER,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $updating = false, ?PortfolioProject $project = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'category' => ['required', Rule::in($this->categories())],
            'style' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'stone_type' => ['nullable', 'string', 'max:120'],
            'finish' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'is_inspiration' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image' => [$updating ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'existing_gallery' => ['nullable', 'array'],
            'existing_gallery.*' => ['string', 'max:500'],
            'gallery' => ['nullable', 'array', 'max:12'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/portfolio', 'public');
        } else {
            unset($data['image']);
        }

        // Gallery = kept existing paths (validated against the project's current
        // gallery so arbitrary paths can't be injected) + newly uploaded files.
        $currentGallery = $project === null ? [] : ($project->gallery ?? []);

        $kept = array_values(array_intersect(
            $currentGallery,
            $request->input('existing_gallery', []),
        ));

        $uploads = $request->file('gallery') ?? [];
        $uploads = is_array($uploads) ? $uploads : [$uploads];

        foreach ($uploads as $file) {
            $kept[] = $file->store('uploads/portfolio', 'public');
        }

        $data['gallery'] = $kept ?: null;

        if ($project) {
            Storage::disk('public')->delete(
                array_diff($project->gallery ?? [], $kept)
            );
        }

        unset($data['existing_gallery']);

        return $data;
    }
}
