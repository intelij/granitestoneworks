<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/posts';
import type { SitePost } from '@/types/site';

const props = defineProps<{
    post:
        | (SitePost & { id: number; is_published: boolean; body: string })
        | null;
}>();

const toDateInput = (value?: string) => (value ? value.slice(0, 10) : '');

const form = useForm({
    title: props.post?.title ?? '',
    category: props.post?.category ?? 'guides',
    excerpt: props.post?.excerpt ?? '',
    body: props.post?.body ?? '',
    is_published: props.post?.is_published ?? false,
    published_at: toDateInput(props.post?.published_at),
    image: null as File | null,
});

const onImage = (e: Event) => {
    form.image = (e.target as HTMLInputElement).files?.[0] ?? null;
};

const submit = () => {
    if (props.post) {
        form.transform((d) => ({ ...d, _method: 'put' })).post(
            update({ post: props.post.slug }).url,
            { forceFormData: true },
        );
    } else {
        form.post(store().url, { forceFormData: true });
    }
};

const label = 'text-sm font-medium';
const error = 'mt-1 text-xs text-destructive';
const input =
    'mt-1.5 w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
</script>

<template>
    <Head :title="post ? `Edit ${post.title}` : 'New Post'" />

    <div class="flex flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <Link
            :href="index().url"
            class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="h-4 w-4" /> All posts
        </Link>

        <form class="max-w-2xl space-y-5" @submit.prevent="submit">
            <h1 class="text-xl font-semibold">
                {{ post ? 'Edit post' : 'New post' }}
            </h1>

            <div>
                <Label for="title" :class="label">Title *</Label>
                <Input
                    id="title"
                    v-model="form.title"
                    :class="input"
                    required
                />
                <p v-if="form.errors.title" :class="error">
                    {{ form.errors.title }}
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <Label for="category" :class="label">Category *</Label>
                    <Input
                        id="category"
                        v-model="form.category"
                        :class="input"
                        required
                        placeholder="e.g. kitchen-tops"
                    />
                    <p v-if="form.errors.category" :class="error">
                        {{ form.errors.category }}
                    </p>
                </div>
                <div>
                    <Label for="published_at" :class="label"
                        >Publish date</Label
                    >
                    <Input
                        id="published_at"
                        v-model="form.published_at"
                        type="date"
                        :class="input"
                    />
                    <p v-if="form.errors.published_at" :class="error">
                        {{ form.errors.published_at }}
                    </p>
                </div>
            </div>

            <div>
                <Label for="excerpt" :class="label">Excerpt</Label>
                <textarea
                    id="excerpt"
                    v-model="form.excerpt"
                    :class="input"
                    rows="2"
                />
                <p v-if="form.errors.excerpt" :class="error">
                    {{ form.errors.excerpt }}
                </p>
            </div>

            <div>
                <Label for="body" :class="label">Body (Markdown) *</Label>
                <textarea
                    id="body"
                    v-model="form.body"
                    :class="input"
                    rows="14"
                    required
                />
                <p v-if="form.errors.body" :class="error">
                    {{ form.errors.body }}
                </p>
            </div>

            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm"
                    ><input
                        v-model="form.is_published"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />
                    Published</label
                >
            </div>

            <div>
                <Label for="image" :class="label"
                    >Featured image (optional)</Label
                >
                <input
                    id="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="mt-1.5 block w-full text-sm"
                    @change="onImage"
                />
                <img
                    v-if="post?.image_url && !form.image"
                    :src="post.image_url"
                    alt=""
                    class="mt-2 h-24 w-36 rounded-md object-cover"
                />
                <p v-if="form.errors.image" :class="error">
                    {{ form.errors.image }}
                </p>
            </div>

            <Button type="submit" :disabled="form.processing">
                {{
                    form.processing
                        ? 'Saving…'
                        : post
                          ? 'Save changes'
                          : 'Create post'
                }}
            </Button>
        </form>
    </div>
</template>
