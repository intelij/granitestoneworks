<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, Globe } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import PortfolioCard from '@/components/site/PortfolioCard.vue';
import ProcessSteps from '@/components/site/ProcessSteps.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import Seo from '@/components/site/Seo.vue';
import { create as quoteCreate } from '@/routes/quote';
import type { ProcessStep, SeoMeta, SiteProject } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    projects: SiteProject[];
    memorialTypes: string[];
    engraving: string[];
    process: ProcessStep[];
}>();
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Tombstones &amp; memorials"
        title="Creating a lasting tribute to those who matter most."
        subtitle="Dignified granite tombstones, headstones and family memorials crafted with care in Zimbabwe — for families at home and abroad."
        image="/images/portfolio/memorial-traditional-cross-1600.webp"
    />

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
                        Honour their memory with something lasting.
                    </h2>
                    <p>
                        Choosing a memorial is a meaningful decision, and often
                        a difficult time. We take the process gently and
                        carefully — discussing the design with you, preparing
                        clear quotations, and crafting each piece with the
                        dignity it deserves.
                    </p>
                    <p>
                        We craft single and double headstones, family memorials,
                        grave surrounds and fully custom designs, with engraving
                        for names, dates, epitaphs, portraits and religious
                        symbols.
                    </p>
                    <Link
                        :href="
                            quoteCreate({
                                query: { service: 'tombstone-memorial' },
                            }).url
                        "
                        class="inline-flex rounded-full bg-ink-900 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ivory uppercase transition-colors hover:bg-bronze-700"
                    >
                        Enquire About a Memorial
                    </Link>
                </div>
                <div v-reveal class="grid gap-6">
                    <div
                        class="rounded-2xl border border-stoneline bg-ivory p-7"
                    >
                        <h3
                            class="font-display text-lg font-semibold text-ink-950"
                        >
                            Memorial types
                        </h3>
                        <ul class="mt-4 grid gap-2.5">
                            <li
                                v-for="item in memorialTypes"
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
                    <div
                        class="rounded-2xl border border-stoneline bg-ivory p-7"
                    >
                        <h3
                            class="font-display text-lg font-semibold text-ink-950"
                        >
                            Engraving &amp; finishes
                        </h3>
                        <ul class="mt-4 grid gap-2.5">
                            <li
                                v-for="item in engraving"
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
        </div>
    </section>

    <!-- Overseas families -->
    <section class="border-y border-stoneline bg-ink-900">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div v-reveal class="mx-auto max-w-3xl text-center">
                <p
                    class="flex items-center justify-center gap-2 text-xs font-semibold tracking-[0.24em] text-bronze-300 uppercase"
                >
                    <Globe class="h-4 w-4" aria-hidden="true" />
                    Arranging a memorial from overseas
                </p>
                <h2
                    class="mt-4 font-display text-3xl font-semibold tracking-tight text-balance text-ivory sm:text-4xl"
                >
                    You don't have to be in Zimbabwe to get this done.
                </h2>
                <p class="mt-5 text-base leading-relaxed text-ivory/65">
                    Many of the families we work with live abroad. You can
                    discuss the design with us over WhatsApp or email, approve
                    drawings remotely, and receive photographs of the completed
                    memorial once it is installed. Ask us about our remote
                    ordering and project coordination process.
                </p>
                <Link
                    :href="
                        quoteCreate({
                            query: { service: 'tombstone-memorial' },
                        }).url
                    "
                    class="mt-8 inline-flex rounded-full bg-bronze-500 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ink-950 uppercase transition-colors hover:bg-bronze-400"
                >
                    Start a Memorial Enquiry
                </Link>
            </div>
        </div>
    </section>

    <!-- Designs -->
    <section v-if="projects.length" class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="Designs"
                title="Tombstone &amp; memorial designs"
                subtitle="Example designs and design inspiration. Engraving, stone colour and final appearance can be tailored to your wishes."
                align="center"
            />
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <PortfolioCard
                    v-for="project in projects"
                    :key="project.slug"
                    v-reveal
                    :project="project"
                />
            </div>
        </div>
    </section>

    <ProcessSteps
        :steps="process"
        title="A respectful, straightforward process"
        subtitle="We guide you through each step — in person or remotely."
    />

    <CtaBand
        title="Talk to us about a lasting tribute"
        subtitle="Share your ideas, preferred designs or photographs and we will prepare a respectful, clear quotation."
        whatsapp-context="memorial"
    />
</template>
