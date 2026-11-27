<script setup lang="ts">
import { X } from '@lucide/vue';
import { watch } from 'vue';

const props = defineProps<{
    src: string | null;
    alt?: string;
}>();

const emit = defineEmits<{
    close: [];
}>();

const onKeydown = (e: KeyboardEvent) => {
    if (e.key === 'Escape') {
        emit('close');
    }
};

watch(
    () => props.src,
    (src) => {
        if (src) {
            window.addEventListener('keydown', onKeydown);
            document.body.style.overflow = 'hidden';
        } else {
            window.removeEventListener('keydown', onKeydown);
            document.body.style.overflow = '';
        }
    },
);
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="src"
                class="fixed inset-0 z-[60] flex items-center justify-center bg-ink-950/90 p-4"
                role="dialog"
                aria-modal="true"
                :aria-label="alt ?? 'Image preview'"
                @click.self="emit('close')"
            >
                <button
                    type="button"
                    class="absolute top-4 right-4 flex h-11 w-11 items-center justify-center rounded-full bg-ivory/10 text-ivory transition-colors hover:bg-ivory/20"
                    aria-label="Close"
                    @click="emit('close')"
                >
                    <X class="h-6 w-6" />
                </button>
                <img
                    :src="src"
                    :alt="alt ?? ''"
                    class="max-h-[85vh] max-w-full rounded-xl object-contain"
                />
            </div>
        </Transition>
    </Teleport>
</template>
