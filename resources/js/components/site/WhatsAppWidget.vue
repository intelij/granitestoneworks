<script setup lang="ts">
import { MessageCircle, X } from '@lucide/vue';
import { ref } from 'vue';
import { useAnalytics } from '@/composables/useAnalytics';
import { useWhatsApp, type WhatsAppContext } from '@/composables/useWhatsApp';

const { whatsappUrl, isConfigured } = useWhatsApp();
const { trackEvent } = useAnalytics();
const open = ref(false);

const presets: { key: WhatsAppContext; label: string }[] = [
    { key: 'general', label: 'General enquiry' },
    { key: 'kitchen', label: 'Kitchen top quotation' },
    { key: 'memorial', label: 'Tombstone / memorial' },
];

const select = (key: WhatsAppContext) => {
    trackEvent('whatsapp_click', { source: 'floating_widget', preset: key });
    const url = whatsappUrl(key);
    if (url) {
        window.open(url, '_blank', 'noopener');
    }
    open.value = false;
};
</script>

<template>
    <div
        v-if="isConfigured"
        class="fixed right-4 bottom-4 z-50 flex flex-col items-end gap-3 sm:right-6 sm:bottom-6"
    >
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0 translate-y-2"
        >
            <div
                v-if="open"
                class="w-72 overflow-hidden rounded-2xl border border-stoneline bg-paper shadow-xl"
                role="dialog"
                aria-label="WhatsApp chat options"
            >
                <div class="bg-ink-900 px-4 py-3">
                    <p class="font-display text-sm font-semibold text-ivory">
                        Chat with Granitestoneworks
                    </p>
                    <p class="mt-0.5 text-xs text-ivory/60">
                        Choose a topic and we'll continue on WhatsApp.
                    </p>
                </div>
                <div class="p-3">
                    <button
                        v-for="p in presets"
                        :key="p.key"
                        type="button"
                        class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm text-ink-800 transition-colors hover:bg-ivory"
                        @click="select(p.key)"
                    >
                        {{ p.label }}
                        <MessageCircle
                            class="h-4 w-4 text-bronze-600"
                            aria-hidden="true"
                        />
                    </button>
                </div>
            </div>
        </Transition>

        <button
            type="button"
            class="flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition-transform hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-900"
            :aria-expanded="open"
            aria-label="Chat on WhatsApp"
            @click="open = !open"
        >
            <X v-if="open" class="h-6 w-6" />
            <svg
                v-else
                viewBox="0 0 24 24"
                fill="currentColor"
                class="h-7 w-7"
                aria-hidden="true"
            >
                <path
                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.2 8.2 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24M8.53 7.33c-.16 0-.43.06-.66.31-.22.25-.87.86-.87 2.07 0 1.22.89 2.39 1 2.56.14.17 1.76 2.67 4.25 3.73.59.27 1.05.42 1.41.53.59.19 1.13.16 1.56.1.48-.07 1.46-.6 1.67-1.18.21-.58.21-1.07.15-1.18-.07-.1-.23-.16-.48-.27-.25-.14-1.47-.74-1.69-.82-.23-.08-.37-.12-.56.12-.16.25-.64.81-.78.97-.15.17-.29.19-.53.07-.26-.13-1.06-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.12-.24-.01-.39.11-.5.11-.11.27-.29.37-.44.13-.14.17-.25.25-.41.08-.17.04-.31-.02-.44-.06-.11-.56-1.35-.77-1.84-.2-.48-.4-.42-.56-.43-.14 0-.3-.01-.47-.01"
                />
            </svg>
        </button>
    </div>
</template>
