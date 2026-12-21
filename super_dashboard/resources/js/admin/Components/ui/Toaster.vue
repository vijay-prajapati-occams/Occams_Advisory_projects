<script setup lang="ts">
/** Global toast stack. Server flash messages (success / error / info) are turned into toasts automatically. */
import { usePage } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, Info, X } from '@lucide/vue';
import { watch } from 'vue';
import { useToast } from '@/composables/useToast';
import type { SharedProps } from '@/types';

const page = usePage<SharedProps>();
const toast = useToast();

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
        if (flash?.info) toast.info(flash.info);
    },
    { immediate: true, deep: true },
);

const icons = { success: CircleCheck, error: CircleAlert, info: Info };
const tones = { success: 'text-success', error: 'text-danger', info: 'text-info' };
</script>

<template>
    <div class="pointer-events-none fixed inset-x-0 bottom-0 z-[80] flex flex-col items-center gap-2 p-4 sm:items-end sm:p-6" aria-live="polite">
        <TransitionGroup enter-active-class="transition duration-300 ease-out" enter-from-class="translate-y-3 opacity-0" leave-active-class="transition duration-200" leave-to-class="translate-x-4 opacity-0">
            <div v-for="item in toast.toasts" :key="item.id" :role="item.tone === 'error' ? 'alert' : 'status'"
                 class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-lg bg-surface px-4 py-3 shadow-pop">
                <component :is="icons[item.tone]" class="mt-0.5 size-[18px] shrink-0" :class="tones[item.tone]" aria-hidden="true" />
                <p class="min-w-0 flex-1 text-[13px] font-medium leading-snug text-ink">{{ item.message }}</p>
                <button type="button" class="-mr-1 inline-grid size-6 shrink-0 place-items-center rounded text-faint hover:text-ink" aria-label="Dismiss" @click="toast.dismiss(item.id)">
                    <X class="size-3.5" />
                </button>
            </div>
        </TransitionGroup>
    </div>
</template>
