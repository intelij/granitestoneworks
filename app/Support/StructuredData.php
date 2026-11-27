<?php

namespace App\Support;

use App\Models\Post;

class StructuredData
{
    /**
     * LocalBusiness schema — only includes details that are actually configured.
     *
     * @return array<string, mixed>
     */
    public static function localBusiness(): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => config('site.name'),
            'description' => config('site.description'),
            'url' => url('/'),
            'image' => url('/images/og-default.webp'),
            'areaServed' => array_merge(
                ['Zimbabwe'],
                config('site.service_areas', [])
            ),
        ];

        if ($address = config('site.address')) {
            $postalAddress = array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $address['street'] ?? null,
                'addressLocality' => $address['city'] ?? null,
                'addressCountry' => 'ZW',
            ]);

            if (count($postalAddress) > 2) {
                $data['address'] = $postalAddress;
            }
        }

        if ($phone = config('site.phone')) {
            $data['telephone'] = $phone;
        }

        if ($email = config('site.email')) {
            $data['email'] = $email;
        }

        if ($hours = config('site.hours')) {
            $data['openingHours'] = $hours;
        }

        return $data;
    }

    /**
     * BreadcrumbList schema.
     *
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->map(fn (array $item, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ])->all(),
        ];
    }

    /**
     * Service schema.
     *
     * @return array<string, mixed>
     */
    public static function service(string $name, string $description, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $name,
            'description' => $description,
            'url' => $url,
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => config('site.name'),
                'url' => url('/'),
            ],
            'areaServed' => 'Zimbabwe',
        ];
    }

    /**
     * FAQPage schema from the shared FAQ list.
     *
     * @return array<string, mixed>
     */
    public static function faq(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect(Content::faqs())->map(fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ])->all(),
        ];
    }

    /**
     * Article schema for blog posts.
     *
     * @return array<string, mixed>
     */
    public static function article(Post $post): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'url' => route('blog.show', $post),
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => config('site.name'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('site.name'),
            ],
        ];
    }
}
