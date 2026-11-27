<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { SeoMeta } from '@/types/site';

const props = defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
}>();

const page = usePage();

const siteName = computed(() => page.props.site?.name ?? 'Granitestoneworks');
const ogImage = computed(() => props.seo.ogImage ?? '/images/og-default.webp');
</script>

<template>
    <Head :title="seo.title">
        <meta
            v-if="seo.description"
            name="description"
            :content="seo.description"
            head-key="description"
        />
        <link
            v-if="seo.canonical"
            rel="canonical"
            :href="seo.canonical"
            head-key="canonical"
        />
        <meta property="og:type" content="website" head-key="og:type" />
        <meta
            property="og:site_name"
            :content="siteName"
            head-key="og:site_name"
        />
        <meta property="og:title" :content="seo.title" head-key="og:title" />
        <meta
            v-if="seo.description"
            property="og:description"
            :content="seo.description"
            head-key="og:description"
        />
        <meta
            v-if="seo.canonical"
            property="og:url"
            :content="seo.canonical"
            head-key="og:url"
        />
        <meta property="og:image" :content="ogImage" head-key="og:image" />
        <meta
            name="twitter:card"
            content="summary_large_image"
            head-key="twitter:card"
        />
        <meta
            name="twitter:title"
            :content="seo.title"
            head-key="twitter:title"
        />
        <meta
            v-if="seo.description"
            name="twitter:description"
            :content="seo.description"
            head-key="twitter:description"
        />
        <meta
            name="twitter:image"
            :content="ogImage"
            head-key="twitter:image"
        />
        <component
            :is="'script'"
            v-for="(schema, i) in jsonLd ?? []"
            :key="i"
            :head-key="`jsonld-${i}`"
            type="application/ld+json"
            v-html="JSON.stringify(schema)"
        />
    </Head>
</template>
