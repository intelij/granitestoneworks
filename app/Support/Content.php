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
                'summary' => 'Granite kitchen tops, islands, waterfall edges, vanities and custom interior surfaces, each measured, fabricated and installed with care.',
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
                'summary' => 'Dignified granite memorials including single and double tombstones, family memorials, grave surrounds, engraving and portrait etching.',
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
                'summary' => 'Bespoke stone fabrication for homes and businesses, including reception counters, feature surfaces and architectural stonework.',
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
            ['step' => 'Send us your requirements', 'detail' => 'Share your project details, measurements, plans or photos by WhatsApp, email or the quote form.'],
            ['step' => 'Discuss your preferred design', 'detail' => 'We talk through stone choices, edge profiles, designs and finishes together.'],
            ['step' => 'Receive a quotation', 'detail' => 'You get a clear written quotation covering stone, fabrication and installation.'],
            ['step' => 'Approve the design', 'detail' => 'You confirm the final design and details before any cutting begins.'],
            ['step' => 'Fabrication begins', 'detail' => 'After the agreed deposit, your stone is cut, shaped and polished in our workshop.'],
            ['step' => 'Installation is completed', 'detail' => 'Our team installs and finishes the work carefully on site.'],
            ['step' => 'Receive completion photos', 'detail' => 'We send photographs and video of the finished work, wherever you are in the world.'],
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
            ['q' => 'Where is Granitestoneworks based?', 'a' => 'Granitestoneworks is a granite fabrication company based in Harare, Zimbabwe. We serve customers across the country and work with Zimbabweans living overseas who need kitchen tops, countertops or memorials made back home.'],
            ['q' => 'Can I order a tombstone or kitchen top while living overseas?', 'a' => 'Yes. Many of our customers order granite work from the UK, South Africa, Australia, the USA, Canada and New Zealand. You send us measurements, plans or photos, approve the design and quotation remotely, and we send you photographs and video of the completed work once it is installed.'],
            ['q' => 'How do I get a quotation?', 'a' => 'Request a quotation through the Request a Quote form or message us on WhatsApp. Include measurements or drawings, photos of the space or site, your preferred granite and your location, and we will respond with a clear written quotation covering stone, fabrication and installation.'],
            ['q' => 'How much do granite kitchen tops and tombstones cost in Zimbabwe?', 'a' => 'Every project is priced individually. The cost of a granite kitchen top or tombstone depends on the stone you choose, the size and thickness of the slab, edge profiles, cut-outs and engraving. Send us your measurements and design and we will prepare a detailed written quotation.'],
            ['q' => 'What granite colours are available?', 'a' => 'We fabricate granite in a wide range of colours including black, grey, white, cream, brown and multi-colour patterns. Availability varies, so contact us to confirm which stones are currently available for your kitchen countertop, vanity or memorial project.'],
            ['q' => 'Do you deliver and install the stonework?', 'a' => 'Yes. Measurement, fabrication, delivery and professional installation are all part of our service. Your stone is cut and polished in our workshop, then installed and finished carefully on site by our team.'],
            ['q' => 'Can you engrave portraits and custom designs on tombstones?', 'a' => 'Yes. We engrave names, dates, epitaphs, religious symbols, portraits and custom artwork on granite tombstones, headstones and memorials. For portrait engraving we will ask for the clearest photograph you have of your loved one.'],
            ['q' => 'How long does a granite project take?', 'a' => 'Lead time depends on the stone, the design and our current workload. Custom kitchen countertops and memorials both take time to fabricate properly, so share your required dates early and we will give you an honest, realistic timeframe.'],
            ['q' => 'Which areas of Zimbabwe do you serve?', 'a' => 'We take on projects across Zimbabwe, including Harare, Bulawayo, Mutare, Gweru, Masvingo, Chitungwiza, Marondera, Kwekwe and Kadoma. Tell us your project location when you enquire so we can plan measurement, delivery and installation.'],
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
