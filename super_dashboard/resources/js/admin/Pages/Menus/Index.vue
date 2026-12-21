<script setup lang="ts">
/** Navigation menus of one agency website: Header, Footer and Legal links. */
import { router } from '@inertiajs/vue3';
import { useEventListener } from '@vueuse/core';
import { Info } from '@lucide/vue';
import { computed, onBeforeUnmount, reactive, ref } from 'vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Tabs from '@/Components/ui/Tabs.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import MenuEditor, { type MenuData, type MenuPage } from './Partials/MenuEditor.vue';

const props = defineProps<{
    agency: AgencySummary;
    menus: MenuData[];
    pages: MenuPage[];
    limits: { items: number };
}>();

const current = ref(props.menus[0]?.location ?? 'header');
const dirty = reactive<Record<string, boolean>>({});

const tabs = computed(() => props.menus.map((menu) => ({ value: menu.location, label: dirty[menu.location] ? `${menu.label} •` : menu.label, count: menu.items.length })));
const draftPages = computed(() => props.pages.filter((page) => page.status !== 'published'));
const anyDirty = computed(() => Object.values(dirty).some(Boolean));
const pagesUrl = computed(() => route('admin.agencies.pages.index', props.agency.id));

const stopGuard = router.on('before', (event) => {
    if (event.detail.visit.method !== 'get' || !anyDirty.value) return;
    if (!window.confirm('A menu has unsaved changes. Leave without saving?')) event.preventDefault();
});
onBeforeUnmount(stopGuard);

useEventListener(window, 'beforeunload', (event: BeforeUnloadEvent) => {
    if (anyDirty.value) event.preventDefault();
});
</script>

<template>
    <AdminLayout :title="`Navigation · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'Navigation' }]">
        <AgencyHeader :agency="agency" current="menus" tool="pages" />

        <div class="mb-4">
            <h2 class="text-lg font-semibold tracking-tight text-ink">Navigation menus</h2>
            <p class="mt-1 max-w-2xl text-[13.5px] text-muted">Choose the links shown in the header, the footer and the legal line of every page. Drag links to change their order.</p>
        </div>

        <div class="mb-4 flex items-start gap-3 rounded-lg border border-info/20 bg-info-soft px-4 py-3" role="note">
            <Info class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" />
            <p class="text-[13px] leading-relaxed text-body">
                <strong class="font-semibold text-ink">Links to unpublished pages are hidden on the website.</strong>
                They reappear by themselves when the page is published, so visitors never land on a missing page.
                <template v-if="draftPages.length">
                    Currently not published: <span class="font-medium text-ink">{{ draftPages.map((page) => page.title).join(', ') }}</span>.
                </template>
            </p>
        </div>

        <Tabs v-model="current" :tabs="tabs" class="mb-4" />

        <!-- All three editors stay mounted so switching tabs never loses unsaved edits. -->
        <MenuEditor v-for="menu in menus" v-show="current === menu.location" :key="menu.location" :menu="menu" :pages="pages" :agency-id="agency.id" :max-items="limits.items" :pages-url="pagesUrl"
                    @dirty="dirty[menu.location] = $event" />
    </AdminLayout>
</template>
