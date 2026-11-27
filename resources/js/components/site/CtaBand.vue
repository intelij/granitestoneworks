<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { MessageCircle } from '@lucide/vue';
import { create } from '@/routes/quote';
import { useWhatsApp } from '@/composables/useWhatsApp';

withDefaults(
    defineProps<{
        eyebrow?: string;
        title?: string;
        subtitle?: string;
        whatsappContext?: 'general' | 'kitchen' | 'memorial';
    }>(),
    {
        eyebrow: 'Get started',
        title: 'Ready to discuss your project?',
        subtitle:
            'Tell us what you have in mind and we will review your requirements and prepare a quotation.',
        whatsappContext: 'general',
    },
);

const { whatsappUrl, isConfigured } = useWhatsApp();
</script>

<template>
    <section class="bg-ink-950">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div v-reveal class="mx-auto max-w-2xl text-center">
                <p
                    class="text-xs font-semibold tracking-[0.24em] text-bronze-300 uppercase"
                >
                    {{ eyebrow }}
                </p>
                <h2
                    class="mt-3 font-display text-3xl font-semibold tracking-tight text-balance text-ivory sm:text-4xl"
                >
                    {{ title }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-ivory/65">
                    {{ subtitle }}
                </p>
                <div
                    class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row"
                >
                    <Link
                        :href="create().url"
                        class="w-full rounded-full bg-bronze-500 px-7 py-3.5 text-center text-xs font-semibold tracking-[0.16em] text-ink-950 uppercase transition-colors hover:bg-bronze-400 sm:w-auto"
                    >
                        Request a Quote
                    </Link>
                    <a
                        v-if="isConfigured"
                        :href="whatsappUrl(whatsappContext) ?? '#'"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-ivory/30 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ivory uppercase transition-colors hover:border-bronze-400 hover:text-bronze-300 sm:w-auto"
                    >
                        <MessageCircle class="h-4 w-4" />
                        WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
