<script setup lang="ts">
/**
 * "Add packages" picker for one agency: published master packages that are not on the website yet.
 * Packages in the agency's own destinations are suggested first; everything is searchable.
 */
import { router } from '@inertiajs/vue3';
import { ImageOff, LoaderCircle, PackageSearch, Sparkles, Star } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import Modal from '@/Components/ui/Modal.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import { useToast } from '@/composables/useToast';
import { http, HttpError } from '@/lib/http';
import { route } from '@/lib/route';
import { debounce } from '@/lib/utils';

interface AvailablePackage {
    id: number;
    title: string;
    destination: string | null;
    category: string | null;
    duration: string;
    price_formatted: string | null;
    cover: string | null;
    is_featured: boolean;
    suggested: boolean;
}

interface Response {
    data: AvailablePackage[];
    next_page: number | null;
    total: number;
}

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ agencyId: number; agencyName: string; destinationNames: string[] }>();

const toast = useToast();
const search = ref<string | null>(null);
const packages = ref<AvailablePackage[]>([]);
const nextPage = ref<number | null>(null);
const total = ref(0);
const loading = ref(false);
const saving = ref(false);
const picked = ref<number[]>([]);

async function load(page = 1): Promise<void> {
    loading.value = true;
    try {
        const response = await http.get<Response>(route('admin.agencies.packages.available', { agency: props.agencyId, search: search.value || undefined, page }));
        packages.value = page === 1 ? response.data : [...packages.value, ...response.data];
        nextPage.value = response.next_page;
        total.value = response.total;
    } catch (error) {
        toast.error(error instanceof HttpError ? error.first() : 'The package list could not be loaded.');
    } finally {
        loading.value = false;
    }
}

const reload = debounce(() => load(1), 280);

watch(open, (isOpen) => {
    if (isOpen) {
        picked.value = [];
        search.value = null;
        load(1);
    }
});
watch(search, () => open.value && reload());

const suggested = computed(() => packages.value.filter((item) => item.suggested));
const others = computed(() => packages.value.filter((item) => !item.suggested));
const groups = computed(() => [
    { key: 'suggested', label: props.destinationNames.length ? `Suggested — in ${props.destinationNames.join(', ')}` : 'Suggested', items: suggested.value },
    { key: 'others', label: suggested.value.length ? 'Other published packages' : 'Published packages', items: others.value },
].filter((group) => group.items.length));

function toggle(id: number): void {
    picked.value = picked.value.includes(id) ? picked.value.filter((value) => value !== id) : [...picked.value, id];
}

function selectAllSuggested(): void {
    picked.value = [...new Set([...picked.value, ...suggested.value.map((item) => item.id)])];
}

function add(): void {
    router.post(route('admin.agencies.packages.store', props.agencyId), { package_ids: picked.value }, {
        preserveScroll: true,
        onStart: () => (saving.value = true),
        onFinish: () => (saving.value = false),
        onSuccess: () => (open.value = false),
    });
}
</script>

<template>
    <Modal v-model:open="open" title="Add packages" :description="`Published master packages that ${agencyName} does not sell yet. Nothing is copied — the website references the master package.`" size="lg" flush>
        <div class="flex flex-wrap items-center gap-2 border-b border-line px-6 py-3">
            <SearchInput v-model="search" placeholder="Search title, city or slug…" class="sm:w-80" />
            <Button v-if="suggested.length > 1" size="sm" variant="ghost" @click="selectAllSuggested"><Sparkles class="size-3.5" /> Select all suggested</Button>
            <span class="ml-auto text-xs text-muted" role="status">{{ total }} available</span>
        </div>

        <div class="min-h-[46vh]">
            <template v-for="group in groups" :key="group.key">
                <p class="sticky top-0 z-[1] border-b border-line bg-canvas px-6 py-1.5 text-[11.5px] font-medium uppercase tracking-wide text-muted">{{ group.label }}</p>
                <ul class="divide-y divide-line">
                    <li v-for="item in group.items" :key="item.id">
                        <Checkbox :model-value="picked.includes(item.id)" class="flex w-full cursor-pointer !gap-3 px-6 py-2.5 transition hover:bg-canvas/70 [&>span:last-child]:flex [&>span:last-child]:min-w-0 [&>span:last-child]:flex-1 [&>span:last-child]:items-center [&>span:last-child]:gap-3"
                                  :class="picked.includes(item.id) && 'bg-brand-50/60'" @update:model-value="toggle(item.id)">
                            <span class="inline-grid h-10 w-14 shrink-0 place-items-center overflow-hidden rounded-md bg-sunken text-faint ring-1 ring-line">
                                <img v-if="item.cover" :src="item.cover" alt="" loading="lazy" class="size-full object-cover" />
                                <ImageOff v-else class="size-4" aria-hidden="true" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-1.5">
                                    <span class="truncate text-[13px] font-medium text-ink">{{ item.title }}</span>
                                    <Star v-if="item.is_featured" class="size-3.5 shrink-0 fill-brand-400 text-brand-500" aria-label="Featured in the catalogue" />
                                </span>
                                <span class="block truncate text-xs text-muted">{{ [item.destination, item.category, item.duration].filter(Boolean).join(' · ') }}</span>
                            </span>
                            <span class="shrink-0 text-right text-[13px] font-medium tabular-nums text-ink">{{ item.price_formatted ?? 'On request' }}</span>
                        </Checkbox>
                    </li>
                </ul>
            </template>

            <div v-if="!loading && !packages.length" class="grid min-h-[40vh] place-items-center px-6 text-center">
                <div>
                    <span class="mx-auto mb-3 inline-grid size-12 place-items-center rounded-xl border border-line bg-canvas text-muted"><PackageSearch class="size-5" aria-hidden="true" /></span>
                    <p class="text-sm font-medium text-ink">{{ search ? 'No packages match your search' : 'Every published package is already on this website' }}</p>
                    <p class="mt-1 text-[13px] text-muted">{{ search ? 'Try a different title, city or slug.' : 'Publish more master packages to offer them here.' }}</p>
                </div>
            </div>

            <div v-if="loading" class="grid place-items-center py-8 text-muted"><LoaderCircle class="size-5 animate-spin" aria-label="Loading packages" /></div>
            <div v-else-if="nextPage" class="py-4 text-center"><Button variant="secondary" size="sm" @click="load(nextPage!)">Load more</Button></div>
        </div>

        <template #footer>
            <span class="mr-auto text-[13px] text-muted" role="status">{{ picked.length }} selected</span>
            <Button variant="secondary" @click="open = false">Cancel</Button>
            <Button variant="primary" :disabled="!picked.length" :loading="saving" @click="add">Add {{ picked.length || '' }} {{ picked.length === 1 ? 'package' : 'packages' }}</Button>
        </template>
    </Modal>
</template>
