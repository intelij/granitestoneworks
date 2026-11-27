<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Stone;
use App\Models\Testimonial;
use App\Support\Content;
use App\Support\StructuredData;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', [
            'seo' => [
                'title' => 'Granite Kitchen Tops & Tombstones in Zimbabwe | '.config('site.name'),
                'description' => config('site.description'),
                'canonical' => url('/'),
                'ogImage' => url('/images/portfolio/kitchen-waterfall-island-1600.webp'),
            ],
            'jsonLd' => [StructuredData::localBusiness(), StructuredData::faq()],
            'featuredProjects' => PortfolioProject::published()->featured()->orderBy('sort_order')->limit(6)
                ->get(['title', 'slug', 'category', 'style', 'description', 'image']),
            'featuredMemorials' => PortfolioProject::published()->where('category', PortfolioProject::CATEGORY_MEMORIAL)
                ->orderBy('sort_order')->limit(4)->get(['title', 'slug', 'category', 'style', 'description', 'image']),
            'featuredStones' => Stone::published()->featured()->orderBy('sort_order')->limit(6)
                ->get(['name', 'slug', 'colour', 'finish', 'pattern', 'description', 'image']),
            'testimonials' => Testimonial::published()->orderBy('sort_order')->limit(6)->get(),
            'latestPosts' => Post::published()->latest('published_at')->limit(3)
                ->get(['title', 'slug', 'category', 'excerpt', 'image', 'published_at']),
            'services' => Content::services(),
            'faqs' => Content::faqs(),
            'process' => Content::process(),
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('About', [
            'seo' => [
                'title' => 'About Us | '.config('site.name'),
                'description' => 'Granitestoneworks is a Zimbabwean stone fabrication company crafting granite kitchen tops, countertops and memorial stonework for customers at home and abroad.',
                'canonical' => route('about'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'About', 'url' => route('about')],
            ])],
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('Services', [
            'seo' => [
                'title' => 'Our Services | '.config('site.name'),
                'description' => 'Granite kitchen tops, countertops, islands, vanities, tombstones, memorials and custom stonework — fabricated and installed in Zimbabwe.',
                'canonical' => route('services'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Services', 'url' => route('services')],
            ])],
            'services' => Content::services(),
            'process' => Content::process(),
        ]);
    }

    public function kitchens(): Response
    {
        return Inertia::render('KitchenTops', [
            'seo' => [
                'title' => 'Granite Kitchen Tops & Countertops in Zimbabwe | '.config('site.name'),
                'description' => 'Premium granite kitchen tops, countertops, islands and waterfall edges in Zimbabwe. Precise measurement, expert fabrication and careful installation — request a quote today.',
                'canonical' => route('kitchens'),
                'ogImage' => url('/images/portfolio/kitchen-waterfall-island-1600.webp'),
            ],
            'jsonLd' => [
                StructuredData::service(
                    'Granite Kitchen Tops & Countertops',
                    'Granite kitchen tops, countertops, islands, waterfall edges, breakfast counters and custom stone surfaces fabricated and installed in Zimbabwe.',
                    route('kitchens')
                ),
                StructuredData::breadcrumbs([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Kitchen Tops', 'url' => route('kitchens')],
                ]),
            ],
            'projects' => PortfolioProject::published()->where('category', PortfolioProject::CATEGORY_KITCHEN)
                ->orderBy('sort_order')->get(['title', 'slug', 'category', 'style', 'description', 'image']),
            'stones' => Stone::published()->orderBy('sort_order')->limit(6)
                ->get(['name', 'slug', 'colour', 'finish', 'pattern', 'image']),
            'whatsIncluded' => [
                'On-site or remote measurement',
                'Stone selection and slab approval',
                'Precision fabrication and edge profiling',
                'Sink, hob and tap cut-outs',
                'Polishing and finishing',
                'Delivery and professional installation',
            ],
        ]);
    }

    public function memorials(): Response
    {
        return Inertia::render('Tombstones', [
            'seo' => [
                'title' => 'Tombstones & Memorials in Zimbabwe | '.config('site.name'),
                'description' => 'Dignified granite tombstones, headstones and family memorials crafted in Zimbabwe. Custom designs, engraving and portrait etching — serving families at home and abroad.',
                'canonical' => route('memorials'),
                'ogImage' => url('/images/portfolio/memorial-traditional-cross-1600.webp'),
            ],
            'jsonLd' => [
                StructuredData::service(
                    'Tombstones & Memorials',
                    'Granite tombstones, headstones, double and family memorials, grave surrounds, engraving and portrait etching in Zimbabwe.',
                    route('memorials')
                ),
                StructuredData::breadcrumbs([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Tombstones & Memorials', 'url' => route('memorials')],
                ]),
            ],
            'projects' => PortfolioProject::published()->where('category', PortfolioProject::CATEGORY_MEMORIAL)
                ->orderBy('sort_order')->get(['title', 'slug', 'category', 'style', 'description', 'image']),
            'memorialTypes' => [
                'Single headstones',
                'Double and companion memorials',
                'Family and multi-tier memorials',
                'Grave surrounds and kerbing',
                'Memorial slabs',
                'Custom memorial designs',
            ],
            'engraving' => [
                'Names, dates and epitaphs',
                'Religious symbols and crosses',
                'Portrait engraving',
                'Custom artwork and emblems',
                'Restoration and refurbishment',
            ],
            'process' => Content::process(),
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Contact', [
            'seo' => [
                'title' => 'Contact Us | '.config('site.name'),
                'description' => 'Contact Granitestoneworks for granite kitchen tops, countertops and memorial stonework in Zimbabwe. WhatsApp, email or request a quote online.',
                'canonical' => route('contact'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Contact', 'url' => route('contact')],
            ])],
            'serviceAreas' => config('site.service_areas'),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Legal', [
            'seo' => [
                'title' => 'Privacy Policy | '.config('site.name'),
                'description' => 'How Granitestoneworks collects, uses and protects your personal information.',
                'canonical' => route('privacy'),
            ],
            'document' => 'privacy',
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('Legal', [
            'seo' => [
                'title' => 'Terms & Conditions | '.config('site.name'),
                'description' => 'Terms and conditions for using the Granitestoneworks website and engaging our stonework services.',
                'canonical' => route('terms'),
            ],
            'document' => 'terms',
        ]);
    }
}
