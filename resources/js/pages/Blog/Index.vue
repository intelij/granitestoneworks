<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import { show } from '@/routes/blog';
import type { SeoMeta, SitePost } from '@/types/site';

interface Paginated {
    data: SitePost[];
    links: { url: string | null; label: string; active: boolean }[];
}

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    posts: Paginated;
}>();
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Guides &amp; resources"
        title="Stonework guides for Zimbabwe"
        subtitle="Practical advice on granite kitchen tops, tombstones, memorials, caring for stone and ordering from overseas."
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="post in posts.data"
                    :key="post.slug"
                    v-reveal
                    :href="show({ post: post.slug }).url"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-stoneline bg-white transition-colors hover:border-bronze-300"
                >
                    <div
                        v-if="post.image_url"
                        class="aspect-[16/9] overflow-hidden"
                    >
                        <img
                            :src="post.image_url"
                            :alt="post.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p
                            class="text-[10px] font-semibold tracking-[0.16em] text-bronze-700 uppercase"
                        >
                            {{ post.category }}
                        </p>
                        <h2
                            class="mt-2.5 font-display text-lg leading-snug font-semibold text-ink-950 group-hover:text-bronze-800"
                        >
                            {{ post.title }}
                        </h2>
                        <p
                            v-if="post.excerpt"
                            class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink-600"
                        >
                            {{ post.excerpt }}
                        </p>
                        <p
                            v-if="post.published_at"
                            class="mt-4 text-xs text-ink-400"
                        >
                            {{
                                new Date(post.published_at).toLocaleDateString(
                                    'en-GB',
                                    {
                                        day: 'numeric',
                                        month: 'long',
                                        year: 'numeric',
                                    },
                                )
                            }}
                        </p>
                    </div>
                </Link>
            </div>

            <nav
                v-if="posts.links.length > 3"
                class="mt-10 flex flex-wrap justify-center gap-2"
                aria-label="Pagination"
            >
                <Link
                    v-for="link in posts.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    v-html="link.label"
                    :class="[
                        'rounded-full border px-4 py-2 text-xs font-semibold',
                        link.active
                            ? 'border-ink-900 bg-ink-900 text-ivory'
                            : link.url
                              ? 'border-ink-200 text-ink-700 hover:border-bronze-400'
                              : 'border-ink-100 text-ink-300',
                    ]"
                    :aria-disabled="!link.url"
                />
            </nav>
        </div>
    </section>

    <CtaBand />
</template>
