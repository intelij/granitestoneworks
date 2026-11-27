import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export type WhatsAppContext = 'general' | 'kitchen' | 'memorial';

const defaultMessages: Record<WhatsAppContext, string> = {
    general:
        'Hello Granitestoneworks, I would like to enquire about your stonework.',
    kitchen:
        'Hello Granitestoneworks, I would like a quotation for a kitchen countertop.',
    memorial:
        'Hello Granitestoneworks, I would like to enquire about a tombstone/memorial.',
};

export function useWhatsApp() {
    const page = usePage();

    const whatsappUrl = (
        context: WhatsAppContext = 'general',
        message?: string,
    ): string | null => {
        const raw = page.props.site?.whatsapp;

        if (!raw) {
            return null;
        }

        const number = raw.replace(/[^0-9]/g, '');
        const text = message ?? defaultMessages[context];

        return `https://wa.me/${number}?text=${encodeURIComponent(text)}`;
    };

    const isConfigured = computed(() => Boolean(page.props.site?.whatsapp));

    return { whatsappUrl, isConfigured };
}
