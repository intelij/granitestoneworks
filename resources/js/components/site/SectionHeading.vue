<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    subtitle?: string;
    align?: 'left' | 'center';
    dark?: boolean;
}>();
</script>

<template>
    <div
        v-reveal
        :class="
            align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl'
        "
    >
        <p
            v-if="eyebrow"
            class="text-xs font-semibold tracking-[0.22em] uppercase"
            :class="dark ? 'text-bronze-300' : 'text-bronze-700'"
        >
            {{ eyebrow }}
        </p>
        <h2
            class="mt-3 font-display text-3xl font-semibold tracking-tight text-balance sm:text-4xl"
            :class="dark ? 'text-ivory' : 'text-ink-950'"
        >
            {{ title }}
        </h2>
        <p
            v-if="subtitle"
            class="mt-4 text-base leading-relaxed"
            :class="dark ? 'text-ivory/65' : 'text-ink-600'"
        >
            {{ subtitle }}
        </p>
    </div>
</template>
