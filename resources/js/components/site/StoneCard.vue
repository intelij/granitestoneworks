<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { create } from '@/routes/quote';
import type { SiteStone } from '@/types/site';

defineProps<{
    stone: SiteStone;
}>();
</script>

<template>
    <article
        class="group overflow-hidden rounded-2xl border border-stoneline bg-white"
    >
        <div class="aspect-[4/3] overflow-hidden">
            <img
                :src="stone.image_url"
                :alt="`${stone.name} stone`"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
            />
        </div>
        <div class="p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-display text-lg font-semibold text-ink-950">
                        {{ stone.name }}
                    </h3>
                    <p
                        class="mt-0.5 text-xs font-medium tracking-[0.14em] text-bronze-700 uppercase"
                    >
                        {{ stone.colour }}
                    </p>
                </div>
                <p
                    v-if="stone.finish"
                    class="rounded-full bg-ivory px-2.5 py-1 text-[10px] font-semibold tracking-wide text-ink-700 uppercase"
                >
                    {{ stone.finish }}
                </p>
            </div>
            <p v-if="stone.pattern" class="mt-2 text-sm text-ink-600">
                {{ stone.pattern }}
            </p>
            <p
                v-if="stone.applications?.length"
                class="mt-3 text-xs leading-relaxed text-ink-500"
            >
                Recommended for: {{ stone.applications.join(', ') }}
            </p>
            <Link
                :href="
                    create({
                        query: {
                            message: `I would like to enquire about ${stone.name}.`,
                        },
                    }).url
                "
                class="mt-4 inline-flex text-xs font-semibold tracking-[0.14em] text-bronze-700 uppercase transition-colors hover:text-bronze-800"
            >
                Enquire about this stone →
            </Link>
        </div>
    </article>
</template>
