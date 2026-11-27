<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Globe } from '@lucide/vue';
import { create } from '@/routes/quote';

const steps = [
    'Send us your requirements',
    'Discuss your preferred design',
    'Receive a quotation',
    'Approve the design',
    'Pay the agreed deposit',
    'Fabrication begins',
    'Installation is completed',
    'Receive completion photos and videos',
];
</script>

<template>
    <section class="relative overflow-hidden bg-ink-900">
        <img
            src="/images/stones/earth-vein-1600.webp"
            alt=""
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover opacity-15"
        />
        <div
            class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8"
        >
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div v-reveal>
                    <p
                        class="flex items-center gap-2 text-xs font-semibold tracking-[0.24em] text-bronze-300 uppercase"
                    >
                        <Globe class="h-4 w-4" aria-hidden="true" />
                        Living abroad? We can handle it for you.
                    </p>
                    <h2
                        class="mt-4 font-display text-3xl font-semibold tracking-tight text-balance text-ivory sm:text-4xl"
                    >
                        You may live abroad. Your project doesn't have to wait.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-ivory/70">
                        From kitchen renovations to meaningful memorials,
                        Granitestoneworks helps Zimbabweans at home and abroad
                        bring their stonework projects to life in Zimbabwe — for
                        parents, grandparents, family homes and resting places.
                    </p>
                    <p class="mt-4 text-base leading-relaxed text-ivory/70">
                        You don't have to be in Zimbabwe to get the job done.
                        Ask us about our remote ordering and project
                        coordination process.
                    </p>
                    <Link
                        :href="create().url"
                        class="mt-8 inline-flex rounded-full bg-bronze-500 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ink-950 uppercase transition-colors hover:bg-bronze-400"
                    >
                        Request a Quote From Anywhere
                    </Link>
                </div>
                <ol v-reveal class="grid gap-3 sm:grid-cols-2">
                    <li
                        v-for="(step, i) in steps"
                        :key="step"
                        class="flex items-start gap-3 rounded-xl border border-ivory/10 bg-ink-800/60 p-4 backdrop-blur"
                    >
                        <span
                            class="mt-0.5 font-display text-sm font-semibold text-bronze-300"
                        >
                            {{ String(i + 1).padStart(2, '0') }}
                        </span>
                        <span class="text-sm leading-snug text-ivory/80">{{
                            step
                        }}</span>
                    </li>
                </ol>
            </div>
        </div>
    </section>
</template>
