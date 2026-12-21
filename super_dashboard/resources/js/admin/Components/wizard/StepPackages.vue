<script setup lang="ts">
import { ArrowDown, ArrowUp, GripVertical, ImageOff, Plus, Sparkles, Star, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import Button from '@/Components/ui/Button.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import Switch from '@/Components/ui/Switch.vue';
import { useWizard } from '@/composables/useWizard';
import type { WizardPackage, WizardPackageRow } from './types';

const { payload, props, suggestedPackages, effectivePackages, selectedDestinations } = useWizard();

const search = ref('');
const showAllDestinations = ref(false);

const byId = computed(() => new Map(props.packages.map((item) => [item.id, item])));
const destinationName = (id: number): string => props.destinations.find((item) => item.id === id)?.name ?? '';

/** Auto mode = the platform keeps assigning every package of the chosen destinations. */
const automatic = computed({
    get: () => payload.packages === null,
    set: (value: boolean) => (payload.packages = value ? null : suggestedPackages.value.map((row) => ({ ...row, collections: [...row.collections] }))),
});

const rows = computed({
    get: () => effectivePackages.value,
    set: (list: WizardPackageRow[]) => (payload.packages = list),
});

/** Any edit switches from automatic to a custom list (starting from the suggestions). */
function customise(): WizardPackageRow[] {
    if (payload.packages === null) {
        payload.packages = suggestedPackages.value.map((row) => ({ ...row, collections: [...row.collections] }));
    }
    return payload.packages;
}

function update(id: number, change: (row: WizardPackageRow) => void): void {
    const row = customise().find((item) => item.id === id);
    if (row) change(row);
}

function toggleCollection(id: number, key: string): void {
    update(id, (row) => {
        row.collections = row.collections.includes(key) ? row.collections.filter((item) => item !== key) : [...row.collections, key];
    });
}

function setPrice(id: number, value: string): void {
    update(id, (row) => {
        const amount = Number(value);
        row.price = value.trim() === '' || !Number.isFinite(amount) || amount < 0 ? null : amount;
    });
}

function remove(id: number): void {
    payload.packages = customise().filter((row) => row.id !== id);
}

function add(item: WizardPackage): void {
    customise().push({ id: item.id, featured: false, price: null, collections: [] });
}

function reorder(list: WizardPackageRow[]): void {
    payload.packages = list;
}

const available = computed(() => {
    const chosen = new Set(effectivePackages.value.map((row) => row.id));
    const term = search.value.trim().toLowerCase();

    return props.packages.filter((item) =>
        !chosen.has(item.id) &&
        (showAllDestinations.value || payload.destination_ids.includes(item.destination_id)) &&
        (!term || `${item.title} ${destinationName(item.destination_id)} ${item.category ?? ''}`.toLowerCase().includes(term)),
    );
});
</script>

<template>
    <div class="space-y-6">
        <header>
            <h2 class="text-xl font-semibold tracking-tight text-ink">Packages on this website</h2>
            <p class="mt-1 text-[13.5px] text-muted">
                Packages are shared from the master catalogue — never copied. Updates to a master itinerary reach this website automatically; here you only choose what to show and at what price.
            </p>
        </header>

        <div class="flex items-start gap-3 rounded-lg border border-line bg-canvas/60 p-4">
            <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600"><Sparkles class="size-4" /></span>
            <div class="min-w-0 flex-1">
                <Switch v-model="automatic" label="Use the suggested packages" :description="`All ${suggestedPackages.length} published packages for ${selectedDestinations.map((d) => d.name).join(', ') || 'the selected destinations'}, featured ones highlighted.`" />
            </div>
        </div>

        <p v-if="!rows.length" class="rounded-lg border border-dashed border-line-strong px-4 py-8 text-center text-[13px] text-muted">
            {{ payload.destination_ids.length ? 'No packages selected yet. Add some below.' : 'Choose a destination in step 2 to see its packages.' }}
        </p>

        <SortableList v-else :model-value="rows" item-key="id" class="space-y-2" @update:model-value="reorder" v-slot="{ item, index, moveUp, moveDown, isFirst, isLast }">
            <div class="flex flex-wrap items-center gap-3 rounded-xl border border-line bg-surface p-2.5 shadow-card sm:flex-nowrap">
                <div class="flex shrink-0 items-center gap-1">
                    <button type="button" data-drag-handle class="hidden cursor-grab rounded p-1 text-faint hover:bg-ink/5 hover:text-ink sm:block" :aria-label="`Drag to reorder ${byId.get(item.id)?.title}`"><GripVertical class="size-4" /></button>
                    <span class="w-5 text-center text-xs tabular-nums text-faint">{{ index + 1 }}</span>
                </div>
                <span class="relative size-14 shrink-0 overflow-hidden rounded-lg bg-sunken">
                    <img v-if="byId.get(item.id)?.image" :src="byId.get(item.id)!.image!" alt="" loading="lazy" class="size-full object-cover" />
                    <ImageOff v-else class="absolute inset-0 m-auto size-4 text-faint" />
                </span>
                <div class="min-w-0 flex-1 basis-40">
                    <p class="truncate text-[13.5px] font-semibold text-ink">{{ byId.get(item.id)?.title ?? 'Package unavailable' }}</p>
                    <p class="truncate text-xs text-muted">{{ destinationName(byId.get(item.id)?.destination_id ?? 0) }} · {{ byId.get(item.id)?.duration }}</p>
                    <div class="mt-1.5 flex flex-wrap gap-1">
                        <button v-for="(label, key) in props.collections" :key="key" type="button" :aria-pressed="item.collections.includes(String(key))"
                                class="rounded-full border px-2 py-px text-[11px] font-medium transition"
                                :class="item.collections.includes(String(key)) ? 'border-ink bg-ink text-white' : 'border-line-strong text-muted hover:border-ink hover:text-ink'"
                                :title="`Homepage collection: ${label}`" @click="toggleCollection(item.id, String(key))">
                            {{ label }}
                        </button>
                    </div>
                </div>
                <label class="w-32 shrink-0">
                    <span class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-faint">Price from ({{ byId.get(item.id)?.currency }})</span>
                    <input type="number" min="0" step="1" inputmode="decimal" class="control py-1.5 text-[13px]" :value="item.price ?? ''" :placeholder="String(byId.get(item.id)?.price ?? 'On request')"
                           :aria-label="`Starting price override for ${byId.get(item.id)?.title}`" @change="setPrice(item.id, ($event.target as HTMLInputElement).value)" />
                    <span class="mt-1 block text-[11px]" :class="item.price === null ? 'text-faint' : 'font-medium text-brand-600'">{{ item.price === null ? 'Inherits master price' : 'Overridden' }}</span>
                </label>
                <div class="flex shrink-0 items-center gap-0.5">
                    <button type="button" class="inline-grid size-8 place-items-center rounded-md transition hover:bg-ink/5" :class="item.featured ? 'text-brand-500' : 'text-faint hover:text-ink'"
                            :aria-pressed="item.featured" :aria-label="item.featured ? 'Remove featured' : 'Mark as featured'" title="Featured" @click="update(item.id, (row) => (row.featured = !row.featured))">
                        <Star class="size-4" :class="item.featured && 'fill-brand-400'" />
                    </button>
                    <button type="button" class="inline-grid size-8 place-items-center rounded-md text-faint transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" aria-label="Move up" @click="customise(); moveUp()"><ArrowUp class="size-4" /></button>
                    <button type="button" class="inline-grid size-8 place-items-center rounded-md text-faint transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" aria-label="Move down" @click="customise(); moveDown()"><ArrowDown class="size-4" /></button>
                    <button type="button" class="inline-grid size-8 place-items-center rounded-md text-faint transition hover:bg-danger-soft hover:text-danger" :aria-label="`Remove ${byId.get(item.id)?.title}`" @click="remove(item.id)"><Trash2 class="size-4" /></button>
                </div>
            </div>
        </SortableList>

        <section class="border-t border-line pt-6">
            <div class="mb-3 flex flex-wrap items-center gap-3">
                <h3 class="text-[15px] font-semibold text-ink">Add more packages</h3>
                <SearchInput v-model="search" placeholder="Search the catalogue…" class="sm:w-64" />
                <label class="ml-auto inline-flex items-center gap-2 text-[13px] text-body">
                    <input v-model="showAllDestinations" type="checkbox" class="size-4 rounded border-line-strong accent-[var(--color-ink)]" /> Show all destinations
                </label>
            </div>
            <ul v-if="available.length" class="grid gap-2 sm:grid-cols-2">
                <li v-for="item in available" :key="item.id" class="flex items-center gap-3 rounded-lg border border-line bg-surface p-2">
                    <span class="relative size-11 shrink-0 overflow-hidden rounded-md bg-sunken"><img v-if="item.image" :src="item.image" alt="" loading="lazy" class="size-full object-cover" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-medium text-ink">{{ item.title }}</span>
                        <span class="block truncate text-xs text-muted">{{ destinationName(item.destination_id) }} · {{ item.duration }} · {{ item.price_formatted || 'On request' }}</span>
                    </span>
                    <Button size="xs" variant="secondary" :aria-label="`Add ${item.title}`" @click="add(item)"><Plus class="size-3.5" /> Add</Button>
                </li>
            </ul>
            <p v-else class="py-6 text-center text-[13px] text-muted">{{ search ? 'No other packages match your search.' : 'Every available package is already selected.' }}</p>
        </section>
    </div>
</template>
