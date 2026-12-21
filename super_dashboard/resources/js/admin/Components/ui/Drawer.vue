<script setup lang="ts">
import { X } from '@lucide/vue';
import { DialogClose, DialogContent, DialogDescription, DialogOverlay, DialogPortal, DialogRoot, DialogTitle } from 'reka-ui';
import { cn } from '@/lib/utils';

const open = defineModel<boolean>('open', { default: false });

withDefaults(defineProps<{ title: string; description?: string; width?: 'md' | 'lg' | 'xl' }>(), { width: 'md' });

const widths = { md: 'max-w-md', lg: 'max-w-xl', xl: 'max-w-3xl' };
</script>

<template>
    <DialogRoot v-model:open="open">
        <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-50 bg-ink/40 data-[state=open]:animate-fade-in" />
            <DialogContent :class="cn('fixed inset-y-0 right-0 z-50 flex w-full flex-col bg-surface shadow-modal outline-none data-[state=open]:animate-slide-left', widths[width])">
                <header class="flex items-start justify-between gap-4 border-b border-line px-6 py-4">
                    <div class="min-w-0">
                        <DialogTitle class="text-base font-semibold text-ink">{{ title }}</DialogTitle>
                        <DialogDescription v-if="description" class="mt-0.5 text-[13px] text-muted">{{ description }}</DialogDescription>
                    </div>
                    <DialogClose class="-mr-2 inline-grid size-8 shrink-0 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink" aria-label="Close">
                        <X class="size-4" />
                    </DialogClose>
                </header>
                <div class="scroll-slim min-h-0 flex-1 overflow-y-auto px-6 py-5"><slot /></div>
                <footer v-if="$slots.footer" class="flex items-center justify-end gap-2 border-t border-line bg-canvas/60 px-6 py-3.5"><slot name="footer" /></footer>
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
</template>
