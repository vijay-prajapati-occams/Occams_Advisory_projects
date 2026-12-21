<script setup lang="ts">
/**
 * Multi-select of master packages with server-side search ("related packages").
 * The model holds the selected packages (id + label data) in display order.
 */
import { LoaderCircle, Plus, Search, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { http } from '@/lib/http';
import { route } from '@/lib/route';
import { debounce } from '@/lib/utils';

export interface PackageOption {
    id: number;
    title: string;
    destination: string | null;
    duration: string;
    status: string;
}

const model = defineModel<PackageOption[]>({ required: true });

const props = withDefaults(
    defineProps<{
        /** Package being edited – never offered as its own relation. */
        excludeId?: number | null;
        /** Packages in this destination are listed first. */
        destinationId?: number | null;
        max?: number;
        id?: string;
        disabled?: boolean;
    }>(),
    { max: 12 },
);

const term = ref('');
const results = ref<PackageOption[]>([]);
const loading = ref(false);
const searched = ref(false);
let controller: AbortController | null = null;

async function search(): Promise<void> {
    controller?.abort();
    controller = new AbortController();
    loading.value = true;

    const exclude = [...model.value.map((item) => item.id), ...(props.excludeId ? [props.excludeId] : [])];

    try {
        const response = await http.get<{ data: PackageOption[] }>(
            route('admin.packages.search', { q: term.value || undefined, exclude, destination: props.destinationId || undefined }),
            controller.signal,
        );
        results.value = response.data;
        searched.value = true;
    } catch (error) {
        if ((error as Error).name !== 'AbortError') results.value = [];
    } finally {
        loading.value = false;
    }
}

const searchDebounced = debounce(search, 250);
watch(term, searchDebounced);

function add(option: PackageOption): void {
    if (model.value.length >= props.max || model.value.some((item) => item.id === option.id)) return;
    model.value = [...model.value, option];
    results.value = results.value.filter((item) => item.id !== option.id);
}

function remove(id: number): void {
    model.value = model.value.filter((item) => item.id !== id);
    if (searched.value) search();
}
</script>

<template>
    <div>
        <ul v-if="model.length" class="mb-3 space-y-1.5">
            <li v-for="item in model" :key="item.id" class="flex items-center gap-3 rounded-md border border-line bg-surface px-3 py-2">
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-[13px] font-medium text-ink">{{ item.title }}</span>
                    <span class="block truncate text-xs text-muted">{{ [item.destination, item.duration].filter(Boolean).join(' · ') }}</span>
                </span>
                <StatusBadge v-if="item.status !== 'published'" :status="item.status" size="sm" />
                <button v-if="!disabled" type="button" class="inline-grid size-7 shrink-0 place-items-center rounded text-muted transition hover:bg-danger-soft hover:text-danger" :aria-label="`Remove ${item.title}`" @click="remove(item.id)">
                    <X class="size-4" />
                </button>
            </li>
        </ul>

        <template v-if="!disabled">
            <div class="relative">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" aria-hidden="true" />
                <input :id="id" v-model="term" type="search" class="control pl-9" placeholder="Search packages by title, city or slug…" autocomplete="off"
                       :disabled="model.length >= max" aria-label="Search packages to relate" @focus="!searched && search()" />
                <LoaderCircle v-if="loading" class="absolute right-3 top-1/2 size-4 -translate-y-1/2 animate-spin text-muted" aria-hidden="true" />
            </div>

            <ul v-if="searched && results.length && model.length < max" class="scroll-slim mt-2 max-h-64 divide-y divide-line overflow-y-auto rounded-md border border-line" aria-label="Search results">
                <li v-for="option in results" :key="option.id">
                    <button type="button" class="flex w-full items-center gap-3 px-3 py-2 text-left transition hover:bg-canvas focus-visible:bg-canvas" @click="add(option)">
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-[13px] font-medium text-ink">{{ option.title }}</span>
                            <span class="block truncate text-xs text-muted">{{ [option.destination, option.duration].filter(Boolean).join(' · ') }}</span>
                        </span>
                        <StatusBadge v-if="option.status !== 'published'" :status="option.status" size="sm" />
                        <Plus class="size-4 shrink-0 text-muted" aria-hidden="true" />
                    </button>
                </li>
            </ul>
            <p v-else-if="searched && !loading && !results.length" class="mt-2 text-[13px] text-muted">No other packages match “{{ term }}”.</p>
            <p v-if="model.length >= max" class="mt-2 text-xs text-muted">The maximum of {{ max }} related packages is selected.</p>
        </template>
    </div>
</template>
