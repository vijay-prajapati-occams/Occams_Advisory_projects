<script setup lang="ts">
/**
 * Ordered multi-select for records the agency owns (assigned packages / destinations).
 * The chosen items are listed in display order (drag or use the arrows); the checklist below adds and removes.
 */
import { ArrowDown, ArrowUp, Check, GripVertical, ImageOff, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import type { RecordOption } from './types';

const model = defineModel<number[]>({ default: () => [] });

const props = withDefaults(defineProps<{ options: RecordOption[]; noun: string; max?: number; invalid?: boolean }>(), { max: 24 });

const search = ref('');

const byId = computed(() => new Map(props.options.map((option) => [option.id, option])));

/** Selected ids that still exist for this agency, in order. Unknown ids are shown so they can be removed. */
const selected = computed<RecordOption[]>({
    get: () => model.value.map((id) => byId.value.get(id) ?? { id, label: `Unavailable ${props.noun} #${id}`, sublabel: 'No longer assigned to this website', thumb: null, available: false }),
    set: (next) => (model.value = next.map((option) => option.id)),
});

const filtered = computed(() => {
    const term = search.value.trim().toLowerCase();
    return term ? props.options.filter((option) => `${option.label} ${option.sublabel ?? ''}`.toLowerCase().includes(term)) : props.options;
});

const full = computed(() => model.value.length >= props.max);

function toggle(id: number): void {
    if (model.value.includes(id)) model.value = model.value.filter((value) => value !== id);
    else if (!full.value) model.value = [...model.value, id];
}
</script>

<template>
    <div class="overflow-hidden rounded-md border bg-surface" :class="invalid ? 'border-danger' : 'border-line-strong'">
        <!-- Chosen, in display order -->
        <div v-if="selected.length" class="border-b border-line bg-canvas/60 p-1.5">
            <p class="px-1.5 pb-1 pt-0.5 text-[11px] font-medium uppercase tracking-wide text-muted">Shown in this order</p>
            <SortableList v-model="selected" item-key="id" class="space-y-1" v-slot="{ item, index, isFirst, isLast, moveUp, moveDown }">
                <div class="flex items-center gap-2 rounded-md border border-line bg-surface py-1 pl-1 pr-1.5">
                    <button type="button" data-drag-handle class="inline-grid size-6 shrink-0 cursor-grab place-items-center rounded text-faint hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${item.label}`"><GripVertical class="size-3.5" /></button>
                    <span class="w-4 shrink-0 text-center text-[11px] font-medium tabular-nums text-muted">{{ index + 1 }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-medium text-ink">{{ item.label }}</span>
                        <span v-if="!item.available" class="block truncate text-[11px] text-warning">Not currently shown on the website</span>
                    </span>
                    <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move ${item.label} up`" @click="moveUp"><ArrowUp class="size-3.5" /></button>
                    <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move ${item.label} down`" @click="moveDown"><ArrowDown class="size-3.5" /></button>
                    <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-danger-soft hover:text-danger" :aria-label="`Remove ${item.label}`" @click="toggle(item.id)"><X class="size-3.5" /></button>
                </div>
            </SortableList>
        </div>

        <div v-if="options.length > 6" class="border-b border-line p-1.5">
            <SearchInput v-model="search" :placeholder="`Search ${noun}s…`" class="sm:w-full" />
        </div>

        <ul v-if="filtered.length" class="scroll-slim max-h-60 overflow-y-auto p-1" :aria-label="`Available ${noun}s`">
            <li v-for="option in filtered" :key="option.id">
                <button type="button" role="checkbox" :aria-checked="model.includes(option.id)" :disabled="full && !model.includes(option.id)"
                        class="flex w-full items-center gap-2.5 rounded-md px-1.5 py-1.5 text-left transition hover:bg-ink/5 disabled:cursor-not-allowed disabled:opacity-45"
                        @click="toggle(option.id)">
                    <span class="inline-grid size-[18px] shrink-0 place-items-center rounded-[5px] border transition" :class="model.includes(option.id) ? 'border-ink bg-ink text-white' : 'border-line-strong bg-surface text-transparent'">
                        <Check class="size-3" :stroke-width="3" aria-hidden="true" />
                    </span>
                    <span class="inline-grid size-9 shrink-0 place-items-center overflow-hidden rounded-md bg-sunken text-faint">
                        <img v-if="option.thumb" :src="option.thumb" alt="" loading="lazy" class="size-full object-cover" />
                        <ImageOff v-else class="size-4" aria-hidden="true" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-medium text-ink">{{ option.label }}</span>
                        <span class="block truncate text-[11.5px] text-muted">
                            {{ option.sublabel }}<template v-if="!option.available"><template v-if="option.sublabel"> · </template><span class="text-warning">hidden on the website</span></template>
                        </span>
                    </span>
                </button>
            </li>
        </ul>
        <p v-else class="px-3 py-5 text-center text-[13px] text-muted">
            {{ options.length ? `No ${noun}s match “${search}”.` : `No ${noun}s are assigned to this website yet.` }}
        </p>

        <p class="border-t border-line bg-canvas/60 px-3 py-1.5 text-[11.5px] text-muted">{{ model.length }} of {{ Math.min(max, Math.max(options.length, model.length)) }} selected</p>
    </div>
</template>
