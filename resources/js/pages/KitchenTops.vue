<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Check, Ruler } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import PortfolioCard from '@/components/site/PortfolioCard.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import Seo from '@/components/site/Seo.vue';
import StoneCard from '@/components/site/StoneCard.vue';
import { index as stonesIndex } from '@/routes/stones';
import { create as quoteCreate } from '@/routes/quote';
import type { SeoMeta, SiteProject, SiteStone } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    projects: SiteProject[];
    stones: SiteStone[];
    whatsIncluded: string[];
}>();

const applications = [
    'Granite kitchen countertops & tops',
    'Kitchen islands & waterfall edges',
    'Breakfast counters & bar counters',
    'Vanity tops & bathroom countertops',
    'Reception & office countertops',
    'Fireplace surrounds',
    'Stone splashbacks',
    'Custom stone surfaces',
];
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Kitchen &amp; interior stonework"
        title="Granite kitchen tops &amp; countertops in Zimbabwe"
        subtitle="Premium granite kitchen tops, islands and waterfall-edge countertops, measured precisely, fabricated carefully and installed professionally."
        image="/images/portfolio/kitchen-marble-island-1600.webp"
    />

    <!-- Intro + applications -->
    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                <div
                    v-reveal
                    class="space-y-5 text-base leading-relaxed text-ink-600"
                >
                    <h2
                        class="font-display text-2xl font-semibold text-ink-950 sm:text-3xl"
                    >
                        A kitchen top that works as hard as it looks.
                    </h2>
                    <p>
                        Granite is one of the most durable materials you can put
                        in a kitchen. It is heat-resistant, scratch-resistant
                        and beautiful for decades. We fabricate granite kitchen
                        tops to your exact measurements, with your choice of
                        edge profile, cut-outs and finish.
                    </p>
                    <p>
                        Every project starts with careful measurement and a
                        conversation about how you use your kitchen. From a
                        compact counter in Harare to a full island with a
                        waterfall edge, we fabricate each top to fit properly
                        and install it carefully.
                    </p>
                    <Link
                        :href="
                            quoteCreate({
                                query: { service: 'kitchen-countertop' },
                            }).url
                        "
                        class="inline-flex rounded-full bg-ink-900 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ivory uppercase transition-colors hover:bg-bronze-700"
                    >
                        Request a Kitchen Quote
                    </Link>
                </div>
                <div
                    v-reveal
                    class="rounded-2xl border border-stoneline bg-ivory p-7"
                >
                    <h3 class="font-display text-lg font-semibold text-ink-950">
                        What we fabricate
                    </h3>
                    <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
                        <li
                            v-for="item in applications"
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

    <!-- What's included -->
    <section class="border-y border-stoneline bg-ink-900">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div v-reveal>
                    <p
                        class="flex items-center gap-2 text-xs font-semibold tracking-[0.24em] text-bronze-300 uppercase"
                    >
                        <Ruler class="h-4 w-4" aria-hidden="true" />
                        Measured. Fabricated. Installed.
                    </p>
                    <h2
                        class="mt-4 font-display text-3xl font-semibold tracking-tight text-balance text-ivory sm:text-4xl"
                    >
                        Every detail, from measurement to final polish.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-ivory/65">
                        Edge profiles, sink and hob cut-outs, splashbacks and
                        finishing are all discussed with you before fabrication
                        begins.
                    </p>
                </div>
                <ul v-reveal class="grid gap-3 sm:grid-cols-2">
                    <li
                        v-for="item in whatsIncluded"
                        :key="item"
                        class="flex items-start gap-2.5 rounded-xl border border-ivory/10 bg-ink-800/60 p-4 text-sm text-ivory/80"
                    >
                        <Check
                            class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            aria-hidden="true"
                        />
                        {{ item }}
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Designs -->
    <section v-if="projects.length" class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="Designs"
                title="Kitchen top designs &amp; inspiration"
                subtitle="Example designs and design inspiration. Actual stone availability and final appearance may vary."
                align="center"
            />
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <PortfolioCard
                    v-for="project in projects"
                    :key="project.slug"
                    v-reveal
                    :project="project"
                />
            </div>
        </div>
    </section>

    <!-- Stones -->
    <section v-if="stones.length" class="border-t border-stoneline bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <SectionHeading
                    eyebrow="Materials"
                    title="Granite &amp; stone options"
                    subtitle="A selection of stones suited to kitchen tops and countertops. Contact us to confirm current availability."
                />
                <Link
                    :href="stonesIndex().url"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                >
                    Stone collection <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <StoneCard
                    v-for="stone in stones"
                    :key="stone.slug"
                    v-reveal
                    :stone="stone"
                />
            </div>
        </div>
    </section>

    <CtaBand
        title="Ready for a kitchen that lasts?"
        subtitle="Send us your measurements, plans or photos and we'll prepare a quotation for your granite kitchen top."
        whatsapp-context="kitchen"
    />
</template>
