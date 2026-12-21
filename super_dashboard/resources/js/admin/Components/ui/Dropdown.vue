<script setup lang="ts">
/**
 * Action menu.
 *   <Dropdown>
 *       <template #trigger><Button icon variant="ghost" aria-label="Actions"><Ellipsis class="size-4" /></Button></template>
 *       <DropdownItem :icon="Pencil" :href="...">Edit</DropdownItem>
 *       <DropdownItem :icon="Trash2" tone="danger" @select="remove">Delete</DropdownItem>
 *   </Dropdown>
 */
import { DropdownMenuContent, DropdownMenuPortal, DropdownMenuRoot, DropdownMenuTrigger } from 'reka-ui';
import { cn } from '@/lib/utils';

withDefaults(defineProps<{ align?: 'start' | 'center' | 'end'; width?: string }>(), { align: 'end', width: 'min-w-48' });
</script>

<template>
    <DropdownMenuRoot>
        <DropdownMenuTrigger as-child><slot name="trigger" /></DropdownMenuTrigger>
        <DropdownMenuPortal>
            <DropdownMenuContent :align="align" :side-offset="6" :class="cn('z-[70] rounded-lg bg-surface p-1 shadow-pop outline-none data-[state=open]:animate-pop-in', width)">
                <slot />
            </DropdownMenuContent>
        </DropdownMenuPortal>
    </DropdownMenuRoot>
</template>
