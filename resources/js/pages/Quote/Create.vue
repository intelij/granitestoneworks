<script setup lang="ts">
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { MessageCircle, Upload } from '@lucide/vue';
import { computed, ref } from 'vue';
import PageHero from '@/components/site/PageHero.vue';
import Seo from '@/components/site/Seo.vue';
import { contact } from '@/routes';
import { store } from '@/routes/quote';
import { useAnalytics } from '@/composables/useAnalytics';
import { useWhatsApp } from '@/composables/useWhatsApp';
import type { SeoMeta } from '@/types/site';

const props = defineProps<{
    seo: SeoMeta;
    jsonLd?: Record<string, unknown>[];
    serviceOptions: { value: string; label: string }[];
    countries: string[];
    stones: string[];
    prefill: { service?: string; message?: string };
}>();

const page = usePage();
const flash = computed(() => page.props.flash as { success?: string });
const { whatsappUrl, isConfigured } = useWhatsApp();
const { trackEvent } = useAnalytics();

const started = ref(false);
const markStarted = () => {
    if (!started.value) {
        started.value = true;
        trackEvent('quote_form_start', {});
    }
};

const form = useForm({
    website: '',
    name: '',
    whatsapp: '',
    email: '',
    country: 'Zimbabwe',
    city: '',
    service: props.prefill.service ?? 'kitchen-countertop',
    project_location: '',
    preferred_stone: '',
    dimensions: '',
    budget: '',
    message: props.prefill.message ?? '',
    memorial_type: '',
    preferred_design: '',
    engraving_requirements: '',
    portrait_required: false,
    cemetery_location: '',
    installation_required: false,
    island_required: false,
    sink_cutout: false,
    hob_cutout: false,
    backsplash: false,
    existing_countertop: false,
    new_kitchen: false,
    attachments: [] as File[],
});

const isMemorial = computed(() =>
    ['tombstone-memorial', 'grave-surround', 'memorial-restoration'].includes(
        form.service,
    ),
);
const isKitchen = computed(() =>
    [
        'kitchen-countertop',
        'kitchen-island',
        'vanity-bathroom',
        'bar-reception',
        'fireplace-custom',
    ].includes(form.service),
);

const kitchenOptions = [
    { key: 'island_required', label: 'Kitchen island required' },
    { key: 'sink_cutout', label: 'Sink cut-out' },
    { key: 'hob_cutout', label: 'Hob / cooktop cut-out' },
    { key: 'backsplash', label: 'Backsplash' },
    { key: 'existing_countertop', label: 'Replacing an existing countertop' },
    { key: 'new_kitchen', label: 'New kitchen' },
] as const;

const fileInput = ref<HTMLInputElement | null>(null);

const onFiles = (event: Event) => {
    const input = event.target as HTMLInputElement;
    form.attachments = Array.from(input.files ?? []).slice(0, 5);
};

