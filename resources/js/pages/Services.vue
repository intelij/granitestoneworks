<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Check } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import ProcessSteps from '@/components/site/ProcessSteps.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import Seo from '@/components/site/Seo.vue';
import { kitchens, memorials } from '@/routes';
import { create as quoteCreate } from '@/routes/quote';
import type { ProcessStep, SeoMeta, ServiceInfo } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    services: ServiceInfo[];
    process: ProcessStep[];
}>();

const serviceLinks: Record<string, () => string> = {
    'kitchen-countertops': () => kitchens().url,
    'tombstones-memorials': () => memorials().url,
    'custom-stonework': () => quoteCreate().url,
};
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Our services"
        title="Stone fabrication &amp; installation services"
        subtitle="Granite kitchen tops, countertops, vanities, tombstones, memorials and custom stonework — fabricated and installed across Zimbabwe."
        image="/images/portfolio/kitchen-grey-pendants-1600.webp"
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="space-y-10">
                <article
                    v-for="service in services"
                    :key="service.slug"
                    v-reveal
                    class="grid gap-8 rounded-2xl border border-stoneline bg-white p-7 sm:p-10 lg:grid-cols-[1fr_1.2fr]"
                >
                    <div>
                        <p
                            class="text-xs font-semibold tracking-[0.2em] text-bronze-700 uppercase"
                        >
                            {{ service.name }}
                        </p>
                        <h2
                            class="mt-2 font-display text-2xl font-semibold text-ink-950"
                        >
                            {{ service.name }}
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-ink-600">
                            {{ service.summary }}
                        </p>
                        <Link
                            v-if="serviceLinks[service.slug]"
                            :href="serviceLinks[service.slug]()"
                            class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase hover:text-bronze-800"
                        >
                            Learn more <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>
                    <ul class="grid gap-x-6 gap-y-2.5 sm:grid-cols-2">
                        <li
                            v-for="item in service.items"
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
                </article>
            </div>
        </div>
    </section>

    <ProcessSteps
        :steps="process"
        dark
        subtitle="From first enquiry to final installation — a clear process for customers in Zimbabwe and abroad."
    />

    <CtaBand />
</template>
