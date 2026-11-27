<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Download } from '@lucide/vue';
import { attachment, index, update } from '@/routes/admin/quotes';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import type { AdminQuote } from '@/types/site';

const props = defineProps<{
    quote: AdminQuote;
    statuses: string[];
}>();

const form = useForm({
    status: props.quote.status,
});

const save = () => {
    form.patch(update({ quoteRequest: props.quote.id }).url);
};

const detailLabels: Record<string, string> = {
    memorial_type: 'Memorial type',
    preferred_design: 'Preferred design',
    engraving_requirements: 'Engraving requirements',
    portrait_required: 'Portrait required',
    cemetery_location: 'Cemetery location',
    installation_required: 'Installation required',
    island_required: 'Island required',
    sink_cutout: 'Sink cut-out',
    hob_cutout: 'Hob cut-out',
    backsplash: 'Backsplash',
    existing_countertop: 'Replacing existing countertop',
    new_kitchen: 'New kitchen',
};

const detailValue = (value: unknown) =>
    typeof value === 'boolean' ? (value ? 'Yes' : 'No') : String(value);
</script>

<template>
    <Head :title="`Quote from ${quote.name}`" />

    <div class="flex flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
        <Link
            :href="index().url"
            class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="h-4 w-4" /> All quote requests
        </Link>

        <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
            <div class="space-y-6">
                <section class="rounded-xl border p-5">
                    <h1 class="text-xl font-semibold">{{ quote.name }}</h1>
                    <dl
                        class="mt-4 grid gap-x-8 gap-y-3 text-sm sm:grid-cols-2"
                    >
                        <div>
                            <dt class="text-muted-foreground">WhatsApp</dt>
                            <dd class="font-medium">{{ quote.whatsapp }}</dd>
                        </div>
                        <div v-if="quote.email">
                            <dt class="text-muted-foreground">Email</dt>
                            <dd class="font-medium">{{ quote.email }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-foreground">Country</dt>
                            <dd class="font-medium">
                                {{ quote.country
                                }}<template v-if="quote.city"
                                    >, {{ quote.city }}</template
                                >
                            </dd>
                        </div>
                        <div>
                            <dt class="text-muted-foreground">Service</dt>
                            <dd class="font-medium">{{ quote.service }}</dd>
                        </div>
                        <div v-if="quote.project_location">
                            <dt class="text-muted-foreground">
                                Project location
                            </dt>
                            <dd class="font-medium">
                                {{ quote.project_location }}
                            </dd>
                        </div>
                        <div v-if="quote.preferred_stone">
                            <dt class="text-muted-foreground">
                                Preferred stone
                            </dt>
                            <dd class="font-medium">
                                {{ quote.preferred_stone }}
                            </dd>
                        </div>
                        <div v-if="quote.dimensions">
                            <dt class="text-muted-foreground">Dimensions</dt>
                            <dd class="font-medium">{{ quote.dimensions }}</dd>
                        </div>
                        <div v-if="quote.budget">
                            <dt class="text-muted-foreground">Budget</dt>
                            <dd class="font-medium">{{ quote.budget }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-foreground">Received</dt>
                            <dd class="font-medium">
                                {{
                                    new Date(quote.created_at).toLocaleString(
                                        'en-GB',
                                    )
                                }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section v-if="quote.message" class="rounded-xl border p-5">
                    <h2 class="text-sm font-semibold tracking-wide uppercase">
                        Message
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed whitespace-pre-line">
                        {{ quote.message }}
                    </p>
                </section>

                <section
                    v-if="quote.details && Object.keys(quote.details).length"
                    class="rounded-xl border p-5"
                >
                    <h2 class="text-sm font-semibold tracking-wide uppercase">
                        Service details
                    </h2>
                    <dl
                        class="mt-3 grid gap-x-8 gap-y-2.5 text-sm sm:grid-cols-2"
                    >
                        <div v-for="(value, key) in quote.details" :key="key">
                            <dt class="text-muted-foreground">
                                {{ detailLabels[key] ?? key }}
                            </dt>
                            <dd class="font-medium whitespace-pre-line">
                                {{ detailValue(value) }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section
                    v-if="quote.attachments?.length"
                    class="rounded-xl border p-5"
                >
                    <h2 class="text-sm font-semibold tracking-wide uppercase">
                        Attachments
                    </h2>
                    <ul class="mt-3 space-y-2">
                        <li v-for="(file, i) in quote.attachments" :key="i">
                            <a
                                :href="
                                    attachment({
                                        quoteRequest: quote.id,
                                        index: i,
                                    }).url
                                "
                                class="inline-flex items-center gap-2 text-sm font-medium text-primary hover:underline"
                            >
                                <Download class="h-4 w-4" />
                                {{ file.name }}
                            </a>
                        </li>
                    </ul>
                </section>
            </div>

            <aside class="h-fit rounded-xl border p-5">
                <h2 class="text-sm font-semibold tracking-wide uppercase">
                    Status
                </h2>
                <div class="mt-3">
                    <Label for="status" class="sr-only">Status</Label>
                    <select
                        id="status"
                        v-model="form.status"
                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                    >
                        <option v-for="s in statuses" :key="s" :value="s">
                            {{ s }}
                        </option>
                    </select>
                </div>
                <Button
                    class="mt-3 w-full"
                    :disabled="form.processing"
                    @click="save"
                >
                    {{ form.processing ? 'Saving…' : 'Update status' }}
                </Button>
            </aside>
        </div>
    </div>
</template>
