<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/admin/posts';
import type { Paginated, SitePost } from '@/types/site';

const props = defineProps<{
    posts: Paginated<SitePost & { id: number; is_published: boolean }>;
}>();

const remove = (post: { id: number; slug: string; title: string }) => {
    if (confirm(`Delete “${post.title}”? This cannot be undone.`)) {
        router.delete(destroy({ post: post.slug }).url);
    }
};
</script>

<template>
    <Head title="Blog Posts" />

    <div class="flex flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Blog posts</h1>
            <Button as-child><Link :href="create().url">Add post</Link></Button>
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/50 text-left text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Published</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="post in props.posts.data"
                        :key="post.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3 font-medium">{{ post.title }}</td>
                        <td class="px-4 py-3">{{ post.category }}</td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{
                                post.published_at
                                    ? new Date(
                                          post.published_at,
                                      ).toLocaleDateString('en-GB', {
                                          day: 'numeric',
                                          month: 'short',
                                          year: 'numeric',
                                      })
                                    : '—'
                            }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    post.is_published
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-neutral-100 text-neutral-500',
                                ]"
                            >
                                {{ post.is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="edit({ post: post.slug }).url"
                                class="mr-3 text-xs font-medium text-primary hover:underline"
                                >Edit</Link
                            >
                            <button
                                type="button"
                                class="text-xs font-medium text-destructive hover:underline"
                                @click="remove(post)"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!props.posts.data.length">
                        <td
                            colspan="5"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            No posts yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav
            v-if="props.posts.links.length > 3"
            class="flex flex-wrap gap-1"
            aria-label="Pagination"
        >
            <Link
                v-for="link in props.posts.links"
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
