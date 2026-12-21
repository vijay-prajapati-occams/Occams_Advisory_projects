<script setup lang="ts">
/** Chronological history of a lead (newest first), one icon per activity type. */
import {
    ArrowRightLeft, CircleCheck, Clock, FilePlus2, History, Inbox, Send, StickyNote, Trash2, UserCheck, UserPlus,
} from '@lucide/vue';
import type { Component } from 'vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { formatDateTime, timeAgo } from '@/lib/utils';

export interface Activity {
    id: number;
    type: string;
    description: string;
    meta: Record<string, unknown> | null;
    user: string | null;
    created_at: string | null;
}

defineProps<{ activities: Activity[] }>();

const STYLES: Record<string, [Component, string]> = {
    created: [UserPlus, 'bg-info-soft text-info'],
    inquiry_received: [Inbox, 'bg-brand-50 text-brand-700'],
    status_changed: [ArrowRightLeft, 'bg-violet-soft text-violet'],
    assigned: [UserCheck, 'bg-success-soft text-success'],
    note_added: [StickyNote, 'bg-warning-soft text-warning'],
    note_deleted: [Trash2, 'bg-sunken text-muted'],
    quotation_created: [FilePlus2, 'bg-sunken text-body'],
    quotation_sent: [Send, 'bg-brand-50 text-brand-700'],
    quotation_accepted: [CircleCheck, 'bg-success-soft text-success'],
    quotation_expired: [Clock, 'bg-danger-soft text-danger'],
};

const style = (type: string): [Component, string] => STYLES[type] ?? [History, 'bg-sunken text-muted'];
const isStatusChange = (activity: Activity): boolean =>
    activity.type === 'status_changed' && typeof activity.meta?.from === 'string' && typeof activity.meta?.to === 'string';
</script>

<template>
    <ol class="relative">
        <li v-for="(activity, index) in activities" :key="activity.id" class="relative flex gap-3.5 pb-5 last:pb-0">
            <span v-if="index < activities.length - 1" class="absolute left-[15px] top-8 h-[calc(100%-2rem)] w-px bg-line" aria-hidden="true" />
            <span class="relative z-[1] inline-grid size-[31px] shrink-0 place-items-center rounded-full ring-4 ring-surface" :class="style(activity.type)[1]">
                <component :is="style(activity.type)[0]" class="size-[15px]" aria-hidden="true" />
            </span>
            <div class="min-w-0 flex-1 pt-1">
                <p v-if="isStatusChange(activity)" class="flex flex-wrap items-center gap-1.5 text-[13px] text-ink">
                    <span class="font-medium">Status changed</span>
                    <StatusBadge :status="String(activity.meta!.from)" size="sm" />
                    <span class="text-faint" aria-hidden="true">→</span><span class="sr-only">to</span>
                    <StatusBadge :status="String(activity.meta!.to)" size="sm" />
                </p>
                <p v-else class="break-words text-[13px] font-medium text-ink">{{ activity.description }}</p>
                <p class="mt-0.5 text-xs text-muted">
                    <span>{{ activity.user ?? 'Website / system' }}</span>
                    <span class="mx-1.5 text-faint" aria-hidden="true">·</span>
                    <time :datetime="activity.created_at ?? undefined" :title="formatDateTime(activity.created_at)">{{ timeAgo(activity.created_at) }}</time>
                </p>
            </div>
        </li>
    </ol>
</template>
