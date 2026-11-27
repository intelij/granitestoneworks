<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/admin/testimonials';
import type { Paginated, SiteTestimonial } from '@/types/site';

const props = defineProps<{
    testimonials: Paginated<
        SiteTestimonial & { id: number; is_published: boolean }
    >;
}>();

const remove = (t: { id: number; name: string }) => {
    if (
        confirm(`Delete testimonial from “${t.name}”? This cannot be undone.`)
    ) {
        router.delete(destroy({ testimonial: t.id }).url);
    }
};
</script>

<template>
    <Head title="Testimonials" />

    <div class="flex flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Testimonials</h1>
            <Button as-child
                ><Link :href="create().url">Add testimonial</Link></Button
            >
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/50 text-left text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Service</th>
                        <th class="px-4 py-3">Quote</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="t in props.testimonials.data"
                        :key="t.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3 font-medium">{{ t.name }}</td>
                        <td class="px-4 py-3">{{ t.location }}</td>
                        <td class="px-4 py-3">{{ t.service }}</td>
                        <td
                            class="max-w-xs truncate px-4 py-3 text-muted-foreground"
                        >
                            {{ t.quote }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    t.is_published
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-neutral-100 text-neutral-500',
                                ]"
                            >
                                {{ t.is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="edit({ testimonial: t.id }).url"
                                class="mr-3 text-xs font-medium text-primary hover:underline"
                                >Edit</Link
                            >
                            <button
                                type="button"
                                class="text-xs font-medium text-destructive hover:underline"
                                @click="remove(t)"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!props.testimonials.data.length">
                        <td
                            colspan="6"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            No testimonials yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav
            v-if="props.testimonials.links.length > 3"
            class="flex flex-wrap gap-1"
            aria-label="Pagination"
        >
            <Link
                v-for="link in props.testimonials.links"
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
