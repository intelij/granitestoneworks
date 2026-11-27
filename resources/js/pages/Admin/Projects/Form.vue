<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, X } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/projects';
import type { SiteProject } from '@/types/site';

const props = defineProps<{
    project:
        | (SiteProject & {
              id: number;
              is_published: boolean;
              is_featured: boolean;
              sort_order: number;
              gallery: string[] | null;
          })
        | null;
    categories: Record<string, string> | string[];
}>();

const categoryEntries = () =>
    Array.isArray(props.categories)
        ? props.categories.map((c) => [c, c])
        : Object.entries(props.categories);

const form = useForm({
    title: props.project?.title ?? '',
    category: props.project?.category ?? 'kitchen',
    style: props.project?.style ?? '',
    description: props.project?.description ?? '',
    stone_type: props.project?.stone_type ?? '',
    finish: props.project?.finish ?? '',
    location: props.project?.location ?? '',
    is_inspiration: props.project?.is_inspiration ?? false,
    is_featured: props.project?.is_featured ?? false,
    is_published: props.project?.is_published ?? true,
    sort_order: props.project?.sort_order ?? 0,
    image: null as File | null,
    gallery: [] as File[],
});

// Existing gallery images, tracked so removals can be sent on submit.
const existingGallery = ref(
    (props.project?.gallery ?? []).map((path, i) => ({
        path,
        url: props.project?.gallery_urls[i] ?? '',
    })),
);

const onImage = (e: Event) => {
    form.image = (e.target as HTMLInputElement).files?.[0] ?? null;
};

const galleryInput = ref<HTMLInputElement | null>(null);

const onGallery = (e: Event) => {
    const files = Array.from((e.target as HTMLInputElement).files ?? []);
    form.gallery = [...form.gallery, ...files].slice(0, 12);
    if (galleryInput.value) {
        galleryInput.value.value = '';
    }
};

const removeNewGallery = (index: number) => {
    form.gallery.splice(index, 1);
};

const removeExistingGallery = (index: number) => {
    existingGallery.value.splice(index, 1);
};

const submit = () => {
    const payload = (data: Record<string, unknown>) => ({
        ...data,
        existing_gallery: existingGallery.value.map((g) => g.path),
    });

    if (props.project) {
        form.transform((d) => ({ ...payload(d), _method: 'put' })).post(
            update({ project: props.project.slug }).url,
            { forceFormData: true },
        );
    } else {
        form.transform(payload).post(store().url, { forceFormData: true });
    }
};

const label = 'text-sm font-medium';
const error = 'mt-1 text-xs text-destructive';
const input =
    'mt-1.5 w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
</script>

