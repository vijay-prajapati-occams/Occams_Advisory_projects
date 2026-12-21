<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Globe } from '@lucide/vue';
import { computed, ref } from 'vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';

const props = defineProps<{
    tool: { key: string; title: string; description: string };
    agencies: Array<{ id: number; name: string; host: string | null; status: string; theme: string | null; logo: string | null; tokens: Record<string, string> }>;
}>();

const search = ref('');
const filtered = computed(() => {
    const term = search.value.trim().toLowerCase();
    return term ? props.agencies.filter((agency) => `${agency.name} ${agency.host ?? ''}`.toLowerCase().includes(term)) : props.agencies;
});
</script>

<template>
    <AdminLayout :title="tool.title" :breadcrumbs="[{ label: tool.title }]">
        <PageHeader :title="tool.title" :description="`${tool.description} Choose the agency website you want to work on.`">
            <template #actions><SearchInput v-model="search" placeholder="Filter agencies…" /></template>
        </PageHeader>

        <ul v-if="filtered.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <li v-for="agency in filtered" :key="agency.id">
                <Link :href="route('admin.go', { tool: tool.key, agency: agency.id })" class="card group flex items-center gap-4 p-4 transition hover:border-line-strong hover:shadow-pop">
                    <span class="inline-grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl ring-1 ring-line" :style="{ background: agency.tokens.header }">
                        <img v-if="agency.logo" :src="agency.logo" alt="" class="size-full object-cover" />
                        <span v-else class="font-semibold" :style="{ color: agency.tokens.accent }">{{ agency.name.charAt(0) }}</span>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[14px] font-semibold text-ink">{{ agency.name }}</span>
                        <span class="block truncate font-mono text-[11.5px] text-muted">{{ agency.host }}</span>
                        <span class="mt-1.5 flex items-center gap-2"><StatusBadge :status="agency.status" size="sm" /><span class="text-xs text-muted">{{ agency.theme }}</span></span>
                    </span>
                    <ArrowRight class="size-4 shrink-0 text-faint transition group-hover:translate-x-0.5 group-hover:text-ink" aria-hidden="true" />
                </Link>
            </li>
        </ul>
        <div v-else class="card"><EmptyState :icon="Globe" title="No agency websites found" description="Create a website first, or adjust your filter." /></div>
    </AdminLayout>
</template>
