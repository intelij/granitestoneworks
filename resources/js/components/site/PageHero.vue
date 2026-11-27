<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    subtitle?: string;
    image?: string;
}>();
</script>

<template>
    <section class="relative overflow-hidden bg-ink-950">
        <img
            v-if="image"
            :src="image"
            alt=""
            class="absolute inset-0 h-full w-full object-cover opacity-45"
            fetchpriority="high"
        />
        <div
            class="absolute inset-0 bg-gradient-to-t from-ink-950/80 via-ink-950/30 to-transparent"
            aria-hidden="true"
        />
        <div
            class="relative mx-auto max-w-7xl px-4 pt-20 pb-14 sm:px-6 sm:pt-28 sm:pb-20 lg:px-8"
        >
            <div v-reveal class="max-w-3xl">
                <p
                    v-if="eyebrow"
                    class="text-xs font-semibold tracking-[0.24em] text-bronze-300 uppercase"
                >
                    {{ eyebrow }}
                </p>
                <h1
                    class="mt-4 font-display text-4xl font-semibold tracking-tight text-balance text-ivory sm:text-5xl"
                >
                    {{ title }}
                </h1>
                <p
                    v-if="subtitle"
                    class="mt-5 max-w-2xl text-lg leading-relaxed text-ivory/75"
                >
                    {{ subtitle }}
                </p>
            </div>
        </div>
    </section>
</template>
