<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import StoneCard from '@/components/site/StoneCard.vue';
import { index } from '@/routes/stones';
import type { SeoMeta, SiteStone } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    stones: SiteStone[];
    colours: string[];
    activeColour: string | null;
}>();

const select = (colour: string | null) => {
    router.get(
        index({ query: colour ? { colour } : {} }).url,
        {},
        { preserveState: true, preserveScroll: true },
    );
};
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Stone collection"
        title="Granite &amp; natural stone"
        subtitle="Black, white, grey, cream, brown and veined stones for kitchen tops, countertops and memorials."
        image="/images/stones/classic-vein-1600.webp"
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div
                v-reveal
                class="flex flex-wrap gap-2"
                role="group"
                aria-label="Filter by colour"
            >
                <button
                    type="button"
                    :class="[
                        'rounded-full px-5 py-2.5 text-xs font-semibold tracking-[0.12em] uppercase transition-colors',
                        activeColour === null
                            ? 'bg-ink-900 text-ivory'
                            : 'border border-ink-200 text-ink-700 hover:border-bronze-400 hover:text-bronze-700',
                    ]"
                    :aria-pressed="activeColour === null"
                    @click="select(null)"
                >
                    All
                </button>
                <button
                    v-for="colour in colours"
                    :key="colour"
                    type="button"
                    :class="[
                        'rounded-full px-5 py-2.5 text-xs font-semibold tracking-[0.12em] uppercase transition-colors',
                        activeColour === colour
                            ? 'bg-ink-900 text-ivory'
                            : 'border border-ink-200 text-ink-700 hover:border-bronze-400 hover:text-bronze-700',
                    ]"
                    :aria-pressed="activeColour === colour"
                    @click="select(colour)"
                >
                    {{ colour }}
                </button>
            </div>

            <div
                v-if="stones.length"
                class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            >
                <StoneCard
                    v-for="stone in stones"
                    :key="stone.slug"
                    v-reveal
                    :stone="stone"
                />
            </div>
            <p v-else class="mt-12 text-center text-sm text-ink-500">
                No stones match this filter.
            </p>

            <p class="mt-10 text-center text-xs leading-relaxed text-ink-500">
                Available options may vary. Contact us to confirm current
                availability, as natural stone varies from slab to slab and
                photographs are indicative only.
            </p>
        </div>
    </section>

    <CtaBand
        title="Found a stone you like?"
        subtitle="Tell us which stone caught your eye and we'll confirm availability and prepare a quotation."
    />
</template>
