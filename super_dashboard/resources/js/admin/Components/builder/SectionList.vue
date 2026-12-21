<script setup lang="ts">
/**
 * Left pane of the page builder: the page's sections in display order.
 * Reorder by dragging the handle or with "Move up / down" (keyboard), toggle visibility, duplicate, delete.
 */
import { ArrowDown, ArrowUp, CopyPlus, Ellipsis, Eye, EyeOff, GripVertical, MonitorOff, Plus, Smartphone, Trash2 } from '@lucide/vue';
import Button from '@/Components/ui/Button.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import { sectionIcon } from './sectionIcons';
import type { BuilderSection, SectionDef } from './types';

const sections = defineModel<BuilderSection[]>({ required: true });

const props = defineProps<{
    definitions: Record<string, SectionDef>;
    selectedId: number | null;
    /** Sections with edits that have not been saved to the draft yet. */
    dirtyIds: number[];
    /** Sections whose last save was rejected. */
    errorIds: number[];
    canAdd: boolean;
}>();

const emit = defineEmits<{
    select: [id: number];
    reorder: [];
    visibility: [section: BuilderSection];
    duplicate: [section: BuilderSection];
    remove: [section: BuilderSection];
    add: [];
}>();

const name = (section: BuilderSection): string => section.label || props.definitions[section.type]?.label || section.type;
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="flex shrink-0 items-center justify-between gap-2 border-b border-line px-4 py-3">
            <div class="min-w-0">
                <h2 class="text-[13px] font-semibold text-ink">Sections</h2>
                <p class="text-[11.5px] text-muted">{{ sections.length }} on this page · drag to reorder</p>
            </div>
            <Button size="sm" variant="primary" :disabled="!canAdd" data-add-section @click="emit('add')"><Plus class="size-3.5" /> Add</Button>
        </div>

        <div class="scroll-slim min-h-0 flex-1 overflow-y-auto p-2">
            <SortableList v-if="sections.length" v-model="sections" item-key="id" class="space-y-1" @change="emit('reorder')" v-slot="{ item, isFirst, isLast, moveUp, moveDown }">
                <div class="group relative flex items-center gap-1 rounded-lg border py-1.5 pl-1 pr-1 transition"
                     :class="item.id === selectedId ? 'border-ink bg-surface shadow-card' : 'border-transparent hover:border-line hover:bg-surface'" :data-section-row="item.id">
                    <button type="button" data-drag-handle class="inline-grid size-7 shrink-0 cursor-grab place-items-center rounded text-faint hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${name(item)}`">
                        <GripVertical class="size-4" />
                    </button>

                    <button type="button" class="flex min-w-0 flex-1 items-center gap-2.5 rounded-md py-0.5 text-left" :aria-current="item.id === selectedId ? 'true' : undefined" @click="emit('select', item.id)">
                        <span class="relative inline-grid size-8 shrink-0 place-items-center rounded-md transition" :class="item.id === selectedId ? 'bg-ink text-white' : 'bg-sunken text-body'">
                            <component :is="sectionIcon(definitions[item.type]?.icon)" class="size-4" aria-hidden="true" />
                            <span v-if="errorIds.includes(item.id)" class="absolute -right-1 -top-1 size-2.5 rounded-full bg-danger ring-2 ring-surface" title="Could not be saved" />
                            <span v-else-if="dirtyIds.includes(item.id)" class="absolute -right-1 -top-1 size-2.5 rounded-full bg-brand-500 ring-2 ring-surface" title="Unsaved edits" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-[13px] font-medium" :class="item.is_visible ? 'text-ink' : 'text-muted line-through decoration-faint'">{{ name(item) }}</span>
                            <span class="flex items-center gap-1.5 truncate text-[11.5px] text-muted">
                                <template v-if="!item.is_visible">Hidden</template>
                                <template v-else-if="item.label">{{ definitions[item.type]?.label }}</template>
                                <template v-else>{{ definitions[item.type]?.description }}</template>
                            </span>
                        </span>
                        <span v-if="item.is_visible && item.hide_on_mobile" class="shrink-0 text-faint" title="Hidden on mobile"><Smartphone class="size-3.5" /><span class="sr-only">Hidden on mobile</span></span>
                        <span v-if="item.is_visible && item.hide_on_desktop" class="shrink-0 text-faint" title="Hidden on desktop"><MonitorOff class="size-3.5" /><span class="sr-only">Hidden on desktop</span></span>
                    </button>

                    <button type="button" class="inline-grid size-7 shrink-0 place-items-center rounded transition hover:bg-ink/5" :class="item.is_visible ? 'text-muted hover:text-ink' : 'text-warning'"
                            :aria-label="item.is_visible ? `Hide ${name(item)}` : `Show ${name(item)}`" :aria-pressed="!item.is_visible" :title="item.is_visible ? 'Visible — click to hide' : 'Hidden — click to show'"
                            @click="emit('visibility', item)">
                        <component :is="item.is_visible ? Eye : EyeOff" class="size-4" />
                    </button>

                    <Dropdown>
                        <template #trigger>
                            <button type="button" class="inline-grid size-7 shrink-0 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink" :aria-label="`More actions for ${name(item)}`"><Ellipsis class="size-4" /></button>
                        </template>
                        <DropdownItem :icon="ArrowUp" :disabled="isFirst" @select="moveUp">Move up</DropdownItem>
                        <DropdownItem :icon="ArrowDown" :disabled="isLast" @select="moveDown">Move down</DropdownItem>
                        <DropdownItem :icon="CopyPlus" :disabled="!canAdd" @select="emit('duplicate', item)">Duplicate</DropdownItem>
                        <DropdownItem separator />
                        <DropdownItem :icon="Trash2" tone="danger" @select="emit('remove', item)">Delete section</DropdownItem>
                    </Dropdown>
                </div>
            </SortableList>

            <div v-else class="px-4 py-10 text-center">
                <p class="text-[13px] font-medium text-ink">This page has no sections</p>
                <p class="mt-1 text-xs text-muted">Add the first one to start building the page.</p>
            </div>

            <button type="button" :disabled="!canAdd" class="mt-2 flex w-full items-center justify-center gap-2 rounded-lg border border-dashed border-line-strong px-3 py-2.5 text-[13px] font-medium text-muted transition hover:border-ink hover:text-ink disabled:pointer-events-none disabled:opacity-50" @click="emit('add')">
                <Plus class="size-4" /> Add section
            </button>
        </div>
    </div>
</template>