const removeFile = (index: number) => {
    form.attachments.splice(index, 1);
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const submit = () => {
    form.post(store().url, {
        forceFormData: true,
        onSuccess: () => trackEvent('quote_submit', { service: form.service }),
    });
};

const label =
    'block text-xs font-semibold tracking-[0.12em] uppercase text-ink-700';
const input =
    'mt-2 w-full rounded-xl border border-ink-200 bg-white px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:border-bronze-500 focus:outline-none focus:ring-2 focus:ring-bronze-500/20';
const error = 'mt-1.5 text-xs text-red-700';
</script>

<template>
    <Seo :seo="seo" :json-ld="jsonLd" />

    <PageHero
        eyebrow="Request a quote"
        title="Request a quote from anywhere in the world."
        subtitle="Tell us about your project — we'll review your requirements and prepare a quotation. No obligation."
    />

    <section class="bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
            <div
                v-if="flash?.success"
                v-reveal
                class="rounded-2xl border border-green-200 bg-green-50 p-6"
                role="status"
            >
                <h2 class="font-display text-xl font-semibold text-green-900">
                    Thank you
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-green-800">
                    {{ flash.success }}
                </p>
                <a
                    v-if="isConfigured"
                    :href="whatsappUrl('general') ?? '#'"
                    target="_blank"
                    rel="noopener"
                    class="mt-4 inline-flex items-center gap-2 text-xs font-semibold tracking-[0.14em] text-green-800 uppercase"
                >
                    <MessageCircle class="h-4 w-4" /> Follow up on WhatsApp
                </a>
            </div>

            <form
                v-else
                class="rounded-2xl border border-stoneline bg-white p-6 sm:p-9"
                @submit.prevent="submit"
            >
                <!-- Honeypot -->
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input
                        id="website"
                        v-model="form.website"
                        type="text"
                        tabindex="-1"
                        autocomplete="off"
                    />
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" :class="label">Full name *</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            :class="input"
                            required
                            autocomplete="name"
                            @focus="markStarted"
                        />
                        <p v-if="form.errors.name" :class="error">
                            {{ form.errors.name }}
                        </p>
                    </div>
                    <div>
                        <label for="whatsapp" :class="label"
                            >WhatsApp number *</label
                        >
                        <input
                            id="whatsapp"
                            v-model="form.whatsapp"
                            type="tel"
                            :class="input"
                            required
                            placeholder="+263 ..."
                            autocomplete="tel"
                        />
                        <p v-if="form.errors.whatsapp" :class="error">
                            {{ form.errors.whatsapp }}
                        </p>
                    </div>
                    <div>
                        <label for="email" :class="label">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            :class="input"
                            autocomplete="email"
                        />
                        <p v-if="form.errors.email" :class="error">
                            {{ form.errors.email }}
                        </p>
                    </div>
                    <div>
                        <label for="country" :class="label">Country *</label>
                        <select
                            id="country"
                            v-model="form.country"
                            :class="input"
                            required
                        >
                            <option
                                v-for="country in countries"
                                :key="country"
                                :value="country"
                            >
                                {{ country }}
                            </option>
                        </select>
                        <p v-if="form.errors.country" :class="error">
                            {{ form.errors.country }}
                        </p>
                    </div>
                    <div>
                        <label for="city" :class="label">City</label>
                        <input
                            id="city"
                            v-model="form.city"
                            type="text"
                            :class="input"
                            autocomplete="address-level2"
                        />
                        <p v-if="form.errors.city" :class="error">
                            {{ form.errors.city }}
                        </p>
                    </div>
                    <div>
                        <label for="service" :class="label"
                            >Service required *</label
                        >
                        <select
                            id="service"
                            v-model="form.service"
                            :class="input"
                            required
                        >
                            <option
                                v-for="option in serviceOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                        <p v-if="form.errors.service" :class="error">
                            {{ form.errors.service }}
                        </p>
                    </div>
                    <div>
                        <label for="project_location" :class="label"
                            >Project location in Zimbabwe</label
                        >
                        <input
                            id="project_location"
                            v-model="form.project_location"
                            type="text"
                            :class="input"
                            placeholder="e.g. Harare, Borrowdale"
                        />
                        <p v-if="form.errors.project_location" :class="error">
                            {{ form.errors.project_location }}
                        </p>
                    </div>
                    <div>
                        <label for="preferred_stone" :class="label"
                            >Preferred stone</label
                        >
                        <select
                            id="preferred_stone"
                            v-model="form.preferred_stone"
                            :class="input"
                        >
                            <option value="">Not sure yet</option>
                            <option
                                v-for="stone in stones"
                                :key="stone"
                                :value="stone"
                            >
                                {{ stone }}
                            </option>
                        </select>
                        <p v-if="form.errors.preferred_stone" :class="error">
                            {{ form.errors.preferred_stone }}
                        </p>
                    </div>
                    <div>
                        <label for="dimensions" :class="label"
                            >Approximate dimensions</label
                        >
                        <input
                            id="dimensions"
                            v-model="form.dimensions"
                            type="text"
                            :class="input"
                            placeholder="e.g. 3m x 600mm"
                        />
                        <p v-if="form.errors.dimensions" :class="error">
                            {{ form.errors.dimensions }}
                        </p>
                    </div>
                    <div>
                        <label for="budget" :class="label"
                            >Budget range (optional)</label
                        >
                        <input
                            id="budget"
                            v-model="form.budget"
                            type="text"
                            :class="input"
                            placeholder="Optional"
                        />
                        <p v-if="form.errors.budget" :class="error">
                            {{ form.errors.budget }}
                        </p>
                    </div>
                </div>

                <!-- Memorial fields -->
                <fieldset
                    v-if="isMemorial"
                    class="mt-8 rounded-2xl border border-stoneline bg-ivory p-6"
                >
                    <legend
                        class="px-2 text-xs font-semibold tracking-[0.16em] text-ink-700 uppercase"
                    >
                        Memorial details
                    </legend>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="memorial_type" :class="label"
                                >Memorial type</label
                            >
                            <select
                                id="memorial_type"
                                v-model="form.memorial_type"
                                :class="input"
                            >
                                <option value="">Select…</option>
                                <option value="single">Single</option>
                                <option value="double">Double</option>
                                <option value="family">Family</option>
                                <option value="grave-surround">
                                    Grave surround
                                </option>
                                <option value="restoration">Restoration</option>
                                <option value="other">Other</option>
                            </select>
                            <p v-if="form.errors.memorial_type" :class="error">
                                {{ form.errors.memorial_type }}
                            </p>
                        </div>
                        <div>
                            <label for="cemetery_location" :class="label"
                                >Cemetery / location</label
                            >
                            <input
                                id="cemetery_location"
                                v-model="form.cemetery_location"
                                type="text"
                                :class="input"
                            />
                            <p
                                v-if="form.errors.cemetery_location"
                                :class="error"
                            >
                                {{ form.errors.cemetery_location }}
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="preferred_design" :class="label"
                                >Preferred design</label
                            >
                            <input
                                id="preferred_design"
                                v-model="form.preferred_design"
                                type="text"
                                :class="input"
                                placeholder="Describe or reference a design"
                            />
                            <p
                                v-if="form.errors.preferred_design"
                                :class="error"
                            >
                                {{ form.errors.preferred_design }}
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="engraving_requirements" :class="label"
                                >Engraving requirements</label
                            >
                            <textarea
                                id="engraving_requirements"
                                v-model="form.engraving_requirements"
                                :class="input"
                                rows="3"
                                placeholder="Names, dates, epitaph, religious symbols, portrait…"
                            />
                            <p
                                v-if="form.errors.engraving_requirements"
                                :class="error"
                            >
                                {{ form.errors.engraving_requirements }}
                            </p>
                        </div>
                        <label
                            class="flex items-center gap-2.5 text-sm text-ink-700"
                        >
                            <input
                                v-model="form.portrait_required"
                                type="checkbox"
                                class="h-4 w-4 rounded border-ink-300 text-bronze-600"
                            />
                            Portrait engraving required
                        </label>
                        <label
                            class="flex items-center gap-2.5 text-sm text-ink-700"
                        >
                            <input
                                v-model="form.installation_required"
                                type="checkbox"
                                class="h-4 w-4 rounded border-ink-300 text-bronze-600"
                            />
                            Installation required
                        </label>
                    </div>
                </fieldset>

                <!-- Kitchen fields -->
                <fieldset
                    v-if="isKitchen"
                    class="mt-8 rounded-2xl border border-stoneline bg-ivory p-6"
                >
                    <legend
                        class="px-2 text-xs font-semibold tracking-[0.16em] text-ink-700 uppercase"
                    >
                        Kitchen details
                    </legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label
                            v-for="item in kitchenOptions"
                            :key="item.key"
                            class="flex items-center gap-2.5 text-sm text-ink-700"
                        >
                            <input
                                v-model="form[item.key]"
                                type="checkbox"
                                class="h-4 w-4 rounded border-ink-300 text-bronze-600"
                            />
                            {{ item.label }}
                        </label>
                    </div>
                </fieldset>

                <div class="mt-6">
                    <label for="message" :class="label">Message</label>
                    <textarea
                        id="message"
                        v-model="form.message"
                        :class="input"
                        rows="4"
                        placeholder="Tell us about your project — measurements, ideas, timelines…"
                    />
                    <p v-if="form.errors.message" :class="error">
                        {{ form.errors.message }}
                    </p>
                </div>

                <div class="mt-6">
                    <label for="attachments" :class="label"
                        >Photos &amp; plans (optional)</label
                    >
                    <label
                        for="attachments"
                        class="mt-2 flex cursor-pointer items-center justify-center gap-2.5 rounded-xl border border-dashed border-ink-300 bg-ivory px-4 py-6 text-sm text-ink-600 transition-colors hover:border-bronze-400"
                    >
                        <Upload
                            class="h-4 w-4 text-bronze-600"
                            aria-hidden="true"
                        />
                        Attach photos, plans or drawings — up to 5 files (JPG,
                        PNG, WEBP, HEIC, PDF; max 10 MB each)
                    </label>
                    <input
                        id="attachments"
                        ref="fileInput"
                        type="file"
                        class="hidden"
                        multiple
                        accept=".jpg,.jpeg,.png,.webp,.heic,.pdf"
                        @change="onFiles"
                    />
                    <ul v-if="form.attachments.length" class="mt-3 space-y-1.5">
                        <li
                            v-for="(file, i) in form.attachments"
                            :key="i"
                            class="flex items-center justify-between rounded-lg bg-ivory px-3.5 py-2 text-xs text-ink-700"
                        >
                            <span class="truncate">{{ file.name }}</span>
                            <button
                                type="button"
                                class="ml-3 font-semibold text-bronze-700"
                                @click="removeFile(i)"
                            >
                                Remove
                            </button>
                        </li>
                    </ul>
                    <p v-if="form.errors.attachments" :class="error">
                        {{ form.errors.attachments }}
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-8 w-full rounded-full bg-ink-900 px-7 py-4 text-xs font-semibold tracking-[0.18em] text-ivory uppercase transition-colors hover:bg-bronze-700 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {{ form.processing ? 'Sending…' : 'Submit Quote Request' }}
                </button>

                <p
                    class="mt-4 text-center text-xs leading-relaxed text-ink-500"
                >
                    Prefer to chat first?
                    <Link
                        :href="contact().url"
                        class="font-semibold text-bronze-700"
                        >Contact us</Link
                    >
                    <template v-if="isConfigured">
                        or
                        <a
                            :href="whatsappUrl('general') ?? '#'"
                            target="_blank"
                            rel="noopener"
                            class="font-semibold text-bronze-700"
                        >
                            message us on WhatsApp </a
                        >.
                    </template>
                </p>
            </form>
        </div>
    </section>
</template>
