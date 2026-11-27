<?php

namespace App\Support;

class Content
{
    /**
     * Core service offerings shown across the site.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        return [
            [
                'slug' => 'kitchen-countertops',
                'name' => 'Kitchen & Interior Stonework',
                'summary' => 'Granite kitchen tops, islands, waterfall edges, vanities and custom interior surfaces — measured, fabricated and installed with care.',
                'items' => [
                    'Granite kitchen countertops and kitchen tops',
                    'Kitchen islands and waterfall-edge countertops',
                    'Breakfast counters and bar counters',
                    'Vanity tops and bathroom countertops',
                    'Reception and office countertops',
                    'Fireplace surrounds and custom stone surfaces',
                    'Stone splashbacks',
                ],
            ],
            [
                'slug' => 'tombstones-memorials',
                'name' => 'Tombstones & Memorials',
                'summary' => 'Dignified granite memorials — single and double tombstones, family memorials, grave surrounds, engraving and portrait etching.',
                'items' => [
                    'Single, double and family tombstones',
                    'Headstones, grave stones and memorial slabs',
                    'Grave surrounds and kerbing',
                    'Custom memorial designs',
                    'Engraving, names, dates and epitaphs',
                    'Portrait engraving and custom artwork',
                    'Memorial restoration and refurbishment',
                ],
            ],
            [
                'slug' => 'custom-stonework',
                'name' => 'Custom Stonework',
                'summary' => 'Bespoke stone fabrication for homes and businesses — reception counters, feature surfaces and architectural stonework.',
                'items' => [
                    'Reception and bar counters',
                    'Office countertops and boardroom surfaces',
                    'Feature walls and architectural stone',
                    'Custom-cut stone pieces',
                ],
            ],
        ];
    }

    /**
     * The working process, also used for diaspora remote ordering.
     *
     * @return array<int, array<string, string>>
     */
    public static function process(): array
    {
        return [
            ['step' => 'Send us your requirements', 'detail' => 'Share your project details, measurements, plans or photos — by WhatsApp, email or the quote form.'],
            ['step' => 'Discuss your preferred design', 'detail' => 'We talk through stone choices, edge profiles, designs and finishes together.'],
            ['step' => 'Receive a quotation', 'detail' => 'You get a clear written quotation covering stone, fabrication and installation.'],
            ['step' => 'Approve the design', 'detail' => 'You confirm the final design and details before any cutting begins.'],
            ['step' => 'Fabrication begins', 'detail' => 'After the agreed deposit, your stone is cut, shaped and polished in our workshop.'],
            ['step' => 'Installation is completed', 'detail' => 'Our team installs and finishes the work carefully on site.'],
            ['step' => 'Receive completion photos', 'detail' => 'We send photographs and video of the finished work — wherever you are in the world.'],
        ];
    }

    /**
     * Frequently asked questions — also rendered as FAQ structured data.
     *
     * @return array<int, array<string, string>>
     */
    public static function faqs(): array
    {
        return [
            ['q' => 'Where is Granitestoneworks based?', 'a' => 'Granitestoneworks is based in Zimbabwe and serves customers across the country — including Harare, Bulawayo, Mutare, Gweru, Masvingo, Chitungwiza, Marondera, Kwekwe and Kadoma — as well as Zimbabweans living abroad who need work done back home.'],
            ['q' => 'Can I order stonework while living overseas?', 'a' => 'Yes. Many of our customers live in the UK, South Africa, Australia, the USA, Canada and New Zealand. You can send measurements, plans or photos, approve a design and quotation remotely, and receive photographs and video of the completed work. Ask us about our remote ordering and project coordination process.'],
            ['q' => 'How do I get a quotation?', 'a' => 'Send us your requirements through the Request a Quote form, or message us on WhatsApp. Helpful details include measurements or drawings, photos of the space or site, your preferred stone and your location. We respond with a written quotation.'],
            ['q' => 'What granite colours are available?', 'a' => 'We work with a range of granites — blacks, greys, whites, creams, browns and multi-colour stones. Available options may vary; contact us to confirm current availability for your project.'],
            ['q' => 'Do you install the stonework?', 'a' => 'Yes — fabrication and professional installation are part of the service. We measure, fabricate, deliver and install, then finish the work on site.'],
            ['q' => 'Can you engrave portraits and custom designs on tombstones?', 'a' => 'Yes. We engrave names, dates, epitaphs, religious symbols, portrait images and custom artwork. For portrait work we will ask for the clearest photograph you have.'],
            ['q' => 'How long does a project take?', 'a' => 'Timing depends on the stone, the design and current workload. Custom memorials and kitchens both take time to do properly. Share your required dates early and we will tell you honestly what is achievable.'],
            ['q' => 'Do you work outside Harare?', 'a' => 'Yes — projects are undertaken across Zimbabwe. Tell us the project location when you enquire so we can plan measurement and installation.'],
        ];
    }

    /**
     * Countries offered in the quote form country selector.
     *
     * @return array<int, string>
     */
    public static function countries(): array
    {
        return [
            'Zimbabwe',
            'South Africa',
            'United Kingdom',
            'Australia',
            'United States',
            'Canada',
            'New Zealand',
            'Other',
        ];
    }

    /**
     * Service options offered in the quote form.
     *
     * @return array<int, array{value: string, label: string}>
     */
    public static function serviceOptions(): array
    {
        return [
            ['value' => 'kitchen-countertop', 'label' => 'Kitchen countertop / kitchen tops'],
            ['value' => 'kitchen-island', 'label' => 'Kitchen island / waterfall edge'],
            ['value' => 'vanity-bathroom', 'label' => 'Vanity / bathroom countertop'],
            ['value' => 'bar-reception', 'label' => 'Bar / reception / office counter'],
            ['value' => 'fireplace-custom', 'label' => 'Fireplace surround / custom surface'],
            ['value' => 'tombstone-memorial', 'label' => 'Tombstone / memorial'],
            ['value' => 'grave-surround', 'label' => 'Grave surround / kerbing'],
            ['value' => 'memorial-restoration', 'label' => 'Memorial restoration'],
            ['value' => 'other-stonework', 'label' => 'Other stonework'],
        ];
    }

    /**
     * WhatsApp deep link for a given message.
     */
    public static function whatsappUrl(?string $message = null): ?string
    {
        $number = config('site.whatsapp');

        if (empty($number)) {
            return null;
        }

        $number = preg_replace('/[^0-9]/', '', $number);
        $url = 'https://wa.me/'.$number;

        return $message === null ? $url : $url.'?text='.rawurlencode($message);
    }
}
