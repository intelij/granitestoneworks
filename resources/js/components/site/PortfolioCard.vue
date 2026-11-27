<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { show } from '@/routes/portfolio';
import type { SiteProject } from '@/types/site';

defineProps<{
    project: SiteProject;
    eager?: boolean;
}>();
</script>

<template>
    <Link
        :href="show({ project: project.slug }).url"
        class="group block overflow-hidden rounded-2xl bg-ink-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-bronze-600"
        :aria-label="`View ${project.title}`"
    >
        <div class="relative aspect-[4/3] overflow-hidden">
            <img
                :src="project.image_url"
                :alt="project.title"
                :loading="eager ? 'eager' : 'lazy'"
                class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
            />
            <span
                v-if="project.is_inspiration"
                class="absolute top-3 left-3 rounded-full bg-paper/90 px-2.5 py-1 text-[10px] font-semibold tracking-[0.12em] text-ink-800 uppercase"
            >
                Design inspiration
            </span>
            <div
                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/85 to-transparent p-4 pt-10"
            >
                <p
                    class="text-[10px] font-semibold tracking-[0.16em] text-bronze-300 uppercase"
                >
                    {{ project.style ?? 'Stonework' }}
                </p>
                <h3 class="mt-1 font-display text-lg font-medium text-ivory">
                    {{ project.title }}
                </h3>
            </div>
        </div>
    </Link>
</template>
