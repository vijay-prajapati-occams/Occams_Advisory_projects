<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { DropdownMenuItem, DropdownMenuSeparator } from 'reka-ui';
import type { Component } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps<{
    icon?: Component;
    tone?: 'default' | 'danger';
    href?: string;
    external?: boolean;
    disabled?: boolean;
    separator?: boolean;
}>();

const emit = defineEmits<{ select: [] }>();

function onSelect(): void {
    if (props.href && props.external) {
        window.open(props.href, '_blank', 'noopener');
    } else if (props.href) {
        router.visit(props.href);
    }
    emit('select');
}
</script>

<template>
    <DropdownMenuSeparator v-if="separator" class="my-1 h-px bg-line" />
    <DropdownMenuItem
        v-else
        :disabled="disabled"
        :class="cn(
            'flex cursor-pointer select-none items-center gap-2.5 rounded-md px-2.5 py-1.5 text-[13px] outline-none transition data-[disabled]:pointer-events-none data-[disabled]:opacity-45',
            tone === 'danger' ? 'text-danger data-[highlighted]:bg-danger-soft' : 'text-ink data-[highlighted]:bg-ink/5',
        )"
        @select="onSelect"
    >
        <component :is="icon" v-if="icon" class="size-4 shrink-0 opacity-70" aria-hidden="true" />
        <span class="min-w-0 flex-1 truncate"><slot /></span>
        <slot name="trailing" />
    </DropdownMenuItem>
</template>
