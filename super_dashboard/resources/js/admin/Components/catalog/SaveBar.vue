<script setup lang="ts">
/**
 * Sticky save bar for long editors. Shows whether there are unsaved changes and keeps the primary
 * action reachable while scrolling. Extra controls (status select, secondary buttons) go in the default slot.
 */
import { CircleAlert, CircleCheck } from '@lucide/vue';
import Button from '@/Components/ui/Button.vue';

defineProps<{
    dirty: boolean;
    processing: boolean;
    /** Number of validation errors returned by the last save. */
    errorCount?: number;
    saveLabel?: string;
    cancelHref?: string;
    disabled?: boolean;
    /** Shown instead of the buttons when the user may only view. */
    readOnlyMessage?: string;
}>();

defineEmits<{ save: [] }>();
</script>

<template>
    <div class="sticky bottom-0 z-20 -mx-4 -mb-6 mt-6 border-t border-line bg-surface/95 px-4 py-3 shadow-[0_-6px_16px_-10px_rgb(20_23_28/0.25)] backdrop-blur sm:-mx-6 sm:-mb-8 sm:px-6">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
            <p v-if="readOnlyMessage" class="text-[13px] text-muted">{{ readOnlyMessage }}</p>
            <template v-else>
                <p class="flex min-w-0 items-center gap-2 text-[13px]" role="status" aria-live="polite">
                    <template v-if="errorCount">
                        <CircleAlert class="size-4 shrink-0 text-danger" aria-hidden="true" />
                        <span class="font-medium text-danger">{{ errorCount }} {{ errorCount === 1 ? 'field needs' : 'fields need' }} attention</span>
                    </template>
                    <template v-else-if="dirty">
                        <span class="size-2 shrink-0 rounded-full bg-brand-500" aria-hidden="true" />
                        <span class="font-medium text-ink">Unsaved changes</span>
                    </template>
                    <template v-else>
                        <CircleCheck class="size-4 shrink-0 text-success" aria-hidden="true" />
                        <span class="text-muted">All changes saved</span>
                    </template>
                </p>
                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <slot />
                    <Button v-if="cancelHref" variant="ghost" :href="cancelHref">Cancel</Button>
                    <Button variant="primary" :loading="processing" :disabled="disabled" @click="$emit('save')">{{ saveLabel ?? 'Save changes' }}</Button>
                </div>
            </template>
        </div>
    </div>
</template>
