<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(Request $request): Response
    {
        $category = $request->query('category');

        abort_if($category && ! in_array($category, [
            PortfolioProject::CATEGORY_KITCHEN,
            PortfolioProject::CATEGORY_MEMORIAL,
            PortfolioProject::CATEGORY_OTHER,
        ]), 404);

        $projects = PortfolioProject::published()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('sort_order')
            ->get(['title', 'slug', 'category', 'style', 'description', 'stone_type', 'finish', 'location', 'image', 'is_inspiration']);

        return Inertia::render('Portfolio/Index', [
            'seo' => [
                'title' => 'Our Portfolio | '.config('site.name'),
                'description' => 'Browse granite kitchen tops, countertops, tombstones, memorials and custom stonework, including design inspiration and example designs from Granitestoneworks, Zimbabwe.',
                'canonical' => route('portfolio.index'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Portfolio', 'url' => route('portfolio.index')],
            ])],
            'projects' => $projects,
            'activeCategory' => $category,
        ]);
    }

    public function show(PortfolioProject $project): Response
    {
        abort_unless($project->is_published, 404);

        $related = PortfolioProject::published()
            ->where('category', $project->category)
            ->where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->limit(4)
            ->get(['title', 'slug', 'category', 'style', 'description', 'image']);

        $categoryLabel = match ($project->category) {
            PortfolioProject::CATEGORY_KITCHEN => 'Kitchen Tops',
            PortfolioProject::CATEGORY_MEMORIAL => 'Tombstones & Memorials',
            default => 'Other Stonework',
        };

        return Inertia::render('Portfolio/Show', [
            'seo' => [
                'title' => $project->title.' | Portfolio | '.config('site.name'),
                'description' => $project->description ?? 'Stonework portfolio item from '.config('site.name').', Zimbabwe.',
                'canonical' => route('portfolio.show', $project),
                'ogImage' => url($project->image_url),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Portfolio', 'url' => route('portfolio.index')],
                ['name' => $project->title, 'url' => route('portfolio.show', $project)],
            ])],
            'project' => $project,
            'related' => $related,
            'categoryLabel' => $categoryLabel,
        ]);
    }
}
