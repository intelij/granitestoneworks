<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Check, MessageCircle } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import DiasporaSection from '@/components/site/DiasporaSection.vue';
import FaqAccordion from '@/components/site/FaqAccordion.vue';
import PortfolioCard from '@/components/site/PortfolioCard.vue';
import ProcessSteps from '@/components/site/ProcessSteps.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import Seo from '@/components/site/Seo.vue';
import StoneCard from '@/components/site/StoneCard.vue';
import { kitchens, memorials } from '@/routes';
import { index as blogIndex, show as postShow } from '@/routes/blog';
import {
    index as portfolioIndex,
    show as projectShow,
} from '@/routes/portfolio';
import { index as stonesIndex } from '@/routes/stones';
import { create as quoteCreate } from '@/routes/quote';
import { useWhatsApp } from '@/composables/useWhatsApp';
import type {
    FaqItem,
    ProcessStep,
    SeoMeta,
    ServiceInfo,
    SitePost,
    SiteProject,
    SiteStone,
    SiteTestimonial,
} from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    featuredProjects: SiteProject[];
    featuredMemorials: SiteProject[];
    featuredStones: SiteStone[];
    testimonials: SiteTestimonial[];
    latestPosts: SitePost[];
    services: ServiceInfo[];
    faqs: FaqItem[];
    process: ProcessStep[];
}>();

const { whatsappUrl, isConfigured } = useWhatsApp();

const pillars = [
    {
        title: 'Quality Craftsmanship',
        detail: 'Precision fabrication and careful finishing on every surface and memorial.',
    },
    {
        title: 'Personalised Designs',
        detail: 'Stonework designed around your requirements, space and preferences.',
    },
    {
        title: 'Built to Last',
        detail: 'Stone selected and fabricated for long-term use in Zimbabwean homes.',
    },
    {
        title: 'Professional Installation',
        detail: 'Careful installation and finishing, from measurement to final polish.',
    },
    {
        title: 'Zimbabwean Service',
        detail: 'Local craftsmanship serving customers at home and abroad.',
    },
];

