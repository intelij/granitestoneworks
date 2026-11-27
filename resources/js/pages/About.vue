<script setup lang="ts">
import { Check } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import Seo from '@/components/site/Seo.vue';
import type { SeoMeta } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
}>();

const values = [
    {
        title: 'Craftsmanship first',
        detail: 'Every slab is measured, cut, edged and polished with attention to detail — because stone should outlast trends.',
    },
    {
        title: 'Respectful service',
        detail: 'From a kitchen renovation to a family memorial, we treat every project — and every customer — with care and respect.',
    },
    {
        title: 'Zimbabwean roots',
        detail: 'A Zimbabwean business serving homes and families across the country, and Zimbabweans living abroad.',
    },
    {
        title: 'Clear communication',
        detail: 'Straightforward quotations, honest advice and regular updates — including for customers coordinating from overseas.',
    },
];

const commitments = [
    'Careful measurement before fabrication begins',
    'Stone selected for durability and appearance',
    'Precision cutting, edging and polishing',
    'Professional installation and finishing',
    'Clear quotations with no invented extras',
    'Progress updates for remote customers',
];
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="About us"
        title="Premium stonework, crafted with care in Zimbabwe."
        subtitle="Granitestoneworks is a Zimbabwean stone fabrication company specialising in granite kitchen tops, countertops and memorial stonework."
        image="/images/stones/grey-grain-1600.webp"
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-start">
                <div
                    v-reveal
                    class="space-y-5 text-base leading-relaxed text-ink-600"
                >
                    <p>
                        Stone is permanent. A granite kitchen top becomes the
                        centre of family life; a memorial becomes a lasting
                        tribute to someone who mattered. We believe work like
                        this deserves craftsmanship, patience and respect.
                    </p>
                    <p>
                        Our work covers the full life of a project: discussing
                        your requirements, helping you choose the right stone
                        and design, fabricating each piece to measure, and
                        installing it carefully in your home or at the site
                        where it will stand.
                    </p>
                    <p>
                        We serve customers across Zimbabwe — and Zimbabweans
                        living abroad who need a trusted team on the ground to
                        complete work for parents, grandparents, family homes
                        and memorials.
                    </p>
                </div>
                <div
                    v-reveal
                    class="rounded-2xl border border-stoneline bg-ivory p-7"
                >
                    <h2 class="font-display text-xl font-semibold text-ink-950">
                        Our commitments
                    </h2>
                    <ul class="mt-5 space-y-3">
                        <li
                            v-for="item in commitments"
                            :key="item"
                            class="flex items-start gap-2.5 text-sm text-ink-700"
                        >
                            <Check
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-600"
                                aria-hidden="true"
                            />
                            {{ item }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-stoneline bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="What guides us"
                title="How we work"
                align="center"
            />
            <div class="mt-12 grid gap-8 sm:grid-cols-2">
                <div
                    v-for="value in values"
                    :key="value.title"
                    v-reveal
                    class="rounded-2xl border border-stoneline bg-white p-7"
                >
                    <h3 class="font-display text-lg font-semibold text-ink-950">
                        {{ value.title }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-ink-600">
                        {{ value.detail }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <CtaBand
        title="Let's discuss your stonework project"
        subtitle="Kitchen tops, countertops, memorials and custom stonework — request a quote and we'll take it from there."
    />
</template>
