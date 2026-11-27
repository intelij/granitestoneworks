<?php

namespace Database\Seeders;

use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Stone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Seed the site's initial portfolio, stone collection and blog content.
     *
     * All seeded portfolio items use licensed stock photography and are marked
     * as design inspiration. Replace with genuine project photography as it
     * becomes available.
     */
    public function run(): void
    {
        $this->seedPortfolio();
        $this->seedStones();
        $this->seedPosts();
    }

    private function seedPortfolio(): void
    {
        $projects = [
            // Kitchens
            ['Waterfall-Edge Island', PortfolioProject::CATEGORY_KITCHEN, 'waterfall edge', 'A flowing waterfall-edge island — stone continues seamlessly down the sides for a sculptural centrepiece.', 'images/portfolio/kitchen-waterfall-island-1600.webp', true],
            ['Speckled Granite Island', PortfolioProject::CATEGORY_KITCHEN, 'classic', 'A generous speckled-granite island anchoring a bright family kitchen.', 'images/portfolio/kitchen-speckled-granite-1600.webp', true],
            ['Light Granite Island', PortfolioProject::CATEGORY_KITCHEN, 'modern', 'Light-toned granite island paired with clean white cabinetry.', 'images/portfolio/kitchen-white-granite-1600.webp', false],
            ['Island with Seating', PortfolioProject::CATEGORY_KITCHEN, 'contemporary', 'A breakfast-counter granite island designed for everyday gathering.', 'images/portfolio/kitchen-grey-pendants-1600.webp', false],
            ['Classic White Kitchen', PortfolioProject::CATEGORY_KITCHEN, 'classic', 'Timeless granite worktops running the full length of a classic white kitchen.', 'images/portfolio/kitchen-classic-white-1600.webp', false],
            ['Bright Granite Worktops', PortfolioProject::CATEGORY_KITCHEN, 'minimalist', 'Bright, uncluttered worktops that let the stone do the talking.', 'images/portfolio/kitchen-bright-granite-1600.webp', false],
            ['Island with Undermount Sink', PortfolioProject::CATEGORY_KITCHEN, 'modern', 'Granite island fabricated with a precise undermount sink cut-out.', 'images/portfolio/kitchen-island-sink-1600.webp', false],
            ['Veined Stone Island', PortfolioProject::CATEGORY_KITCHEN, 'luxury', 'A dramatic veined surface turning the island into the focal point of the room.', 'images/portfolio/kitchen-marble-island-1600.webp', false],
            ['Minimal Light Island', PortfolioProject::CATEGORY_KITCHEN, 'minimalist', 'A calm, minimal island surface in a light natural stone.', 'images/portfolio/kitchen-white-island-1600.webp', false],

            // Memorials
            ['Traditional Carved Cross', PortfolioProject::CATEGORY_MEMORIAL, 'traditional', 'A dignified single headstone with carved cross and floral detailing.', 'images/portfolio/memorial-traditional-cross-1600.webp', true],
            ['Cross Monument', PortfolioProject::CATEGORY_MEMORIAL, 'religious', 'A bold black cross monument against open sky.', 'images/portfolio/memorial-cross-monument-1600.webp', false],
            ['Grey Granite Memorial', PortfolioProject::CATEGORY_MEMORIAL, 'contemporary', 'A soft grey granite memorial — quiet, permanent, refined.', 'images/portfolio/memorial-granite-flowers-1600.webp', false],
            ['Multi-Tier Memorial', PortfolioProject::CATEGORY_MEMORIAL, 'multi-tier', 'A layered, multi-tier memorial design with strong architectural lines.', 'images/portfolio/memorial-multi-tier-1600.webp', false],
            ['Family Memorial with Etched Portrait', PortfolioProject::CATEGORY_MEMORIAL, 'family', 'A family memorial featuring fine portrait etching and decorative elements.', 'images/portfolio/memorial-family-monument-1600.webp', false],
            ['Elegant Lettering', PortfolioProject::CATEGORY_MEMORIAL, 'traditional', 'An example of clean, elegant memorial lettering and inscription layout.', 'images/portfolio/memorial-lettering-1600.webp', false],
            ['Single Headstone', PortfolioProject::CATEGORY_MEMORIAL, 'traditional', 'A classic single headstone profile in pale stone.', 'images/portfolio/memorial-headstones-1600.webp', false],

            // Other stonework
            ['Marble-Look Bathroom Vanity', PortfolioProject::CATEGORY_OTHER, 'luxury', 'A bathroom vanity top in a light, veined surface with brass detailing.', 'images/portfolio/bathroom-marble-vanity-1600.webp', false],
            ['White Vanity Countertop', PortfolioProject::CATEGORY_OTHER, 'minimalist', 'A clean white vanity counter with undermount basins.', 'images/portfolio/bathroom-white-counter-1600.webp', false],
        ];

        foreach ($projects as $i => [$title, $category, $style, $description, $image, $featured]) {
            PortfolioProject::firstOrCreate(
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'category' => $category,
                    'style' => $style,
                    'description' => $description,
                    'image' => $image,
                    'is_inspiration' => true,
                    'is_featured' => $featured,
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedStones(): void
    {
        $stones = [
            ['Midnight Black', 'black', 'polished', 'speckled', 'A deep, consistent black granite with fine natural speckle — a classic choice for kitchen tops and memorials.', ['kitchen tops', 'memorials', 'vanity tops'], 'images/stones/midnight-black-1600.webp', true],
            ['Absolute Black (Textured)', 'black', 'flamed / textured', 'solid', 'A richly textured black stone surface for projects needing grip, depth or a natural finish.', ['memorials', 'cladding', 'outdoor surfaces'], 'images/stones/absolute-black-1600.webp', true],
            ['Classic Vein', 'white', 'polished', 'veined', 'A light surface with elegant natural veining — brings movement and luxury to islands and counters.', ['kitchen tops', 'islands', 'vanity tops'], 'images/stones/classic-vein-1600.webp', true],
            ['Arctic White', 'white', 'polished', 'subtle vein', 'A bright, clean white stone that opens up kitchens and bathrooms.', ['kitchen tops', 'vanity tops', 'splashbacks'], 'images/stones/arctic-white-1600.webp', false],
            ['Ice White', 'white', 'polished', 'fine grain', 'A cool white surface with a fine, even grain for understated interiors.', ['vanity tops', 'kitchen tops'], 'images/stones/ice-white-1600.webp', false],
            ['Grey Grain', 'grey', 'polished', 'speckled', 'A versatile mid-grey granite that works across modern and traditional spaces.', ['kitchen tops', 'memorials', 'countertops'], 'images/stones/grey-grain-1600.webp', false],
            ['Ash Grey', 'grey', 'honed', 'speckled', 'A soft ash-grey stone with a matte honed finish.', ['vanity tops', 'memorials'], 'images/stones/ash-grey-1600.webp', false],
            ['Flamed Grey', 'grey', 'flamed', 'solid', 'A flamed-finish grey granite with a tactile, slip-resistant surface.', ['grave surrounds', 'outdoor surfaces', 'cladding'], 'images/stones/flamed-grey-1600.webp', false],
            ['Savanna Beige', 'cream', 'polished', 'speckled', 'A warm beige-cream granite — gentle, welcoming and easy to live with.', ['kitchen tops', 'vanity tops'], 'images/stones/savanna-beige-1600.webp', false],
            ['Earth Vein', 'multi-colour', 'honed', 'veined', 'A characterful stone with sweeping natural veins in earth tones.', ['feature surfaces', 'bar counters', 'reception counters'], 'images/stones/earth-vein-1600.webp', false],
            ['Rustic Brown', 'brown', 'textured', 'natural', 'A rugged brown stone with a natural, granular surface.', ['cladding', 'surrounds', 'custom projects'], 'images/stones/rustic-brown-1600.webp', false],
        ];

        foreach ($stones as $i => [$name, $colour, $finish, $pattern, $description, $applications, $image, $featured]) {
            Stone::firstOrCreate(
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'colour' => $colour,
                    'finish' => $finish,
                    'pattern' => $pattern,
                    'description' => $description,
                    'applications' => $applications,
                    'image' => $image,
                    'is_featured' => $featured,
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedPosts(): void
    {
        $posts = [
            [
                'title' => 'How Much Do Granite Kitchen Tops Cost in Zimbabwe?',
                'category' => 'kitchens',
                'excerpt' => 'What actually drives the price of granite kitchen tops in Zimbabwe — stone choice, size, edge profiles, cut-outs and installation.',
                'image' => 'images/portfolio/kitchen-granite-island-1600.webp',
                'published' => true,
                'body' => <<<'MD'
One of the first questions people ask is: *how much do granite kitchen tops cost in Zimbabwe?* The honest answer is that it depends — but the pricing is far less mysterious once you understand what drives it.

## What affects the price

- **The stone itself.** Different colours and patterns carry different costs. Consistent blacks and locally available greys are usually more affordable; rare or heavily veined material costs more.
- **Total surface area.** Granite is priced per square metre. An island, breakfast counter and wall runs all add up — accurate measurements matter.
- **Thickness and edge profile.** Standard thicknesses are more economical; thicker slabs and premium edge profiles (ogee, bullnose, waterfall) add fabrication time and cost.
- **Cut-outs and finishes.** Each undermount sink, hob cut-out, tap hole and polished cut edge adds work in the workshop.
- **Installation.** Access, distance, and whether old tops need to be removed all play a part.

## How to get an accurate figure

The most reliable way is to send us your kitchen measurements — even a rough sketch with lengths and widths works. Photos of the current kitchen help too. From that we can give you a written quotation that itemises stone, fabrication, cut-outs and installation.

> **Based overseas?** You can send measurements and photos from anywhere — the process works exactly the same, and we coordinate everything with the household in Zimbabwe.

## A sensible rule of thumb

If two quotes differ wildly, ask each fabricator exactly what is included: stone grade, edge profile, cut-outs, sealing, templating and installation. The cheapest quote often excludes items that matter for longevity.
MD,
            ],
            [
                'title' => 'How to Choose the Right Granite for Your Kitchen',
                'category' => 'kitchens',
                'excerpt' => 'Colour, pattern, finish and practicality — a straightforward guide to picking granite you will love for decades.',
                'image' => 'images/stones/classic-vein-1600.webp',
                'published' => true,
                'body' => <<<'MD'
Granite is a long-term decision — the right slab will outlive the cabinets it sits on. Here is how to choose well.

## Start with light, not colour

Look at how much natural light your kitchen gets. Dark charcoal and black granites look spectacular in bright kitchens but can make a small, dim kitchen feel heavy. Lighter stones — whites, creams, soft greys — reflect light and make compact kitchens feel larger.

## Match pattern to busyness

If your cabinets, floor and splashback are already busy, a heavily veined granite can be too much. Speckled or fine-grain stones sit quietly in the background. If the kitchen is plain, a dramatic vein becomes the centrepiece.

## Choose a finish for how you live

- **Polished** — glossy, reflective, easiest to wipe down. The classic choice.
- **Honed** — matte, soft-looking, hides smudges but needs a little more care.
- **Flamed / textured** — grippy and natural-looking, mostly used outdoors or for feature work.

## Be honest about maintenance

All granite is durable, but lighter stones show stains sooner and benefit from sealing and sensible habits — wiping spills, using boards, avoiding harsh chemicals.

## See the actual slab

Photos are a guide, not a guarantee — natural stone varies from slab to slab. Where possible, approve the actual slab or ask for photographs of the specific slab allocated to your job.
MD,
            ],
            [
                'title' => 'How to Choose a Tombstone Design',
                'category' => 'memorials',
                'excerpt' => 'Stone, shape, lettering and imagery — a gentle, practical guide to choosing a memorial that honours a life.',
                'image' => 'images/portfolio/memorial-traditional-cross-1600.webp',
                'published' => true,
                'body' => <<<'MD'
Choosing a tombstone is one of the most meaningful decisions a family makes. It deserves time, and it helps to break the choice into simple parts.

## Stone and colour

Black granite is the most popular memorial stone — it polishes beautifully, contrasts perfectly with lettering and stands up to decades of weather. Grey granite offers a softer, quieter look. Other colours are possible but check availability early.

## Shape and size

- **Single headstone** — for one person, in a wide range of profiles.
- **Double / companion** — for two people, usually spouses.
- **Family memorials** — larger multi-tier designs, sometimes with a grave surround.

Cemeteries sometimes have rules on size and style — check before finalising a design.

## Inscription

The essentials are the name, dates and a short tribute or epitaph. Decide on lettering style, whether text is engraved or raised, and the language(s) to be used. Draft the wording on paper first and have two people check every spelling and date.

## Artwork and symbols

Crosses, flowers, portraits, emblems and custom artwork can all be engraved or etched. Portrait etching works best from a clear, high-quality photograph — bring the best image you have.

## A last thought

There is no wrong choice. The right memorial is the one the family will still feel at peace with many years from now.
MD,
            ],
            [
                'title' => 'How to Order a Tombstone While Living Overseas',
                'category' => 'memorials',
                'excerpt' => 'Living abroad does not mean you cannot arrange a dignified memorial back home in Zimbabwe. Here is how the process works.',
                'image' => 'images/portfolio/memorial-headstones-1600.webp',
                'published' => true,
                'body' => <<<'MD'
Many Zimbabweans living abroad need to arrange a tombstone or memorial in Zimbabwe — for a parent, a grandparent, a spouse or another loved one. You do not have to be in the country to get it done properly.

## How it works with Granitestoneworks

1. **Send us your requirements** by WhatsApp, email or the quote form — include the cemetery location, the type of memorial and any wording you have.
2. **Discuss the design.** We share design options, stone choices and lettering layouts for your approval.
3. **Receive a written quotation** covering stone, fabrication, engraving and installation.
4. **Approve the design** and pay the agreed deposit — ask us about our remote ordering and project coordination process.
5. **Fabrication begins** at our workshop, and we keep you updated.
6. **Installation is completed** at the cemetery or site.
7. **You receive photographs and video** of the finished memorial.

## What to prepare before you enquire

- The cemetery name and location (city or rural area)
- The full name(s) and dates for the inscription
- Any wording, scripture or symbols you want included
- A photograph for portrait etching, if required
- Your preferred timing

## A note on timing

Custom memorials take time — stone selection, cutting, polishing, engraving and installation cannot be rushed without losing quality. Start the conversation early, especially if the work must be ready by a specific date.
MD,
            ],
            [
                'title' => 'Granite Kitchen Top Care Guide',
                'category' => 'guides',
                'excerpt' => 'Granite lasts generations — a few simple habits keep it looking the way it did on installation day.',
                'image' => 'images/portfolio/kitchen-bright-granite-1600.webp',
                'published' => true,
                'body' => <<<'MD'
Granite is one of the most durable worktop materials available, but "durable" is not "indestructible". A few habits will keep your tops looking new for decades.

## Everyday cleaning

Warm water, a soft cloth and a drop of mild dish soap is all granite needs. Avoid scouring pads and abrasive powders — they slowly dull the polish.

## What to avoid

- **Harsh chemicals** — bleach, ammonia and oven cleaners degrade sealant over time.
- **Acidic spills left standing** — lemon juice, vinegar and wine can etch or stain lighter stones. Wipe them promptly.
- **Direct heat** — granite tolerates heat well, but a trivet is cheap insurance against thermal shock.
- **Standing on or sitting on the tops** — especially near cut-outs and unsupported overhangs, where stone is weakest.

## Sealing

Most granite benefits from a penetrating sealer. A simple test: drip water on the surface — if it darkens the stone within a few minutes, it is time to reseal. Frequency depends on the stone; dense blacks may rarely need it, lighter and more porous stones need it more often.

## Stains and damage

Oil-based stains respond to a baking-soda poultice. Chips along edges and around sink cut-outs can usually be repaired — contact us before attempting fixes with hardware-store epoxies, which can permanently mark the surface.
MD,
            ],
            [
                'title' => 'Choosing Between Single and Double Tombstones',
                'category' => 'memorials',
                'excerpt' => 'The difference between single, double and family memorials — and how to choose the right one for your family.',
                'image' => 'images/portfolio/memorial-multi-tier-1600.webp',
                'published' => true,
                'body' => <<<'MD'
Families often ask whether to choose a single or a double tombstone. The decision is part practical, part personal.

## Single headstones

A single headstone marks one grave and commemorates one person. It is the most common choice, offers the widest range of shapes and sizes, and is the most economical.

## Double (companion) memorials

A double tombstone spans two graves — usually for spouses or close family members. The design may carry both names from the start, or be installed with one inscription and space left for the second later.

Families choose doubles because:

- the shared design symbolises a life lived together
- ordering once is often more economical than two separate memorials
- the inscriptions and styling match perfectly

## Family memorials

Larger multi-tier designs can mark a family plot. These often include a grave surround, kerbing or a full slab covering the grave.

## Practical considerations

- **Cemetery rules** — some cemeteries restrict memorial size or require approval. Check first.
- **Cost** — a double is more than a single but generally less than two separate commissions.
- **Timing** — a double installed before both names are needed must be designed with the second inscription in mind from day one.

If you are unsure, tell us the family situation and the cemetery — we will walk you through the options without pressure.
MD,
            ],
        ];

        $drafts = [
            'Granite vs Other Countertop Materials' => 'kitchens',
            'Popular Kitchen Countertop Designs in Zimbabwe' => 'kitchens',
            'What Information Is Needed for a Tombstone?' => 'memorials',
            'Tombstone Materials: What Families Should Know' => 'memorials',
            'How Long Does a Custom Tombstone Take?' => 'memorials',
            'How to Maintain Granite' => 'guides',
            'Modern vs Traditional Tombstone Designs' => 'memorials',
            'Questions to Ask Before Ordering a Tombstone' => 'memorials',
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(
                ['title' => $post['title']],
                [
                    'slug' => Str::slug($post['title']),
                    'category' => $post['category'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'image' => $post['image'],
                    'is_published' => $post['published'],
                    'published_at' => now()->subDays(random_int(3, 30)),
                ]
            );
        }

        foreach ($drafts as $title => $category) {
            Post::firstOrCreate(
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'category' => $category,
                    'body' => "Draft outline — complete this article before publishing.\n\n## Suggested sections\n\n- Introduction\n- Key considerations\n- Practical guidance\n- How Granitestoneworks can help",
                    'is_published' => false,
                    'published_at' => null,
                ]
            );
        }
    }
}
