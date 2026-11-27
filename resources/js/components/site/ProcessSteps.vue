<script setup lang="ts">
import type { ProcessStep } from '@/types/site';
import SectionHeading from './SectionHeading.vue';

defineProps<{
    steps: ProcessStep[];
    eyebrow?: string;
    title?: string;
    subtitle?: string;
    dark?: boolean;
}>();
</script>

<template>
    <section :class="dark ? 'bg-ink-900' : 'bg-ivory'">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <SectionHeading
                :eyebrow="eyebrow ?? 'How it works'"
                :title="title ?? 'Our process'"
                :subtitle="subtitle"
                align="center"
                :dark="dark"
            />
            <ol
                class="mx-auto mt-12 grid max-w-4xl gap-x-8 gap-y-10 sm:grid-cols-2"
            >
                <li
                    v-for="(step, i) in steps"
                    :key="step.step"
                    v-reveal
                    class="flex gap-4"
                >
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border font-display text-sm font-semibold"
                        :class="
                            dark
                                ? 'border-bronze-500/50 text-bronze-300'
                                : 'border-bronze-400 text-bronze-700'
                        "
                    >
                        {{ String(i + 1).padStart(2, '0') }}
                    </span>
                    <div>
                        <h3
                            class="font-semibold"
                            :class="dark ? 'text-ivory' : 'text-ink-950'"
                        >
                            {{ step.step }}
                        </h3>
                        <p
                            class="mt-1.5 text-sm leading-relaxed"
                            :class="dark ? 'text-ivory/60' : 'text-ink-600'"
                        >
                            {{ step.detail }}
                        </p>
                    </div>
                </li>
            </ol>
        </div>
    </section>
</template>