const serviceLinks: Record<string, () => string> = {
    'kitchen-countertops': () => kitchens().url,
    'tombstones-memorials': () => memorials().url,
    'custom-stonework': () => quoteCreate().url,
};
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <!-- Hero -->
    <section
        class="relative flex min-h-[92vh] items-end overflow-hidden bg-ink-950"
    >
        <img
            src="/images/portfolio/kitchen-waterfall-island-1600.webp"
            alt="Granite kitchen island with waterfall edge"
            fetchpriority="high"
            class="absolute inset-0 h-full w-full object-cover opacity-60"
        />
        <div
            class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-ink-950/10"
            aria-hidden="true"
        />
        <div
            class="relative mx-auto w-full max-w-7xl px-4 pt-28 pb-16 sm:px-6 sm:pb-24 lg:px-8"
        >
            <div v-reveal class="max-w-3xl">
                <p
                    class="text-xs font-semibold tracking-[0.28em] text-bronze-300 uppercase"
                >
                    Granite &amp; Memorial Stonework in Zimbabwe
                </p>
                <h1
                    class="mt-5 font-display text-5xl font-semibold tracking-tight text-balance text-ivory sm:text-6xl lg:text-7xl"
                >
                    Crafted in Stone.<br />Made to Last.
                </h1>
                <p
                    class="mt-6 max-w-xl text-lg leading-relaxed text-ivory/80 sm:text-xl"
                >
                    Premium granite kitchen tops, countertops and memorial
                    stonework crafted with care in Zimbabwe.
                </p>
                <div
                    class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center"
                >
                    <Link
                        :href="quoteCreate().url"
                        class="rounded-full bg-bronze-500 px-8 py-4 text-center text-xs font-semibold tracking-[0.18em] text-ink-950 uppercase transition-colors hover:bg-bronze-400"
                    >
                        Request a Quote
                    </Link>
                    <Link
                        :href="portfolioIndex().url"
                        class="rounded-full border border-ivory/40 px-8 py-4 text-center text-xs font-semibold tracking-[0.18em] text-ivory uppercase transition-colors hover:border-ivory hover:bg-ivory/10"
                    >
                        Explore Our Work
                    </Link>
                    <a
                        v-if="isConfigured"
                        :href="whatsappUrl('general') ?? '#'"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-2 px-4 py-4 text-xs font-semibold tracking-[0.18em] text-ivory/80 uppercase transition-colors hover:text-bronze-300"
                    >
                        <MessageCircle class="h-4 w-4" />
                        WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction -->
    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div v-reveal>
                    <p
                        class="text-xs font-semibold tracking-[0.22em] text-bronze-700 uppercase"
                    >
                        Granitestoneworks
                    </p>
                    <h2
                        class="mt-3 font-display text-3xl font-semibold tracking-tight text-balance text-ink-950 sm:text-4xl"
                    >
                        Stonework for the spaces and memories that matter most.
                    </h2>
                </div>
                <div
                    v-reveal
                    class="space-y-4 text-base leading-relaxed text-ink-600"
                >
                    <p>
                        We fabricate and install premium granite kitchen tops,
                        countertops, islands and custom stone surfaces, and we
                        craft dignified tombstones and memorials for families
                        across Zimbabwe.
                    </p>
                    <p>
                        Whether you are in Harare, Bulawayo or living overseas,
                        we make it straightforward to discuss your design,
                        receive a quotation and see your project through to
                        completion.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="border-y border-stoneline bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="What we do"
                title="Our services"
                subtitle="From kitchens to lasting memorials, every piece is measured, cut and finished with care."
                align="center"
            />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <article
                    v-for="service in services"
                    :key="service.slug"
                    v-reveal
                    class="flex flex-col rounded-2xl border border-stoneline bg-white p-7"
                >
                    <h3 class="font-display text-xl font-semibold text-ink-950">
                        {{ service.name }}
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink-600">
                        {{ service.summary }}
                    </p>
                    <ul class="mt-5 space-y-2">
                        <li
                            v-for="item in service.items.slice(0, 6)"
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
                    <component
                        :is="serviceLinks[service.slug] ? Link : 'span'"
                        v-if="serviceLinks[service.slug]"
                        :href="serviceLinks[service.slug]()"
                        class="mt-6 inline-flex items-center gap-1.5 pt-2 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase transition-colors hover:text-bronze-800"
                    >
                        Learn more <ArrowRight class="h-3.5 w-3.5" />
                    </component>
                </article>
            </div>
        </div>
    </section>

    <!-- Featured kitchen work -->
    <section v-if="featuredProjects.length" class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <SectionHeading
                    eyebrow="Kitchen tops"
                    title="Featured kitchen &amp; countertop designs"
                    subtitle="Example designs and design inspiration for granite kitchen tops, islands and waterfall edges."
                />
                <Link
                    :href="kitchens().url"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                >
                    Kitchen countertops <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <PortfolioCard
                    v-for="(project, i) in featuredProjects"
                    :key="project.slug"
                    v-reveal
                    :project="project"
                    :eager="i < 3"
                />
            </div>
        </div>
    </section>

    <!-- Featured memorial work -->
    <section v-if="featuredMemorials.length" class="bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <SectionHeading
                    eyebrow="Memorials"
                    title="A lasting tribute to those who matter most"
                    subtitle="Dignified tombstone and memorial designs, crafted with care and respect."
                />
                <Link
                    :href="memorials().url"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                >
                    Tombstones &amp; memorials
                    <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <PortfolioCard
                    v-for="project in featuredMemorials"
                    :key="project.slug"
                    v-reveal
                    :project="project"
                />
            </div>
        </div>
    </section>

    <!-- Stone collection -->
    <section
        v-if="featuredStones.length"
        class="border-y border-stoneline bg-paper"
    >
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <SectionHeading
                    eyebrow="Materials"
                    title="The stone collection"
                    subtitle="Granite and natural stone options for kitchens, bathrooms and memorials. Availability may vary, so contact us to confirm."
                />
                <Link
                    :href="stonesIndex().url"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                >
                    View all stones <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <StoneCard
                    v-for="stone in featuredStones"
                    :key="stone.slug"
                    v-reveal
                    :stone="stone"
                />
            </div>
        </div>
    </section>

    <!-- Why choose -->
    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="Why us"
                title="Why choose Granitestoneworks?"
                align="center"
            />
            <div
                class="mx-auto mt-12 grid max-w-4xl gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3"
            >
                <div v-for="pillar in pillars" :key="pillar.title" v-reveal>
                    <h3 class="font-display text-lg font-semibold text-ink-950">
                        {{ pillar.title }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-600">
                        {{ pillar.detail }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <DiasporaSection />

    <ProcessSteps
        :steps="process"
        subtitle="A clear, straightforward process, the same whether you are in Zimbabwe or overseas."
    />

    <!-- Testimonials -->
    <section v-if="testimonials.length" class="bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="Testimonials"
                title="What our customers say"
                align="center"
            />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <figure
                    v-for="testimonial in testimonials"
                    :key="testimonial.name"
                    v-reveal
                    class="rounded-2xl border border-stoneline bg-white p-7"
                >
                    <blockquote
                        class="text-sm leading-relaxed text-ink-700 italic"
                    >
                        “{{ testimonial.quote }}”
                    </blockquote>
                    <figcaption
                        class="mt-5 text-xs font-semibold tracking-[0.14em] text-ink-900 uppercase"
                    >
                        {{ testimonial.name }}
                        <span
                            v-if="testimonial.location"
                            class="font-normal text-ink-500 normal-case"
                        >
                            — {{ testimonial.location }}
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <FaqAccordion
        :faqs="faqs"
        title="Frequently asked questions"
        subtitle="Everything you need to know about our granite kitchen tops, tombstones, fabrication, installation and ordering from abroad."
    />

    <!-- Latest posts -->
    <section
        v-if="latestPosts.length"
        class="border-t border-stoneline bg-paper"
    >
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <SectionHeading
                    eyebrow="Guides"
                    title="Guides &amp; resources"
                    subtitle="Practical advice on granite, countertops, tombstones and ordering from overseas."
                />
                <Link
                    :href="blogIndex().url"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                >
                    All guides <ArrowRight class="h-3.5 w-3.5" />
                </Link>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <Link
                    v-for="post in latestPosts"
                    :key="post.slug"
                    v-reveal
                    :href="postShow({ post: post.slug }).url"
                    class="group rounded-2xl border border-stoneline bg-white p-6 transition-colors hover:border-bronze-300"
                >
                    <p
                        class="text-[10px] font-semibold tracking-[0.16em] text-bronze-700 uppercase"
                    >
                        {{ post.category }}
                    </p>
                    <h3
                        class="mt-2.5 font-display text-lg leading-snug font-semibold text-ink-950 group-hover:text-bronze-800"
                    >
                        {{ post.title }}
                    </h3>
                    <p
                        v-if="post.excerpt"
                        class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink-600"
                    >
                        {{ post.excerpt }}
                    </p>
                </Link>
            </div>
        </div>
    </section>

    <CtaBand />
</template>