<template>
    <Head :title="project ? `Edit ${project.title}` : 'New Project'" />

    <div class="flex flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <Link
            :href="index().url"
            class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="h-4 w-4" /> All projects
        </Link>

        <form class="max-w-2xl space-y-5" @submit.prevent="submit">
            <h1 class="text-xl font-semibold">
                {{ project ? 'Edit project' : 'New portfolio project' }}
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
                    <select
                        id="category"
                        v-model="form.category"
                        :class="input"
                        required
                    >
                        <option
                            v-for="[value, name] in categoryEntries()"
                            :key="value"
                            :value="value"
                        >
                            {{ name }}
                        </option>
                    </select>
                    <p v-if="form.errors.category" :class="error">
                        {{ form.errors.category }}
                    </p>
                </div>
                <div>
                    <Label for="style" :class="label">Style</Label>
                    <Input
                        id="style"
                        v-model="form.style"
                        :class="input"
                        placeholder="e.g. Waterfall island"
                    />
                    <p v-if="form.errors.style" :class="error">
                        {{ form.errors.style }}
                    </p>
                </div>
                <div>
                    <Label for="stone_type" :class="label">Stone type</Label>
                    <Input
                        id="stone_type"
                        v-model="form.stone_type"
                        :class="input"
                    />
                    <p v-if="form.errors.stone_type" :class="error">
                        {{ form.errors.stone_type }}
                    </p>
                </div>
                <div>
                    <Label for="finish" :class="label">Finish</Label>
                    <Input id="finish" v-model="form.finish" :class="input" />
                    <p v-if="form.errors.finish" :class="error">
                        {{ form.errors.finish }}
                    </p>
                </div>
                <div>
                    <Label for="location" :class="label">Location</Label>
                    <Input
                        id="location"
                        v-model="form.location"
                        :class="input"
                    />
                    <p v-if="form.errors.location" :class="error">
                        {{ form.errors.location }}
                    </p>
                </div>
                <div>
                    <Label for="sort_order" :class="label">Sort order</Label>
                    <Input
                        id="sort_order"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        :class="input"
                    />
                    <p v-if="form.errors.sort_order" :class="error">
                        {{ form.errors.sort_order }}
                    </p>
                </div>
            </div>

            <div>
                <Label for="description" :class="label">Description</Label>
                <textarea
                    id="description"
                    v-model="form.description"
                    :class="input"
                    rows="4"
                />
                <p v-if="form.errors.description" :class="error">
                    {{ form.errors.description }}
                </p>
            </div>

            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm">
                    <input
                        v-model="form.is_inspiration"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />
                    Design inspiration (not a completed project)
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input
                        v-model="form.is_featured"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />
                    Featured
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input
                        v-model="form.is_published"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />
                    Published
                </label>
            </div>

            <div>
                <Label for="image" :class="label"
                    >Main image
                    {{ project ? '(leave empty to keep current)' : '*' }}</Label
                >
                <input
                    id="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="mt-1.5 block w-full text-sm"
                    @change="onImage"
                />
                <img
                    v-if="project?.image_url && !form.image"
                    :src="project.image_url"
                    alt=""
                    class="mt-2 h-24 w-36 rounded-md object-cover"
                />
                <p v-if="form.errors.image" :class="error">
                    {{ form.errors.image }}
                </p>
            </div>

            <div>
                <Label :class="label">Gallery images (up to 12)</Label>
                <input
                    ref="galleryInput"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                    class="mt-1.5 block w-full text-sm"
                    @change="onGallery"
                />
                <p v-if="form.errors.gallery" :class="error">
                    {{ form.errors.gallery }}
                </p>

                <div
                    v-if="existingGallery.length"
                    class="mt-3 grid grid-cols-3 gap-3 sm:grid-cols-4"
                >
                    <div
                        v-for="(img, i) in existingGallery"
                        :key="img.path"
                        class="group relative"
                    >
                        <img
                            :src="img.url"
                            :alt="`Gallery image ${i + 1}`"
                            class="aspect-[4/3] w-full rounded-md object-cover"
                        />
                        <button
                            type="button"
                            class="absolute top-1 right-1 flex h-6 w-6 items-center justify-center rounded-full bg-destructive text-white opacity-90 hover:opacity-100"
                            :aria-label="`Remove gallery image ${i + 1}`"
                            @click="removeExistingGallery(i)"
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>

                <ul v-if="form.gallery.length" class="mt-3 space-y-1.5">
                    <li
                        v-for="(file, i) in form.gallery"
                        :key="i"
                        class="flex items-center justify-between rounded-md bg-muted px-3 py-1.5 text-xs"
                    >
                        <span class="truncate">{{ file.name }} (new)</span>
                        <button
                            type="button"
                            class="ml-3 font-medium text-destructive"
                            @click="removeNewGallery(i)"
                        >
                            Remove
                        </button>
                    </li>
                </ul>
            </div>

            <Button type="submit" :disabled="form.processing">
                {{
                    form.processing
                        ? 'Saving…'
                        : project
                          ? 'Save changes'
                          : 'Create project'
                }}
            </Button>
        </form>
    </div>
</template>
