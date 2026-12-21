<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePermissions } from '@/composables/usePermissions';
import { hasRoute, route, routeIs } from '@/lib/route';
import type { SharedProps } from '@/types';
import { navigation, type NavItem } from './navigation';

defineProps<{ collapsed: boolean }>();

const page = usePage<SharedProps>();
const { can } = usePermissions();

// Recomputed on every navigation (page.url) so the active item follows the current route.
const groups = computed(() => {
    void page.url;

    return navigation
        .map((group) => ({
            label: group.label,
            items: group.items
                .filter((item) => (!item.permission || can(item.permission)) && hasRoute(item.route))
                .map((item) => ({ ...item, active: isActive(item), href: route(item.route, item.params) })),
        }))
        .filter((group) => group.items.length > 0);
});

function isActive(item: NavItem): boolean {
    return item.match.some((pattern) => routeIs(pattern));
}

const badge = (item: NavItem): number => (item.badge ? (page.props.nav?.[item.badge] ?? 0) : 0);
</script>

<template>
    <nav class="scroll-slim min-h-0 flex-1 overflow-y-auto px-3 py-4" aria-label="Dashboard">
        <div v-for="(group, index) in groups" :key="group.label" :class="index > 0 && 'mt-5'">
            <p v-if="!collapsed" class="mb-1.5 px-2.5 text-[10.5px] font-semibold uppercase tracking-[0.14em] text-white/35">{{ group.label }}</p>
            <div v-else-if="index > 0" class="mx-2 mb-3 h-px bg-night-line" />
            <ul class="space-y-0.5">
                <li v-for="item in group.items" :key="item.label">
                    <Link :href="item.href" :title="collapsed ? item.label : undefined" :aria-current="item.active ? 'page' : undefined"
                          class="group relative flex items-center gap-3 rounded-md px-2.5 py-[7px] text-[13px] font-medium transition"
                          :class="[item.active ? 'bg-white/[0.08] text-white' : 'text-night-text hover:bg-white/[0.04] hover:text-white', collapsed && 'justify-center px-0']">
                        <span v-if="item.active" class="absolute -left-3 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r-full bg-brand-400" aria-hidden="true" />
                        <component :is="item.icon" class="size-[17px] shrink-0 transition" :class="item.active ? 'text-brand-300' : 'opacity-80 group-hover:opacity-100'" aria-hidden="true" />
                        <span v-if="!collapsed" class="min-w-0 flex-1 truncate">{{ item.label }}</span>
                        <span v-if="badge(item) && !collapsed" class="rounded-full bg-brand-500 px-1.5 text-[10.5px] font-semibold leading-[18px] text-white">{{ badge(item) }}</span>
                        <span v-else-if="badge(item)" class="absolute right-2 top-1.5 size-2 rounded-full bg-brand-400" aria-hidden="true" />
                        <span v-if="collapsed" class="sr-only">{{ item.label }}</span>
                    </Link>
                </li>
            </ul>
        </div>
    </nav>
</template>
