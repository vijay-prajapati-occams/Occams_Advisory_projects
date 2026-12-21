<script setup lang="ts">
/** Rendered once in the layout; driven by the useConfirm() composable. */
import { TriangleAlert } from '@lucide/vue';
import { AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogOverlay, AlertDialogPortal, AlertDialogRoot, AlertDialogTitle } from 'reka-ui';
import { computed, ref, watch } from 'vue';
import { confirmState, settleConfirm } from '@/composables/useConfirm';
import Button from './Button.vue';

const typed = ref('');
watch(() => confirmState.open, (open) => open && (typed.value = ''));

const blocked = computed(() => Boolean(confirmState.options.requireText) && typed.value.trim() !== confirmState.options.requireText);
</script>

<template>
    <AlertDialogRoot :open="confirmState.open" @update:open="(value) => !value && settleConfirm(false)">
        <AlertDialogPortal>
            <AlertDialogOverlay class="fixed inset-0 z-[60] bg-ink/45 backdrop-blur-[2px] data-[state=open]:animate-fade-in" />
            <AlertDialogContent class="fixed left-1/2 top-1/2 z-[60] w-[calc(100vw-2rem)] max-w-md -translate-x-1/2 -translate-y-1/2 rounded-xl bg-surface p-6 shadow-modal outline-none data-[state=open]:animate-slide-up">
                <div class="flex gap-4">
                    <span v-if="confirmState.options.tone === 'danger'" class="inline-grid size-10 shrink-0 place-items-center rounded-full bg-danger-soft text-danger">
                        <TriangleAlert class="size-5" aria-hidden="true" />
                    </span>
                    <div class="min-w-0">
                        <AlertDialogTitle class="text-base font-semibold text-ink">{{ confirmState.options.title }}</AlertDialogTitle>
                        <AlertDialogDescription class="mt-1.5 text-[13px] leading-relaxed text-muted">
                            {{ confirmState.options.message ?? 'Please confirm you want to continue.' }}
                        </AlertDialogDescription>
                    </div>
                </div>

                <div v-if="confirmState.options.requireText" class="mt-4">
                    <label class="label" for="confirm-text">Type <span class="font-mono text-danger">{{ confirmState.options.requireText }}</span> to confirm</label>
                    <input id="confirm-text" v-model="typed" class="control" autocomplete="off" />
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <AlertDialogCancel as-child><Button variant="secondary">{{ confirmState.options.cancelLabel ?? 'Cancel' }}</Button></AlertDialogCancel>
                    <!-- A plain button (not AlertDialogAction): confirming must resolve "true" before the dialog's own close handler runs. -->
                    <Button :variant="confirmState.options.tone === 'danger' ? 'danger' : 'primary'" :disabled="blocked" @click="settleConfirm(true)">
                        {{ confirmState.options.confirmLabel ?? 'Confirm' }}
                    </Button>
                </div>
            </AlertDialogContent>
        </AlertDialogPortal>
    </AlertDialogRoot>
</template>
