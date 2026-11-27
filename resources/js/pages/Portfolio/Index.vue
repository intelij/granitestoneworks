<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Lightbox from '@/components/site/Lightbox.vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import { index, show } from '@/routes/portfolio';
import type { SeoMeta, SiteProject } from '@/types/site';

const props = defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    projects: SiteProject[];
    activeCategory: string | null;
}>();

const categories = [
    { value: null, label: 'All work' },
    { value: 'kitchen', label: 'Kitchen tops' },
    { value: 'memorial', label: 'Tombstones & memorials' },
    { value: 'other', label: 'Other stonework' },
];

const select = (category: string | null) => {
    router.get(
        index({ query: category ? { category } : {} }).url,
        {},
        { preserveState: true, preserveScroll: true },
    );
};

const lightboxSrc = ref<string | null>(null);
const lightboxAlt = ref('');
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Portfolio"
        title="Our work &amp; design inspiration"
        subtitle="Granite kitchen tops, tombstones, memorials and custom stonework. Some images are design inspiration — actual stone availability and final appearance may vary."
        image="/images/portfolio/kitchen-white-granite-1600.webp"
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">
            <!-- Filters -->
            <div
                v-reveal
                class="flex flex-wrap gap-2"
                role="group"
                aria-label="Filter by category"
            >
                <button
                    v-for="cat in categories"
                    :key="cat.label"
                    type="button"
                    :class="[
                        'rounded-full px-5 py-2.5 text-xs font-semibold tracking-[0.12em] uppercase transition-colors',
                        props.activeCategory === cat.value
                            ? 'bg-ink-900 text-ivory'
                            : 'border border-ink-200 text-ink-700 hover:border-bronze-400 hover:text-bronze-700',
                    ]"
                    :aria-pressed="props.activeCategory === cat.value"
                    @click="select(cat.value)"
                >
                    {{ cat.label }}
                </button>
            </div>

            <!-- Grid -->
            <div
                v-if="props.projects.length"
                class="mt-10 columns-1 gap-5 sm:columns-2 lg:columns-3 [&>*]:mb-5"
            >
                <article
                    v-for="project in props.projects"
                    :key="project.slug"
                    v-reveal
                    class="break-inside-avoid"
                >
                    <div
                        class="group relative overflow-hidden rounded-2xl bg-ink-900"
                    >
                        <button
                            type="button"
                            class="block w-full cursor-zoom-in"
                            :aria-label="`Enlarge image: ${project.title}`"
                            @click="
                                ((lightboxSrc = project.image_url),
                                (lightboxAlt = project.title))
                            "
                        >
                            <img
                                :src="project.image_url"
                                :alt="project.title"
                                loading="lazy"
                                class="w-full object-cover transition-transform duration-700 group-hover:scale-105"
                            />
                        </button>
                        <span
                            v-if="project.is_inspiration"
                            class="absolute top-3 left-3 rounded-full bg-paper/90 px-2.5 py-1 text-[10px] font-semibold tracking-[0.12em] text-ink-800 uppercase"
                        >
                            Design inspiration
                        </span>
                        <div
                            class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/90 to-transparent p-4 pt-10"
                        >
                            <p
                                class="text-[10px] font-semibold tracking-[0.16em] text-bronze-300 uppercase"
                            >
                                {{ project.style ?? 'Stonework' }}
                            </p>
                            <h2
                                class="mt-1 font-display text-lg font-medium text-ivory"
                            >
                                {{ project.title }}
                            </h2>
                            <div class="mt-2 flex gap-4">
                                <Link
                                    :href="show({ project: project.slug }).url"
                                    class="text-[11px] font-semibold tracking-[0.12em] text-ivory/80 uppercase hover:text-ivory"
                                >
                                    View details
                                </Link>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <p v-else class="mt-12 text-center text-sm text-ink-500">
                No projects in this category yet. Please check back soon.
            </p>

            <p class="mt-10 text-center text-xs leading-relaxed text-ink-500">
                Images marked “Design inspiration” are example designs rather
                than completed Granitestoneworks projects. Actual stone
                availability and appearance may vary.
            </p>
        </div>
    </section>

    <CtaBand
        title="Seen something you like?"
        subtitle="Enquire about a similar design and we'll prepare a quotation."
    />

    <Lightbox
        :src="lightboxSrc"
        :alt="lightboxAlt"
        @close="lightboxSrc = null"
    />
</template>
