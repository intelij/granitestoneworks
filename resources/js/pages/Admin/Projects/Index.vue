<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/projects';
import type { Paginated, SiteProject } from '@/types/site';

const props = defineProps<{
    projects: Paginated<
        SiteProject & {
            id: number;
            is_published: boolean;
            is_featured: boolean;
        }
    >;
}>();

const remove = (project: { id: number; slug: string; title: string }) => {
    if (confirm(`Delete “${project.title}”? This cannot be undone.`)) {
        router.delete(destroy({ project: project.slug }).url);
    }
};
</script>

<template>
    <Head title="Portfolio Projects" />

    <div class="flex flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Portfolio projects</h1>
            <Button as-child>
                <Link :href="create().url">Add project</Link>
            </Button>
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/50 text-left text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Style</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="project in props.projects.data"
                        :key="project.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <img
                                :src="project.image_url"
                                :alt="project.title"
                                class="h-12 w-16 rounded-md object-cover"
                            />
                        </td>
                        <td class="px-4 py-3 font-medium">
                            {{ project.title }}
                            <span
                                v-if="project.is_inspiration"
                                class="ml-2 rounded-full bg-muted px-2 py-0.5 text-[10px] font-semibold uppercase"
                                >Inspiration</span
                            >
                        </td>
                        <td class="px-4 py-3">{{ project.category }}</td>
                        <td class="px-4 py-3">{{ project.style }}</td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    project.is_published
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-neutral-100 text-neutral-500',
                                ]"
                            >
                                {{
                                    project.is_published ? 'Published' : 'Draft'
                                }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="edit({ project: project.slug }).url"
                                class="mr-3 text-xs font-medium text-primary hover:underline"
                                >Edit</Link
                            >
                            <button
                                type="button"
                                class="text-xs font-medium text-destructive hover:underline"
                                @click="remove(project)"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!props.projects.data.length">
                        <td
                            colspan="6"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            No projects yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav
            v-if="props.projects.links.length > 3"
            class="flex flex-wrap gap-1"
            aria-label="Pagination"
        >
            <Link
                v-for="link in props.projects.links"
                :key="link.label"
                :href="link.url ?? '#'"
                v-html="link.label"
                :class="[
                    'rounded-md border px-3 py-1.5 text-xs',
                    link.active
                        ? 'border-primary bg-primary text-primary-foreground'
                        : link.url
                          ? 'border-input'
                          : 'border-input text-muted-foreground',
                ]"
            />
        </nav>
    </div>
</template>
