<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, MessageCircle } from '@lucide/vue';
import { onMounted, ref } from 'vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Lightbox from '@/components/site/Lightbox.vue';
import PortfolioCard from '@/components/site/PortfolioCard.vue';
import Seo from '@/components/site/Seo.vue';
import { index } from '@/routes/portfolio';
import { create as quoteCreate } from '@/routes/quote';
import { useAnalytics } from '@/composables/useAnalytics';
import { useWhatsApp } from '@/composables/useWhatsApp';
import type { SeoMeta, SiteProject } from '@/types/site';

const props = defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    project: SiteProject;
    related: SiteProject[];
    categoryLabel: string;
}>();

const { whatsappUrl, isConfigured } = useWhatsApp();
const { trackEvent } = useAnalytics();

onMounted(() => {
    trackEvent('portfolio_view', { project: props.project.slug });
});

const enquiryMessage = `I would like to enquire about a design similar to "${props.project.title}".`;

const lightboxSrc = ref<string | null>(null);

const details = () =>
    [
        ['Category', props.categoryLabel],
        ['Style', props.project.style],
        ['Stone type', props.project.stone_type],
        ['Finish', props.project.finish],
        ['Location', props.project.location],
    ].filter(([, value]) => Boolean(value));
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 pt-10 pb-16 sm:px-6 lg:px-8">
            <Link
                :href="index().url"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-ink-500 uppercase transition-colors hover:text-bronze-700"
            >
                <ArrowLeft class="h-3.5 w-3.5" /> Back to portfolio
            </Link>

            <div class="mt-8 grid gap-10 lg:grid-cols-[1.4fr_1fr]">
                <div>
                    <button
                        type="button"
                        class="block w-full cursor-zoom-in overflow-hidden rounded-2xl"
                        :aria-label="`Enlarge image: ${project.title}`"
                        @click="lightboxSrc = project.image_url"
                    >
                        <img
                            :src="project.image_url"
                            :alt="project.title"
                            class="aspect-[4/3] w-full object-cover"
                        />
                    </button>
                    <div
                        v-if="project.gallery_urls?.length"
                        class="mt-4 grid grid-cols-3 gap-3"
                    >
                        <button
                            v-for="(img, i) in project.gallery_urls"
                            :key="i"
                            type="button"
                            class="cursor-zoom-in overflow-hidden rounded-xl"
                            :aria-label="`Enlarge gallery image ${i + 1}`"
                            @click="lightboxSrc = img"
                        >
                            <img
                                :src="img"
                                :alt="`${project.title} — image ${i + 1}`"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            />
                        </button>
                    </div>
                </div>

                <div>
                    <p
                        class="text-xs font-semibold tracking-[0.2em] text-bronze-700 uppercase"
                    >
                        {{ categoryLabel }}
                    </p>
                    <h1
                        class="mt-3 font-display text-3xl font-semibold tracking-tight text-balance text-ink-950 sm:text-4xl"
                    >
                        {{ project.title }}
                    </h1>
                    <p
                        v-if="project.is_inspiration"
                        class="mt-4 rounded-xl border border-bronze-200 bg-bronze-50 px-4 py-3 text-xs leading-relaxed text-bronze-800"
                    >
                        Design inspiration — this is an example design rather
                        than a completed Granitestoneworks project. Actual stone
                        availability and final appearance may vary.
                    </p>
                    <p
                        v-if="project.description"
                        class="mt-5 text-base leading-relaxed text-ink-600"
                    >
                        {{ project.description }}
                    </p>

                    <dl
                        class="mt-7 divide-y divide-stoneline rounded-2xl border border-stoneline bg-white"
                    >
                        <div
                            v-for="[label, value] in details()"
                            :key="label"
                            class="flex items-center justify-between px-5 py-3.5"
                        >
                            <dt
                                class="text-xs font-semibold tracking-[0.14em] text-ink-500 uppercase"
                            >
                                {{ label }}
                            </dt>
                            <dd class="text-sm text-ink-900">{{ value }}</dd>
                        </div>
                    </dl>

                    <div class="mt-7 flex flex-col gap-3">
                        <Link
                            :href="
                                quoteCreate({
                                    query: { message: enquiryMessage },
                                }).url
                            "
                            class="rounded-full bg-ink-900 px-7 py-3.5 text-center text-xs font-semibold tracking-[0.16em] text-ivory uppercase transition-colors hover:bg-bronze-700"
                        >
                            Enquire About Similar Design
                        </Link>
                        <a
                            v-if="isConfigured"
                            :href="
                                whatsappUrl(
                                    'general',
                                    `Hello Granitestoneworks, ${enquiryMessage}`,
                                ) ?? '#'
                            "
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-ink-300 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ink-800 uppercase transition-colors hover:border-bronze-400 hover:text-bronze-700"
                        >
                            <MessageCircle class="h-4 w-4" /> WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section v-if="related.length" class="border-t border-stoneline bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-semibold text-ink-950">
                Related designs
            </h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <PortfolioCard
                    v-for="item in related"
                    :key="item.slug"
                    :project="item"
                />
            </div>
        </div>
    </section>

    <CtaBand />

    <Lightbox
        :src="lightboxSrc"
        :alt="project.title"
        @close="lightboxSrc = null"
    />
</template>
