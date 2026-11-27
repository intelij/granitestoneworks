<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, MessageCircle, X } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { about, contact, home, kitchens, memorials, services } from '@/routes';
import { index as portfolioIndex } from '@/routes/portfolio';
import { index as stonesIndex } from '@/routes/stones';
import { index as blogIndex } from '@/routes/blog';
import { create as quoteCreate } from '@/routes/quote';
import { useWhatsApp } from '@/composables/useWhatsApp';

const page = usePage();
const { whatsappUrl, isConfigured } = useWhatsApp();

const nav = [
    { label: 'Home', href: () => home().url },
    { label: 'About', href: () => about().url },
    { label: 'Services', href: () => services().url },
    { label: 'Kitchen Tops', href: () => kitchens().url },
    { label: 'Tombstones', href: () => memorials().url },
    { label: 'Portfolio', href: () => portfolioIndex().url },
    { label: 'Stone Collection', href: () => stonesIndex().url },
    { label: 'Blog', href: () => blogIndex().url },
    { label: 'Contact', href: () => contact().url },
];

const open = ref(false);
const scrolled = ref(false);

const onScroll = () => {
    scrolled.value = window.scrollY > 24;
};

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});

onUnmounted(() => window.removeEventListener('scroll', onScroll));

const currentUrl = computed(() => page.url.split('?')[0]);

const isActive = (href: string) => {
    if (href === '/') {
        return currentUrl.value === '/';
    }

    return currentUrl.value.startsWith(href);
};
</script>

<template>
    <header
        :class="[
            'sticky top-0 z-40 w-full transition-all duration-300',
            scrolled
                ? 'border-b border-stoneline bg-paper/95 shadow-[0_1px_0_rgba(0,0,0,0.02)] backdrop-blur'
                : 'border-b border-transparent bg-paper',
        ]"
    >
        <div
            class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"
        >
            <Link
                :href="home().url"
                class="flex items-center gap-2.5"
                aria-label="Granitestoneworks home"
            >
                <img
                    src="/brand/logo.svg"
                    alt=""
                    class="h-8 w-8 text-ink-900"
                    width="32"
                    height="32"
                />
                <span
                    class="font-display text-lg font-semibold tracking-wide text-ink-900"
                >
                    GRANITE<span class="text-bronze-600">STONEWORKS</span>
                </span>
            </Link>

            <nav class="hidden items-center gap-5 xl:flex" aria-label="Primary">
                <Link
                    v-for="item in nav"
                    :key="item.label"
                    :href="item.href()"
                    :class="[
                        'text-[11px] font-medium tracking-[0.14em] uppercase transition-colors',
                        isActive(item.href())
                            ? 'text-bronze-700'
                            : 'text-ink-700 hover:text-ink-950',
                    ]"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <div class="flex items-center gap-2">
                <a
                    v-if="isConfigured"
                    :href="whatsappUrl('general') ?? '#'"
                    target="_blank"
                    rel="noopener"
                    class="hidden items-center gap-1.5 rounded-full border border-ink-200 px-3.5 py-2 text-[11px] font-semibold tracking-wide text-ink-800 uppercase transition-colors hover:border-bronze-400 hover:text-bronze-700 md:inline-flex"
                >
                    <MessageCircle class="h-3.5 w-3.5" aria-hidden="true" />
                    WhatsApp
                </a>
                <Link
                    :href="quoteCreate().url"
                    class="hidden rounded-full bg-ink-900 px-4 py-2 text-[11px] font-semibold tracking-[0.12em] text-ivory uppercase transition-colors hover:bg-bronze-700 md:inline-flex"
                >
                    Request a Quote
                </Link>
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-ink-200 text-ink-800 xl:hidden"
                    :aria-expanded="open"
                    aria-controls="mobile-menu"
                    aria-label="Open menu"
                    @click="open = !open"
                >
                    <Menu v-if="!open" class="h-5 w-5" />
                    <X v-else class="h-5 w-5" />
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <nav
                v-if="open"
                id="mobile-menu"
                class="border-t border-stoneline bg-paper px-4 pt-2 pb-6 xl:hidden"
                aria-label="Mobile"
            >
                <Link
                    v-for="item in nav"
                    :key="item.label"
                    :href="item.href()"
                    :class="[
                        'block border-b border-stoneline/60 py-3 text-sm font-medium tracking-[0.12em] uppercase',
                        isActive(item.href())
                            ? 'text-bronze-700'
                            : 'text-ink-800',
                    ]"
                    @click="open = false"
                >
                    {{ item.label }}
                </Link>
                <div class="mt-5 flex flex-col gap-3">
                    <Link
                        :href="quoteCreate().url"
                        class="rounded-full bg-ink-900 px-5 py-3 text-center text-xs font-semibold tracking-[0.14em] text-ivory uppercase"
                        @click="open = false"
                    >
                        Request a Quote
                    </Link>
                    <a
                        v-if="isConfigured"
                        :href="whatsappUrl('general') ?? '#'"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-ink-300 px-5 py-3 text-xs font-semibold tracking-[0.14em] text-ink-800 uppercase"
                    >
                        <MessageCircle class="h-4 w-4" />
                        WhatsApp Us
                    </a>
                </div>
            </nav>
        </Transition>
    </header>
</template>
