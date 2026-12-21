<script setup lang="ts" generic="T extends { id: number }">
/**
 * Server-driven data table: sortable headers, optional row selection for bulk actions,
 * cell slots, and automatic stacking into cards on small screens.
 *
 *   <DataTable :rows="agencies.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
 *              selectable v-model:selected="table.selected" @sort="table.sortBy">
 *       <template #cell-name="{ row }">…</template>
 *       <template #actions="{ row }">…</template>
 *       <template #bulk="{ ids }">…</template>
 *   </DataTable>
 */
import { ArrowDown, ArrowUp, ChevronsUpDown } from '@lucide/vue';
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import Checkbox from './Checkbox.vue';

export interface Column {
    key: string;
    label: string;
    sortable?: boolean;
    align?: 'left' | 'right' | 'center';
    class?: string;
    /** Hide below the md breakpoint in the table layout (still shown in the mobile card). */
    hideOnMobile?: boolean;
}

const props = defineProps<{
    rows: T[];
    columns: Column[];
    sort?: string | null;
    direction?: 'asc' | 'desc' | null;
    selectable?: boolean;
    /** Column key rendered as the card title on mobile. Defaults to the first column. */
    primary?: string;
}>();

const selected = defineModel<number[]>('selected', { default: () => [] });

defineEmits<{ sort: [column: string] }>();

const ids = computed(() => props.rows.map((row) => row.id));
const allSelected = computed(() => ids.value.length > 0 && selected.value.length === ids.value.length);
const someSelected = computed(() => selected.value.length > 0 && !allSelected.value);
const primaryKey = computed(() => props.primary ?? props.columns[0]?.key);

function toggleAll(): void {
    selected.value = allSelected.value ? [] : [...ids.value];
}

function toggle(id: number): void {
    selected.value = selected.value.includes(id) ? selected.value.filter((value) => value !== id) : [...selected.value, id];
}

const value = (row: T, key: string): unknown => key.split('.').reduce<any>((carry, part) => carry?.[part], row);
</script>

<template>
    <div class="relative">
        <!-- Bulk action bar -->
        <Transition enter-active-class="transition duration-200" enter-from-class="-translate-y-1 opacity-0" leave-active-class="transition duration-150" leave-to-class="opacity-0">
            <div v-if="selectable && selected.length" class="sticky top-0 z-10 flex flex-wrap items-center gap-3 border-b border-brand-200 bg-brand-50 px-5 py-2.5 text-[13px]">
                <span class="font-medium text-brand-700">{{ selected.length }} selected</span>
                <div class="flex flex-wrap items-center gap-2"><slot name="bulk" :ids="selected" /></div>
                <button type="button" class="ml-auto text-brand-700 underline-offset-2 hover:underline" @click="selected = []">Clear</button>
            </div>
        </Transition>

        <!-- Desktop / tablet table -->
        <div class="scroll-slim hidden overflow-x-auto md:block">
            <table class="w-full text-left text-[13px]">
                <thead>
                    <tr class="border-b border-line text-[11.5px] uppercase tracking-wide text-muted">
                        <th v-if="selectable" class="w-10 py-2.5 pl-5">
                            <Checkbox :model-value="allSelected" :indeterminate="someSelected" aria-label="Select all rows" @update:model-value="toggleAll" />
                        </th>
                        <th v-for="column in columns" :key="column.key" scope="col"
                            :class="cn('whitespace-nowrap px-3 py-2.5 font-medium first:pl-5', column.align === 'right' && 'text-right', column.align === 'center' && 'text-center', column.class)"
                            :aria-sort="sort === column.key ? (direction === 'desc' ? 'descending' : 'ascending') : undefined">
                            <button v-if="column.sortable" type="button" class="group inline-flex items-center gap-1 uppercase tracking-wide hover:text-ink" @click="$emit('sort', column.key)">
                                {{ column.label }}
                                <ArrowUp v-if="sort === column.key && direction !== 'desc'" class="size-3.5 text-ink" />
                                <ArrowDown v-else-if="sort === column.key" class="size-3.5 text-ink" />
                                <ChevronsUpDown v-else class="size-3.5 opacity-40 group-hover:opacity-100" />
                            </button>
                            <template v-else>{{ column.label }}</template>
                        </th>
                        <th v-if="$slots.actions" class="w-px py-2.5 pr-5"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <tr v-for="row in rows" :key="row.id" class="group transition-colors hover:bg-canvas/70" :class="selected.includes(row.id) && 'bg-brand-50/60'">
                        <td v-if="selectable" class="py-3 pl-5 align-middle">
                            <Checkbox :model-value="selected.includes(row.id)" :aria-label="`Select row ${row.id}`" @update:model-value="toggle(row.id)" />
                        </td>
                        <td v-for="column in columns" :key="column.key"
                            :class="cn('px-3 py-3 align-middle text-body first:pl-5', column.align === 'right' && 'text-right tabular-nums', column.align === 'center' && 'text-center', column.class)">
                            <slot :name="`cell-${column.key}`" :row="row" :value="value(row, column.key)">{{ value(row, column.key) ?? '—' }}</slot>
                        </td>
                        <td v-if="$slots.actions" class="whitespace-nowrap py-3 pr-5 text-right align-middle"><slot name="actions" :row="row" /></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Mobile cards -->
        <ul class="divide-y divide-line md:hidden">
            <li v-for="row in rows" :key="row.id" class="flex gap-3 px-4 py-4">
                <Checkbox v-if="selectable" class="mt-0.5" :model-value="selected.includes(row.id)" :aria-label="`Select row ${row.id}`" @update:model-value="toggle(row.id)" />
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 font-medium text-ink">
                            <slot :name="`cell-${primaryKey}`" :row="row" :value="value(row, primaryKey)">{{ value(row, primaryKey) }}</slot>
                        </div>
                        <div v-if="$slots.actions" class="-mr-1 -mt-1 shrink-0"><slot name="actions" :row="row" /></div>
                    </div>
                    <dl class="mt-2.5 grid grid-cols-2 gap-x-4 gap-y-2 text-[13px]">
                        <div v-for="column in columns.filter((c) => c.key !== primaryKey)" :key="column.key" class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wide text-faint">{{ column.label }}</dt>
                            <dd class="mt-0.5 truncate text-body">
                                <slot :name="`cell-${column.key}`" :row="row" :value="value(row, column.key)">{{ value(row, column.key) ?? '—' }}</slot>
                            </dd>
                        </div>
                    </dl>
                </div>
            </li>
        </ul>

        <slot v-if="!rows.length" name="empty" />
    </div>
</template>
