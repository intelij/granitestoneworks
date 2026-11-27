<script setup lang="ts">
import SiteFooter from '@/components/site/SiteFooter.vue';
import SiteHeader from '@/components/site/SiteHeader.vue';
import WhatsAppWidget from '@/components/site/WhatsAppWidget.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-paper text-ink-900 antialiased">
        <SiteHeader />
        <main class="flex-1">
            <slot />
        </main>
        <SiteFooter />
        <WhatsAppWidget />
    </div>
</template>
