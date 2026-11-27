<?php

namespace App\Http\Controllers;

use App\Models\Stone;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StoneController extends Controller
{
    public function index(Request $request): Response
    {
        $colour = $request->query('colour');

        $stones = Stone::published()
            ->when($colour, fn ($query) => $query->where('colour', $colour))
            ->orderBy('sort_order')
            ->get(['name', 'slug', 'colour', 'finish', 'pattern', 'description', 'applications', 'image']);

        $colours = Stone::published()->distinct()->orderBy('colour')->pluck('colour');

        return Inertia::render('Stones/Index', [
            'seo' => [
                'title' => 'Stone Collection | '.config('site.name'),
                'description' => 'Explore granite and natural stone options including black, white, grey, cream, brown and veined stones for kitchen tops, countertops and memorials in Zimbabwe.',
                'canonical' => route('stones.index'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Stone Collection', 'url' => route('stones.index')],
            ])],
            'stones' => $stones,
            'colours' => $colours,
            'activeColour' => $colour,
        ]);
    }
}
