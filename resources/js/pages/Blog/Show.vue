<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Seo from '@/components/site/Seo.vue';
import { index, show } from '@/routes/blog';
import type { SeoMeta, SitePost } from '@/types/site';

defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    post: SitePost;
    postHtml: string;
    related: SitePost[];
}>();
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <section class="bg-paper">
        <div class="mx-auto max-w-3xl px-4 pt-10 pb-16 sm:px-6">
            <Link
                :href="index().url"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-ink-500 uppercase transition-colors hover:text-bronze-700"
            >
                <ArrowLeft class="h-3.5 w-3.5" /> All guides
            </Link>

            <article class="mt-8">
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-bronze-700 uppercase"
                >
                    {{ post.category }}
                </p>
                <h1
                    class="mt-3 font-display text-3xl font-semibold tracking-tight text-balance text-ink-950 sm:text-4xl"
                >
                    {{ post.title }}
                </h1>
                <p v-if="post.published_at" class="mt-3 text-sm text-ink-500">
                    {{
                        new Date(post.published_at).toLocaleDateString(
                            'en-GB',
                            { day: 'numeric', month: 'long', year: 'numeric' },
                        )
                    }}
                </p>
                <img
                    v-if="post.image_url"
                    :src="post.image_url"
                    :alt="post.title"
                    class="mt-8 aspect-[16/9] w-full rounded-2xl object-cover"
                />
                <div class="prose-stone mt-8" v-html="postHtml" />
            </article>
        </div>
    </section>

    <section v-if="related.length" class="border-t border-stoneline bg-ivory">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-semibold text-ink-950">
                Related guides
            </h2>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <Link
                    v-for="item in related"
                    :key="item.slug"
                    :href="show({ post: item.slug }).url"
                    class="group rounded-2xl border border-stoneline bg-white p-6 transition-colors hover:border-bronze-300"
                >
                    <p
                        class="text-[10px] font-semibold tracking-[0.16em] text-bronze-700 uppercase"
                    >
                        {{ item.category }}
                    </p>
                    <h3
                        class="mt-2 font-display text-lg leading-snug font-semibold text-ink-950 group-hover:text-bronze-800"
                    >
                        {{ item.title }}
                    </h3>
                </Link>
            </div>
        </div>
    </section>

    <CtaBand />
</template>
