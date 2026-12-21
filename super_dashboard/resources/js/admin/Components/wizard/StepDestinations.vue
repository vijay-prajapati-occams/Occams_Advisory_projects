<script setup lang="ts">
import { Check, GripVertical, MapPin, Star, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import { useWizard } from '@/composables/useWizard';
import type { WizardDestination } from './types';

const { payload, props, selectedDestinations, errors } = useWizard();

const search = ref('');

const filtered = computed(() => {
    const term = search.value.trim().toLowerCase();
    return term ? props.destinations.filter((item) => `${item.label} ${item.type}`.toLowerCase().includes(term)) : props.destinations;
});

function toggle(destination: WizardDestination): void {
    const index = payload.destination_ids.indexOf(destination.id);
    index === -1 ? payload.destination_ids.push(destination.id) : payload.destination_ids.splice(index, 1);
}

const order = computed({
    get: () => selectedDestinations.value,
    set: (list: WizardDestination[]) => (payload.destination_ids = list.map((item) => item.id)),
});

const totalPackages = computed(() => selectedDestinations.value.reduce((sum, item) => sum + item.packages_count, 0));
</script>

<template>
    <div class="space-y-6">
        <header>
            <h2 class="text-xl font-semibold tracking-tight text-ink">Where does this agency take travellers?</h2>
            <p class="mt-1 text-[13.5px] text-muted">Pick one or more destinations. Their packages from the master catalogue are assigned to the website automatically.</p>
        </header>

        <p v-if="errors.destination_ids" class="rounded-md bg-danger-soft px-3 py-2 text-[13px] font-medium text-danger" role="alert">{{ errors.destination_ids[0] }}</p>

        <div v-if="selectedDestinations.length" class="rounded-lg border border-line bg-canvas/60 p-3">
            <p class="mb-2 flex items-center justify-between text-xs text-muted">
                <span>{{ selectedDestinations.length }} selected · {{ totalPackages }} packages · drag to reorder (first = primary)</span>
            </p>
            <SortableList v-model="order" item-key="id" class="flex flex-wrap gap-2" v-slot="{ item, index }">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-line-strong bg-surface py-1 pl-1.5 pr-1 text-[13px] font-medium text-ink shadow-card">
                    <button type="button" data-drag-handle class="cursor-grab text-faint hover:text-ink" :aria-label="`Reorder ${item.name}`"><GripVertical class="size-3.5" /></button>
                    <Star v-if="index === 0" class="size-3.5 fill-brand-400 text-brand-500" aria-label="Primary destination" />
                    {{ item.label }}
                    <button type="button" class="inline-grid size-5 place-items-center rounded-full text-muted hover:bg-ink/10 hover:text-ink" :aria-label="`Remove ${item.name}`" @click="toggle(item)"><X class="size-3" /></button>
                </span>
            </SortableList>
        </div>

        <SearchInput v-model="search" placeholder="Search destinations — Dubai, Thailand, Bali…" class="sm:w-full" />

        <ul class="grid gap-3 sm:grid-cols-2" role="listbox" aria-multiselectable="true" aria-label="Destinations">
            <li v-for="destination in filtered" :key="destination.id">
                <button type="button" role="option" :aria-selected="payload.destination_ids.includes(destination.id)"
                        class="group relative flex w-full items-center gap-3.5 overflow-hidden rounded-xl border bg-surface p-2.5 text-left transition"
                        :class="payload.destination_ids.includes(destination.id) ? 'border-ink shadow-pop ring-1 ring-ink' : 'border-line hover:border-line-strong hover:shadow-card'"
                        @click="toggle(destination)">
                    <span class="relative size-[72px] shrink-0 overflow-hidden rounded-lg bg-sunken">
                        <img v-if="destination.image" :src="destination.image" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105" />
                        <MapPin v-else class="absolute inset-0 m-auto size-5 text-faint" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[14.5px] font-semibold text-ink">{{ destination.label }}</span>
                        <span class="mt-0.5 block truncate text-xs text-muted">{{ destination.type }} · {{ destination.packages_count }} {{ destination.packages_count === 1 ? 'package' : 'packages' }}</span>
                        <span v-if="destination.tagline" class="mt-1 line-clamp-1 block text-xs text-faint">{{ destination.tagline }}</span>
                    </span>
                    <span class="mr-1 inline-grid size-6 shrink-0 place-items-center rounded-full border transition"
                          :class="payload.destination_ids.includes(destination.id) ? 'border-ink bg-ink text-white' : 'border-line-strong text-transparent'">
                        <Check class="size-3.5" :stroke-width="3" />
                    </span>
                </button>
            </li>
        </ul>
        <p v-if="!filtered.length" class="py-8 text-center text-[13px] text-muted">No destinations match “{{ search }}”. Add new destinations in the Destination Manager.</p>
    </div>
</template>
