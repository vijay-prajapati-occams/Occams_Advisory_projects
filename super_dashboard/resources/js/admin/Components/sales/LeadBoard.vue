<script setup lang="ts">
/**
 * Kanban view of the lead pipeline: one column per status. Cards can be dragged between columns
 * (when the user may manage leads) or moved with the per-card "Move to" menu – the keyboard-accessible
 * alternative. The server remains the source of truth: a move is a PATCH, then the board reloads.
 */
import { Link, router } from '@inertiajs/vue3';
import { CalendarDays, Ellipsis, GripVertical, Inbox } from '@lucide/vue';
import { ref, watch } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';
import Avatar from '@/Components/ui/Avatar.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';
import type { Option } from '@/types';

export interface BoardLead {
    id: number;
    name: string;
    email: string | null;
    status: string;
    agency: { id: number; name: string } | null;
    assignee: { id: number; name: string } | null;
    package: string | null;
    destination: string | null;
    travel_date: string | null;
    inquiries_count: number;
    created_at: string;
    last_activity_at: string | null;
}

export interface BoardColumn {
    status: string;
    label: string;
    leads: BoardLead[];
}

const props = defineProps<{
    columns: BoardColumn[];
    counts: Record<string, number>;
    statuses: Option<string>[];
    limit: number;
    canManage: boolean;
}>();

// Local copy so a drop is reflected instantly; replaced whenever the server sends a fresh board.
const local = ref<BoardColumn[]>([]);
watch(() => props.columns, (columns) => (local.value = columns.map((column) => ({ ...column, leads: [...column.leads] }))), { immediate: true });

function move(lead: BoardLead, status: string): void {
    if (lead.status === status) return;
    router.patch(route('admin.leads.status', lead.id), { status }, { preserveScroll: true, preserveState: true });
}

function onAdd(status: string, event: unknown): void {
    const lead = (event as { data?: BoardLead }).data;
    if (lead) move(lead, status);
}
</script>

<template>
    <div class="scroll-slim overflow-x-auto px-5 py-4">
        <div class="flex min-w-max gap-3">
            <section v-for="column in local" :key="column.status" class="flex w-[272px] shrink-0 flex-col rounded-lg bg-canvas ring-1 ring-line" :aria-label="`${column.label} leads`">
                <header class="flex items-center justify-between gap-2 px-3 py-2.5">
                    <StatusBadge :status="column.status" size="sm" />
                    <span class="rounded-full bg-surface px-1.5 py-px text-[11px] font-medium tabular-nums text-muted ring-1 ring-line">{{ counts[column.status] ?? 0 }}</span>
                </header>

                <VueDraggable v-model="column.leads" group="leads" :animation="160" :disabled="!canManage" handle="[data-drag-handle]" ghost-class="drag-ghost" chosen-class="drag-chosen"
                              class="flex min-h-24 flex-1 flex-col gap-2 px-2 pb-2" @add="onAdd(column.status, $event)">
                    <article v-for="lead in column.leads" :key="lead.id" class="group rounded-md border border-line bg-surface p-3 shadow-card">
                        <div class="flex items-start gap-1.5">
                            <button v-if="canManage" type="button" data-drag-handle class="-ml-1.5 mt-0.5 inline-grid size-5 shrink-0 cursor-grab place-items-center rounded text-faint hover:bg-ink/5 hover:text-ink active:cursor-grabbing"
                                    :aria-label="`Drag ${lead.name} to another status`" tabindex="-1">
                                <GripVertical class="size-3.5" />
                            </button>
                            <Link :href="route('admin.leads.show', lead.id)" class="min-w-0 flex-1 rounded-sm">
                                <span class="block truncate text-[13px] font-semibold text-ink hover:underline">{{ lead.name }}</span>
                                <span class="block truncate text-[11.5px] text-muted">{{ lead.agency?.name ?? '—' }}</span>
                            </Link>
                            <Dropdown v-if="canManage">
                                <template #trigger>
                                    <button type="button" class="-mr-1 -mt-0.5 inline-grid size-6 shrink-0 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink" :aria-label="`Move ${lead.name} to another status`">
                                        <Ellipsis class="size-4" />
                                    </button>
                                </template>
                                <p class="px-2.5 pb-1 pt-1.5 text-[11px] font-semibold uppercase tracking-wide text-faint">Move to</p>
                                <DropdownItem v-for="status in statuses" :key="status.value" :disabled="status.value === lead.status" @select="move(lead, status.value)">{{ status.label }}</DropdownItem>
                            </Dropdown>
                        </div>

                        <p v-if="lead.package || lead.destination" class="mt-2 line-clamp-2 text-[12.5px] leading-snug text-body">{{ lead.package ?? lead.destination }}</p>

                        <div class="mt-2.5 flex items-center justify-between gap-2 text-[11.5px] text-muted">
                            <span v-if="lead.travel_date" class="inline-flex items-center gap-1 whitespace-nowrap"><CalendarDays class="size-3" aria-hidden="true" /> {{ formatDate(lead.travel_date) }}</span>
                            <span v-else class="whitespace-nowrap">{{ timeAgo(lead.last_activity_at ?? lead.created_at) }}</span>
                            <span class="inline-flex items-center gap-1.5">
                                <span v-if="lead.inquiries_count > 1" class="inline-flex items-center gap-0.5" :title="`${lead.inquiries_count} inquiries`"><Inbox class="size-3" aria-hidden="true" /> {{ lead.inquiries_count }}</span>
                                <Avatar v-if="lead.assignee" :name="lead.assignee.name" size="sm" />
                                <span v-else class="rounded-full border border-dashed border-line-strong px-1.5 py-px text-[10.5px]">Unassigned</span>
                            </span>
                        </div>
                    </article>
                </VueDraggable>

                <p v-if="!column.leads.length" class="-mt-20 px-3 pb-8 text-center text-xs text-faint">No leads</p>
                <p v-else-if="(counts[column.status] ?? 0) > column.leads.length" class="px-3 pb-2.5 text-center text-[11.5px] text-muted">
                    Showing the {{ limit }} most recent of {{ counts[column.status] }}
                </p>
            </section>
        </div>
    </div>
</template>
