<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Globe, Mail, MapPin, MessageCircle, Phone } from '@lucide/vue';
import { computed } from 'vue';
import CtaBand from '@/components/site/CtaBand.vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import { create as quoteCreate } from '@/routes/quote';
import { useAnalytics } from '@/composables/useAnalytics';
import { useWhatsApp } from '@/composables/useWhatsApp';
import type { SeoMeta, SiteConfig } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    serviceAreas: string[];
}>();

const page = usePage();
const site = computed(() => page.props.site as SiteConfig);
const { whatsappUrl, isConfigured } = useWhatsApp();
const { trackEvent } = useAnalytics();
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Contact us"
        title="Let's talk about your project."
        subtitle="WhatsApp, email or send us a quote request — wherever you are in the world."
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2">
                <div v-reveal>
                    <h2
                        class="font-display text-2xl font-semibold text-ink-950"
                    >
                        Get in touch
                    </h2>
                    <div class="mt-6 space-y-4">
                        <a
                            v-if="isConfigured"
                            :href="whatsappUrl('general') ?? '#'"
                            target="_blank"
                            rel="noopener"
                            class="flex items-start gap-4 rounded-2xl border border-stoneline bg-white p-5 transition-colors hover:border-bronze-300"
                            @click="
                                trackEvent('whatsapp_click', {
                                    source: 'contact_page',
                                })
                            "
                        >
                            <MessageCircle
                                class="mt-0.5 h-5 w-5 text-bronze-600"
                                aria-hidden="true"
                            />
                            <span>
                                <span class="block font-semibold text-ink-950"
                                    >WhatsApp</span
                                >
                                <span class="mt-1 block text-sm text-ink-600">
                                    The quickest way to reach us — send a
                                    message anytime.
                                </span>
                            </span>
                        </a>
                        <a
                            v-if="site?.email"
                            :href="`mailto:${site.email}`"
                            class="flex items-start gap-4 rounded-2xl border border-stoneline bg-white p-5 transition-colors hover:border-bronze-300"
                            @click="
                                trackEvent('email_click', {
                                    source: 'contact_page',
                                })
                            "
                        >
                            <Mail
                                class="mt-0.5 h-5 w-5 text-bronze-600"
                                aria-hidden="true"
                            />
                            <span>
                                <span class="block font-semibold text-ink-950"
                                    >Email</span
                                >
                                <span class="mt-1 block text-sm text-ink-600">{{
                                    site.email
                                }}</span>
                            </span>
                        </a>
                        <a
                            v-if="site?.phone"
                            :href="`tel:${site.phone}`"
                            class="flex items-start gap-4 rounded-2xl border border-stoneline bg-white p-5 transition-colors hover:border-bronze-300"
                            @click="
                                trackEvent('phone_click', {
                                    source: 'contact_page',
                                })
                            "
                        >
                            <Phone
                                class="mt-0.5 h-5 w-5 text-bronze-600"
                                aria-hidden="true"
                            />
                            <span>
                                <span class="block font-semibold text-ink-950"
                                    >Phone</span
                                >
                                <span class="mt-1 block text-sm text-ink-600">{{
                                    site.phone
                                }}</span>
                            </span>
                        </a>
                        <div
                            v-if="site?.address"
                            class="flex items-start gap-4 rounded-2xl border border-stoneline bg-white p-5"
                        >
                            <MapPin
                                class="mt-0.5 h-5 w-5 text-bronze-600"
                                aria-hidden="true"
                            />
                            <span>
                                <span class="block font-semibold text-ink-950"
                                    >Address</span
                                >
                                <span class="mt-1 block text-sm text-ink-600">{{
                                    site.address
                                }}</span>
                            </span>
                        </div>
                        <div
                            class="flex items-start gap-4 rounded-2xl border border-bronze-200 bg-bronze-50 p-5"
                        >
                            <Globe
                                class="mt-0.5 h-5 w-5 text-bronze-700"
                                aria-hidden="true"
                            />
                            <span>
                                <span class="block font-semibold text-ink-950"
                                    >Based overseas?</span
                                >
                                <span
                                    class="mt-1 block text-sm leading-relaxed text-ink-600"
                                >
                                    Send us your measurements, plans or photos
                                    and let's discuss your project. You don't
                                    have to be in Zimbabwe to get the job done.
                                </span>
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    v-reveal
                    class="rounded-2xl border border-stoneline bg-white p-7"
                >
                    <h2
                        class="font-display text-2xl font-semibold text-ink-950"
                    >
                        Request a quotation
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-600">
                        The fastest way to get a price is our quote request form
                        — tell us about your project and attach photos or plans
                        if you have them.
                    </p>
                    <Link
                        :href="quoteCreate().url"
                        class="mt-6 inline-flex w-full justify-center rounded-full bg-ink-900 px-7 py-3.5 text-xs font-semibold tracking-[0.16em] text-ivory uppercase transition-colors hover:bg-bronze-700"
                    >
                        Request a Quote
                    </Link>

                    <div
                        v-if="serviceAreas.length"
                        class="mt-8 border-t border-stoneline pt-6"
                    >
                        <h3
                            class="text-xs font-semibold tracking-[0.18em] text-ink-500 uppercase"
                        >
                            Service areas
                        </h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span
                                v-for="area in serviceAreas"
                                :key="area"
                                class="rounded-full bg-ivory px-3.5 py-1.5 text-xs font-medium text-ink-700"
                            >
                                {{ area }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <CtaBand
        title="Prefer to message first?"
        subtitle="Start a WhatsApp conversation and we'll take it from there."
    />
</template>
