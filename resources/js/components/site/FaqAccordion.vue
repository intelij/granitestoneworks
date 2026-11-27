<script setup lang="ts">
import type { FaqItem } from '@/types/site';
import SectionHeading from './SectionHeading.vue';

defineProps<{
    faqs: FaqItem[];
    title?: string;
    subtitle?: string;
}>();
</script>

<template>
    <section class="bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                eyebrow="Questions"
                :title="title ?? 'Frequently asked questions'"
                :subtitle="subtitle"
                align="center"
            />
            <div
                v-reveal
                class="mt-10 divide-y divide-stoneline rounded-2xl border border-stoneline bg-white"
            >
                <details v-for="faq in faqs" :key="faq.q" class="group">
                    <summary
                        class="flex cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-ink-900 transition-colors hover:text-bronze-700 focus-visible:outline-2 focus-visible:outline-bronze-600 sm:px-6 sm:text-base [&::-webkit-details-marker]:hidden"
                    >
                        {{ faq.q }}
                        <span
                            class="shrink-0 text-bronze-600 transition-transform duration-200 group-open:rotate-45"
                            aria-hidden="true"
                            >+</span
                        >
                    </summary>
                    <p
                        class="px-5 pb-5 text-sm leading-relaxed text-ink-600 sm:px-6"
                    >
                        {{ faq.a }}
                    </p>
                </details>
            </div>
        </div>
    </section>
</template>
