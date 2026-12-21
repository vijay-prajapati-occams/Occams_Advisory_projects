<script setup lang="ts">
import { X } from '@lucide/vue';
import { DialogClose, DialogContent, DialogDescription, DialogOverlay, DialogPortal, DialogRoot, DialogTitle } from 'reka-ui';
import { cn } from '@/lib/utils';

const open = defineModel<boolean>('open', { default: false });

withDefaults(defineProps<{ title: string; description?: string; size?: 'sm' | 'md' | 'lg' | 'xl' | 'full'; flush?: boolean }>(), { size: 'md' });

const sizes = { sm: 'max-w-md', md: 'max-w-xl', lg: 'max-w-3xl', xl: 'max-w-5xl', full: 'max-w-[min(96vw,1400px)]' };
</script>

<template>
    <DialogRoot v-model:open="open">
        <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-50 bg-ink/45 backdrop-blur-[2px] data-[state=open]:animate-fade-in" />
            <DialogContent :class="cn('fixed left-1/2 top-1/2 z-50 flex max-h-[min(92dvh,900px)] w-[calc(100vw-2rem)] -translate-x-1/2 -translate-y-1/2 flex-col rounded-xl bg-surface shadow-modal outline-none data-[state=open]:animate-slide-up', sizes[size])">
                <header class="flex items-start justify-between gap-4 border-b border-line px-6 py-4">
                    <div class="min-w-0">
                        <DialogTitle class="text-base font-semibold text-ink">{{ title }}</DialogTitle>
                        <DialogDescription v-if="description" class="mt-0.5 text-[13px] text-muted">{{ description }}</DialogDescription>
                    </div>
                    <DialogClose class="-mr-2 inline-grid size-8 shrink-0 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink" aria-label="Close">
                        <X class="size-4" />
                    </DialogClose>
                </header>
                <div :class="cn('scroll-slim min-h-0 flex-1 overflow-y-auto', !flush && 'px-6 py-5')"><slot /></div>
                <footer v-if="$slots.footer" class="flex items-center justify-end gap-2 rounded-b-xl border-t border-line bg-canvas/60 px-6 py-3.5"><slot name="footer" /></footer>
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
</template>
