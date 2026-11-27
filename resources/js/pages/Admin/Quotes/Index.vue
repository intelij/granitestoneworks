<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { index, show } from '@/routes/admin/quotes';
import type { Paginated } from '@/types/site';
import type { AdminQuote } from '@/types/site';

const props = defineProps<{
    quotes: Paginated<AdminQuote>;
    activeStatus: string | null;
    counts: { all: number; new: number };
}>();

const tabs = [
    { value: null, label: 'All' },
    { value: 'new', label: 'New' },
    { value: 'contacted', label: 'Contacted' },
    { value: 'in-progress', label: 'In progress' },
    { value: 'completed', label: 'Completed' },
    { value: 'closed', label: 'Closed' },
];

const select = (status: string | null) => {
    router.get(
        index({ query: status ? { status } : {} }).url,
        {},
        { preserveState: true },
    );
};

const statusClasses: Record<string, string> = {
    new: 'bg-amber-100 text-amber-800',
    contacted: 'bg-blue-100 text-blue-800',
    'in-progress': 'bg-indigo-100 text-indigo-800',
    completed: 'bg-green-100 text-green-800',
    closed: 'bg-neutral-100 text-neutral-600',
};
</script>

<template>
    <Head title="Quote Requests" />

    <div class="flex flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold">Quote requests</h1>
                <p class="text-sm text-muted-foreground">
                    {{ counts.new }} new of {{ counts.all }} total
                </p>
            </div>
        </div>

        <div
            class="flex flex-wrap gap-2"
            role="group"
            aria-label="Filter by status"
        >
            <button
                v-for="tab in tabs"
                :key="tab.label"
                type="button"
                :class="[
                    'rounded-md border px-3 py-1.5 text-xs font-medium',
                    props.activeStatus === tab.value
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-input bg-background hover:bg-accent',
                ]"
                @click="select(tab.value)"
            >
                {{ tab.label }}
            </button>
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/50 text-left text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Received</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Service</th>
                        <th class="px-4 py-3">Country</th>
                        <th class="px-4 py-3">WhatsApp</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="quote in props.quotes.data"
                        :key="quote.id"
                        class="hover:bg-muted/30"
                    >
                        <td
                            class="px-4 py-3 whitespace-nowrap text-muted-foreground"
                        >
                            {{
                                new Date(quote.created_at).toLocaleDateString(
                                    'en-GB',
                                    {
                                        day: 'numeric',
                                        month: 'short',
                                        year: 'numeric',
                                    },
                                )
                            }}
                        </td>
                        <td class="px-4 py-3 font-medium">{{ quote.name }}</td>
                        <td class="px-4 py-3">{{ quote.service }}</td>
                        <td class="px-4 py-3">{{ quote.country }}</td>
                        <td class="px-4 py-3">{{ quote.whatsapp }}</td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    statusClasses[quote.status] ?? 'bg-muted',
                                ]"
                            >
                                {{ quote.status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <Link
                                :href="show({ quoteRequest: quote.id }).url"
                                class="text-xs font-medium text-primary hover:underline"
                            >
                                View
                            </Link>
                        </td>
                    </tr>
                    <tr v-if="!props.quotes.data.length">
                        <td
                            colspan="7"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            No quote requests yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav
            v-if="props.quotes.links.length > 3"
            class="flex flex-wrap gap-1"
            aria-label="Pagination"
        >
            <Link
                v-for="link in props.quotes.links"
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
