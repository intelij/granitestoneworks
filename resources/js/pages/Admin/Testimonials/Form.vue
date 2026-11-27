<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/admin/testimonials';
import type { SiteTestimonial } from '@/types/site';

const props = defineProps<{
    testimonial:
        | (SiteTestimonial & {
              id: number;
              is_published: boolean;
              sort_order: number;
          })
        | null;
}>();

const form = useForm({
    name: props.testimonial?.name ?? '',
    location: props.testimonial?.location ?? '',
    service: props.testimonial?.service ?? '',
    quote: props.testimonial?.quote ?? '',
    is_published: props.testimonial?.is_published ?? true,
    sort_order: props.testimonial?.sort_order ?? 0,
});

const submit = () => {
    if (props.testimonial) {
        form.put(update({ testimonial: props.testimonial.id }).url);
    } else {
        form.post(store().url);
    }
};

const label = 'text-sm font-medium';
const error = 'mt-1 text-xs text-destructive';
const input =
    'mt-1.5 w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
</script>

<template>
    <Head
        :title="testimonial ? `Edit ${testimonial.name}` : 'New Testimonial'"
    />

    <div class="flex flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <Link
            :href="index().url"
            class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="h-4 w-4" /> All testimonials
        </Link>

        <form class="max-w-2xl space-y-5" @submit.prevent="submit">
            <h1 class="text-xl font-semibold">
                {{ testimonial ? 'Edit testimonial' : 'New testimonial' }}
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
                    <Label for="location" :class="label">Location</Label>
                    <Input
                        id="location"
                        v-model="form.location"
                        :class="input"
                        placeholder="e.g. Harare"
                    />
                    <p v-if="form.errors.location" :class="error">
                        {{ form.errors.location }}
                    </p>
                </div>
                <div>
                    <Label for="service" :class="label">Service</Label>
                    <Input
                        id="service"
                        v-model="form.service"
                        :class="input"
                        placeholder="e.g. Kitchen top"
                    />
                    <p v-if="form.errors.service" :class="error">
                        {{ form.errors.service }}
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
                <Label for="quote" :class="label">Quote *</Label>
                <textarea
                    id="quote"
                    v-model="form.quote"
                    :class="input"
                    rows="4"
                    required
                />
                <p v-if="form.errors.quote" :class="error">
                    {{ form.errors.quote }}
                </p>
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input
                    v-model="form.is_published"
                    type="checkbox"
                    class="h-4 w-4 rounded border-input"
                />
                Published
            </label>

            <Button type="submit" :disabled="form.processing">
                {{
                    form.processing
                        ? 'Saving…'
                        : testimonial
                          ? 'Save changes'
                          : 'Create testimonial'
                }}
            </Button>
        </form>
    </div>
</template>
