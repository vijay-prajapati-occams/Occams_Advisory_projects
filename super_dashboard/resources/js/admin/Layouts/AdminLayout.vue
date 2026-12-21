<script setup lang="ts">
/**
 * Dashboard shell: collapsible ink sidebar, top bar (global agency search, quick-create,
 * notifications, user menu), breadcrumbs and the page content.
 */
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { useStorage } from '@vueuse/core';
import { Bell, ChevronRight, LogOut, Menu, PanelLeftClose, PanelLeftOpen, Plus, Sparkles, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import CommandSearch from '@/Components/layout/CommandSearch.vue';
import SidebarNav from '@/Components/layout/SidebarNav.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Button from '@/Components/ui/Button.vue';
import ConfirmDialog from '@/Components/ui/ConfirmDialog.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import Toaster from '@/Components/ui/Toaster.vue';
import { usePermissions } from '@/composables/usePermissions';
import { hasRoute, route } from '@/lib/route';
import type { Breadcrumb, SharedProps } from '@/types';

defineProps<{
    title: string;
    breadcrumbs?: Breadcrumb[];
    /** Full-bleed pages (wizard, page builder) manage their own padding and width. */
    flush?: boolean;
}>();

const page = usePage<SharedProps>();
const { can, user } = usePermissions();

const collapsed = useStorage('taf:sidebar-collapsed', false);
const mobileOpen = ref(false);
const unread = computed(() => page.props.nav?.unread_inquiries ?? 0);

// Close the mobile drawer after every navigation.
watch(() => page.url, () => (mobileOpen.value = false));

function logout(): void {
    router.post(route('logout'));
}
</script>

<template>
    <Head :title="title" />

    <div class="flex min-h-dvh bg-canvas">
        <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-ink focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

        <!-- Sidebar (desktop) -->
        <aside class="sticky top-0 hidden h-dvh shrink-0 flex-col bg-night text-night-text transition-[width] duration-300 ease-out lg:flex" :class="collapsed ? 'w-[68px]' : 'w-[264px]'">
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-night-line px-4">
                <Link :href="route('admin.dashboard')" class="flex min-w-0 items-center gap-3" aria-label="Website Factory — overview">
                    <span class="inline-grid size-9 shrink-0 place-items-center rounded-[10px] bg-gradient-to-br from-brand-300 to-brand-600 text-night shadow-[inset_0_1px_0_rgb(255_255_255/0.35)]">
                        <svg viewBox="0 0 24 24" class="size-5" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4 21 12 3.4 3.6l-.1 6.5L15 12 3.3 13.9z" /></svg>
                    </span>
                    <span v-if="!collapsed" class="min-w-0 leading-tight">
                        <span class="block truncate text-[14px] font-semibold tracking-tight text-white">Website Factory</span>
                        <span class="block truncate text-[11px] text-night-text">Travel agency platform</span>
                    </span>
                </Link>
            </div>

            <SidebarNav :collapsed="collapsed" />

            <div class="shrink-0 border-t border-night-line p-3">
                <button type="button" class="flex w-full items-center gap-3 rounded-md px-2.5 py-2 text-[13px] text-night-text transition hover:bg-white/5 hover:text-white"
                        :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'" @click="collapsed = !collapsed">
                    <component :is="collapsed ? PanelLeftOpen : PanelLeftClose" class="size-[18px] shrink-0" />
                    <span v-if="!collapsed">Collapse</span>
                </button>
            </div>
        </aside>

        <!-- Sidebar (mobile drawer) -->
        <Transition enter-active-class="transition duration-200" enter-from-class="opacity-0" leave-active-class="transition duration-150" leave-to-class="opacity-0">
            <div v-if="mobileOpen" class="fixed inset-0 z-40 bg-ink/50 lg:hidden" @click="mobileOpen = false" />
        </Transition>
        <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="-translate-x-full" leave-active-class="transition duration-200" leave-to-class="-translate-x-full">
            <aside v-if="mobileOpen" class="fixed inset-y-0 left-0 z-50 flex w-[280px] max-w-[86vw] flex-col bg-night text-night-text lg:hidden" role="dialog" aria-modal="true" aria-label="Navigation">
                <div class="flex h-16 shrink-0 items-center justify-between border-b border-night-line px-4">
                    <span class="text-[14px] font-semibold text-white">Website Factory</span>
                    <button type="button" class="inline-grid size-9 place-items-center rounded-md text-night-text hover:bg-white/5 hover:text-white" aria-label="Close navigation" @click="mobileOpen = false">
                        <X class="size-5" />
                    </button>
                </div>
                <SidebarNav :collapsed="false" />
            </aside>
        </Transition>

        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top bar -->
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b border-line bg-canvas/85 px-4 backdrop-blur-md sm:px-6">
                <button type="button" class="inline-grid size-9 place-items-center rounded-md text-body hover:bg-ink/5 lg:hidden" aria-label="Open navigation" @click="mobileOpen = true">
                    <Menu class="size-5" />
                </button>

                <CommandSearch v-if="can('agencies.view')" class="min-w-0 flex-1 sm:max-w-md" />
                <div v-else class="flex-1" />

                <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
                    <Button v-if="can('agencies.create') && hasRoute('admin.wizard.create')" variant="accent" size="sm" :href="route('admin.wizard.create')" class="hidden sm:inline-flex">
                        <Sparkles class="size-4" /> Create website
                    </Button>
                    <Button v-if="can('agencies.create') && hasRoute('admin.wizard.create')" variant="accent" size="sm" icon :href="route('admin.wizard.create')" class="sm:hidden" aria-label="Create website">
                        <Plus class="size-4" />
                    </Button>

                    <Dropdown v-if="can('leads.view')" width="w-80">
                        <template #trigger>
                            <button type="button" class="relative inline-grid size-9 place-items-center rounded-md text-body transition hover:bg-ink/5" :aria-label="unread ? `${unread} unread inquiries` : 'Notifications'">
                                <Bell class="size-[18px]" />
                                <span v-if="unread" class="absolute right-1.5 top-1.5 inline-flex min-w-4 items-center justify-center rounded-full bg-brand-500 px-1 text-[10px] font-semibold leading-4 text-white ring-2 ring-canvas">{{ unread > 9 ? '9+' : unread }}</span>
                            </button>
                        </template>
                        <div class="px-3 py-2.5">
                            <p class="text-[13px] font-semibold text-ink">Notifications</p>
                            <p class="mt-0.5 text-xs text-muted">
                                {{ unread ? `${unread} unread ${unread === 1 ? 'inquiry' : 'inquiries'} waiting for a reply.` : 'You are all caught up.' }}
                            </p>
                        </div>
                        <DropdownItem separator />
                        <DropdownItem v-if="hasRoute('admin.inquiries.index')" :href="route('admin.inquiries.index', { unread: 1 })">
                            View unread inquiries
                            <template #trailing><ChevronRight class="size-3.5 text-faint" /></template>
                        </DropdownItem>
                        <DropdownItem v-if="hasRoute('admin.leads.index')" :href="route('admin.leads.index')">
                            Open lead pipeline
                            <template #trailing><ChevronRight class="size-3.5 text-faint" /></template>
                        </DropdownItem>
                    </Dropdown>

                    <Dropdown v-if="user" width="w-60">
                        <template #trigger>
                            <button type="button" class="flex items-center gap-2 rounded-full p-0.5 pr-0.5 transition hover:bg-ink/5 sm:pr-2.5" aria-label="Account menu">
                                <Avatar :name="user.name" />
                                <span class="hidden max-w-32 truncate text-[13px] font-medium text-ink sm:block">{{ user.name }}</span>
                            </button>
                        </template>
                        <div class="px-3 py-2.5">
                            <p class="truncate text-[13px] font-semibold text-ink">{{ user.name }}</p>
                            <p class="truncate text-xs text-muted">{{ user.email }}</p>
                            <p class="mt-1.5 inline-flex rounded-full bg-sunken px-2 py-px text-[11px] font-medium text-body">{{ user.is_super_admin ? 'Super Admin' : 'Admin' }}</p>
                        </div>
                        <DropdownItem separator />
                        <DropdownItem v-if="hasRoute('admin.profile.edit')" :href="route('admin.profile.edit')">Profile &amp; password</DropdownItem>
                        <DropdownItem :icon="LogOut" @select="logout">Sign out</DropdownItem>
                    </Dropdown>
                </div>
            </header>

            <main id="content" class="flex min-w-0 flex-1 flex-col" tabindex="-1">
                <div :class="flush ? 'flex min-h-0 flex-1 flex-col' : 'mx-auto w-full max-w-[1400px] px-4 py-6 sm:px-6 sm:py-8'">
                    <nav v-if="breadcrumbs?.length && !flush" class="mb-4 flex flex-wrap items-center gap-1.5 text-[12.5px] text-muted" aria-label="Breadcrumb">
                        <Link :href="route('admin.dashboard')" class="hover:text-ink">Overview</Link>
                        <template v-for="crumb in breadcrumbs" :key="crumb.label">
                            <ChevronRight class="size-3.5 text-faint" aria-hidden="true" />
                            <Link v-if="crumb.href" :href="crumb.href" class="hover:text-ink">{{ crumb.label }}</Link>
                            <span v-else class="font-medium text-ink" aria-current="page">{{ crumb.label }}</span>
                        </template>
                    </nav>
                    <slot />
                </div>
            </main>
        </div>
    </div>

    <ConfirmDialog />
    <Toaster />
</template>
