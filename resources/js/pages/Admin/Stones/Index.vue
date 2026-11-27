<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/stones';
import type { Paginated, SiteStone } from '@/types/site';

const props = defineProps<{
    stones: Paginated<
        SiteStone & { id: number; is_published: boolean; is_featured: boolean }
    >;
}>();

const remove = (stone: { id: number; slug: string; name: string }) => {
    if (confirm(`Delete “${stone.name}”? This cannot be undone.`)) {
        router.delete(destroy({ stone: stone.slug }).url);
    }
};
</script>

<template>
    <Head title="Stone Collection" />

    <div class="flex flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Stone collection</h1>
            <Button as-child
                ><Link :href="create().url">Add stone</Link></Button
            >
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/50 text-left text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Colour</th>
                        <th class="px-4 py-3">Finish</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="stone in props.stones.data"
                        :key="stone.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <img
                                :src="stone.image_url"
                                :alt="stone.name"
                                class="h-12 w-16 rounded-md object-cover"
                            />
                        </td>
                        <td class="px-4 py-3 font-medium">{{ stone.name }}</td>
                        <td class="px-4 py-3">{{ stone.colour }}</td>
                        <td class="px-4 py-3">{{ stone.finish }}</td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    stone.is_published
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-neutral-100 text-neutral-500',
                                ]"
                            >
                                {{ stone.is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="edit({ stone: stone.slug }).url"
                                class="mr-3 text-xs font-medium text-primary hover:underline"
                                >Edit</Link
                            >
                            <button
                                type="button"
                                class="text-xs font-medium text-destructive hover:underline"
                                @click="remove(stone)"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!props.stones.data.length">
                        <td
                            colspan="6"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            No stones yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav
            v-if="props.stones.links.length > 3"
            class="flex flex-wrap gap-1"
            aria-label="Pagination"
        >
            <Link
                v-for="link in props.stones.links"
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
