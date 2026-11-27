<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/stones';
import type { SiteStone } from '@/types/site';

const props = defineProps<{
    stone:
        | (SiteStone & {
              id: number;
              is_published: boolean;
              is_featured: boolean;
              sort_order: number;
          })
        | null;
}>();

const form = useForm({
    name: props.stone?.name ?? '',
    colour: props.stone?.colour ?? '',
    finish: props.stone?.finish ?? '',
    pattern: props.stone?.pattern ?? '',
    description: props.stone?.description ?? '',
    applications: (props.stone?.applications ?? []).join(', '),
    is_featured: props.stone?.is_featured ?? false,
    is_published: props.stone?.is_published ?? true,
    sort_order: props.stone?.sort_order ?? 0,
    image: null as File | null,
});

const onImage = (e: Event) => {
    form.image = (e.target as HTMLInputElement).files?.[0] ?? null;
};

const submit = () => {
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    const payload = (data: any) => ({
        ...data,
        applications: String(data.applications)
            .split(',')
            .map((s: string) => s.trim())
            .filter(Boolean),
    });

    if (props.stone) {
        form.transform((d) => ({ ...payload(d), _method: 'put' })).post(
            update({ stone: props.stone.slug }).url,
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
    <Head :title="stone ? `Edit ${stone.name}` : 'New Stone'" />

    <div class="flex flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <Link
            :href="index().url"
            class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="h-4 w-4" /> All stones
        </Link>

        <form class="max-w-2xl space-y-5" @submit.prevent="submit">
            <h1 class="text-xl font-semibold">
                {{ stone ? 'Edit stone' : 'New stone' }}
            </h1>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <Label for="name" :class="label">Name *</Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        :class="input"
                        required
                    />
                    <p v-if="form.errors.name" :class="error">
                        {{ form.errors.name }}
                    </p>
                </div>
                <div>
                    <Label for="colour" :class="label">Colour *</Label>
                    <Input
                        id="colour"
                        v-model="form.colour"
                        :class="input"
                        required
                        placeholder="e.g. Black"
                    />
                    <p v-if="form.errors.colour" :class="error">
                        {{ form.errors.colour }}
                    </p>
                </div>
                <div>
                    <Label for="finish" :class="label">Finish</Label>
                    <Input
                        id="finish"
                        v-model="form.finish"
                        :class="input"
                        placeholder="e.g. Polished"
                    />
                    <p v-if="form.errors.finish" :class="error">
                        {{ form.errors.finish }}
                    </p>
                </div>
                <div>
                    <Label for="pattern" :class="label">Pattern</Label>
                    <Input
                        id="pattern"
                        v-model="form.pattern"
                        :class="input"
                        placeholder="e.g. Veined"
                    />
                    <p v-if="form.errors.pattern" :class="error">
                        {{ form.errors.pattern }}
                    </p>
                </div>
                <div>
                    <Label for="applications" :class="label"
                        >Applications (comma-separated)</Label
                    >
                    <Input
                        id="applications"
                        v-model="form.applications"
                        :class="input"
                        placeholder="Kitchen tops, vanities"
                    />
                    <p v-if="form.errors.applications" :class="error">
                        {{ form.errors.applications }}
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
                    rows="3"
                />
                <p v-if="form.errors.description" :class="error">
                    {{ form.errors.description }}
                </p>
            </div>

            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm"
                    ><input
                        v-model="form.is_featured"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />
                    Featured</label
                >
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
                    >Image
                    {{ stone ? '(leave empty to keep current)' : '*' }}</Label
                >
                <input
                    id="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="mt-1.5 block w-full text-sm"
                    @change="onImage"
                />
                <img
                    v-if="stone?.image_url && !form.image"
                    :src="stone.image_url"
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
                        : stone
                          ? 'Save changes'
                          : 'Create stone'
                }}
            </Button>
        </form>
    </div>
</template>
