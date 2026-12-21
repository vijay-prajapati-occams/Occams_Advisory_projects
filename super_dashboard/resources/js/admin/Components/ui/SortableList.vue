<script setup lang="ts" generic="T">
/**
 * Drag-and-drop reorderable list with a keyboard-accessible alternative (move up / down buttons
 * are exposed through the `item` slot props).
 *
 *   <SortableList v-model="rows" item-key="id" v-slot="{ item, index, moveUp, moveDown, isFirst, isLast }">
 *       <button data-drag-handle>⠿</button> …
 *   </SortableList>
 */
import { VueDraggable } from 'vue-draggable-plus';

const model = defineModel<T[]>({ required: true });

defineProps<{ itemKey?: keyof T | ((item: T, index: number) => string | number); class?: string; handle?: string; group?: string }>();

const emit = defineEmits<{ change: [] }>();

function move(from: number, to: number): void {
    if (to < 0 || to >= model.value.length) return;
    const next = [...model.value];
    next.splice(to, 0, next.splice(from, 1)[0]);
    model.value = next;
    emit('change');
}
</script>

<template>
    <VueDraggable v-model="model" :animation="180" :handle="handle ?? '[data-drag-handle]'" :group="group" ghost-class="drag-ghost" chosen-class="drag-chosen" :class="$props.class" @end="emit('change')">
        <div v-for="(item, index) in model" :key="typeof itemKey === 'function' ? itemKey(item, index) : itemKey ? (item[itemKey] as string | number) : index">
            <slot :item="item" :index="index" :is-first="index === 0" :is-last="index === model.length - 1" :move-up="() => move(index, index - 1)" :move-down="() => move(index, index + 1)" />
        </div>
    </VueDraggable>
</template>
