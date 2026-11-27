<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Mail, MapPin, MessageCircle, Phone } from '@lucide/vue';
import { computed } from 'vue';
import {
    about,
    contact,
    kitchens,
    memorials,
    privacy,
    services,
    terms,
} from '@/routes';
import { index as blogIndex } from '@/routes/blog';
import { index as portfolioIndex } from '@/routes/portfolio';
import { index as stonesIndex } from '@/routes/stones';
import { create as quoteCreate } from '@/routes/quote';
import { useWhatsApp } from '@/composables/useWhatsApp';
import type { SiteConfig } from '@/types/site';

const page = usePage();
const site = computed(() => page.props.site as SiteConfig);
const { whatsappUrl, isConfigured } = useWhatsApp();

const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-ink-950 text-ivory">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <img
                            src="/brand/logo.svg"
                            alt=""
                            class="h-9 w-9 brightness-0 invert"
                            width="36"
                            height="36"
                        />
                        <span
                            class="font-display text-lg font-semibold tracking-wide"
                        >
                            GRANITE<span class="text-bronze-400"
                                >STONEWORKS</span
                            >
                        </span>
                    </div>
                    <p
                        class="mt-4 max-w-xs text-sm leading-relaxed text-ivory/60"
                    >
                        Premium stone fabrication and memorial craftsmanship in
                        Zimbabwe.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-ivory/60">
                        Serving customers in Zimbabwe and the Zimbabwean
                        diaspora worldwide.
                    </p>
                </div>

                <nav aria-label="Footer — Explore">
                    <h3
                        class="text-xs font-semibold tracking-[0.18em] text-bronze-300 uppercase"
                    >
                        Explore
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <Link
                                :href="about().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >About Us</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="services().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Services</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="portfolioIndex().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Portfolio</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="stonesIndex().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Stone Collection</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="blogIndex().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Blog</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="quoteCreate().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Request a Quote</Link
                            >
                        </li>
                    </ul>
                </nav>

                <nav aria-label="Footer — Services">
                    <h3
                        class="text-xs font-semibold tracking-[0.18em] text-bronze-300 uppercase"
                    >
                        Services
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <Link
                                :href="kitchens().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Granite Kitchen Tops</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="kitchens().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Kitchen Islands &amp; Waterfall Edges</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="kitchens().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Bathroom &amp; Vanity Tops</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="memorials().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Tombstones &amp; Memorials</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="memorials().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Engraving &amp; Portrait Work</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="services().url"
                                class="text-ivory/70 transition-colors hover:text-ivory"
                                >Custom Stonework</Link
                            >
                        </li>
                    </ul>
                </nav>

                <div>
                    <h3
                        class="text-xs font-semibold tracking-[0.18em] text-bronze-300 uppercase"
                    >
                        Contact
                    </h3>
                    <ul class="mt-4 space-y-3 text-sm text-ivory/70">
                        <li
                            v-if="isConfigured"
                            class="flex items-start gap-2.5"
                        >
                            <MessageCircle
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            />
                            <a
                                :href="whatsappUrl('general') ?? '#'"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-ivory"
                                >Chat with us on WhatsApp</a
                            >
                        </li>
                        <li v-if="site?.phone" class="flex items-start gap-2.5">
                            <Phone
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            />
                            <a
                                :href="`tel:${site.phone}`"
                                class="hover:text-ivory"
                                >{{ site.phone }}</a
                            >
                        </li>
                        <li v-if="site?.email" class="flex items-start gap-2.5">
                            <Mail
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            />
                            <a
                                :href="`mailto:${site.email}`"
                                class="hover:text-ivory"
                                >{{ site.email }}</a
                            >
                        </li>
                        <li
                            v-if="site?.address"
                            class="flex items-start gap-2.5"
                        >
                            <MapPin
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            />
                            <span>{{ site.address }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <MapPin
                                class="mt-0.5 h-4 w-4 shrink-0 text-bronze-400"
                            />
                            <span
                                >Zimbabwe — Harare, Bulawayo and
                                nationwide</span
                            >
                        </li>
                    </ul>
                    <Link
                        :href="contact().url"
                        class="mt-5 inline-flex rounded-full border border-ivory/30 px-4 py-2 text-[11px] font-semibold tracking-[0.14em] uppercase transition-colors hover:border-bronze-400 hover:text-bronze-300"
                    >
                        Contact Us
                    </Link>
                </div>
            </div>

            <div
                class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-ivory/10 pt-6 text-xs text-ivory/50 sm:flex-row sm:items-center"
            >
                <p>© {{ year }} Granitestoneworks. All rights reserved.</p>
                <div class="flex gap-5">
                    <Link
                        :href="privacy().url"
                        class="transition-colors hover:text-ivory"
                        >Privacy Policy</Link
                    >
                    <Link
                        :href="terms().url"
                        class="transition-colors hover:text-ivory"
                        >Terms &amp; Conditions</Link
                    >
                </div>
            </div>
        </div>
    </footer>
</template>
