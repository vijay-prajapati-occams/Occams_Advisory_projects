<script setup lang="ts">
/** One place that maps every status value used in the platform to a label and colour. */
import { computed } from 'vue';
import Badge, { type BadgeTone } from './Badge.vue';

const props = defineProps<{ status: string; label?: string; size?: 'sm' | 'md' }>();

const MAP: Record<string, [string, BadgeTone]> = {
    // agencies / pages / packages
    draft: ['Draft', 'neutral'],
    preview: ['Preview', 'violet'],
    published: ['Published', 'success'],
    suspended: ['Suspended', 'warning'],
    archived: ['Archived', 'dark'],
    // domains
    pending: ['Pending', 'warning'],
    active: ['Active', 'success'],
    failed: ['Failed', 'danger'],
    disabled: ['Disabled', 'neutral'],
    managed: ['Managed', 'info'],
    // leads
    new: ['New', 'info'],
    contacted: ['Contacted', 'violet'],
    quotation_sent: ['Quotation sent', 'brand'],
    follow_up: ['Follow-up', 'warning'],
    converted: ['Converted', 'success'],
    closed: ['Closed', 'neutral'],
    // quotations
    sent: ['Sent', 'info'],
    accepted: ['Accepted', 'success'],
    revised: ['Revised', 'neutral'],
    expired: ['Expired', 'danger'],
    // inquiries
    inquiry: ['Inquiry', 'neutral'],
    quotation_request: ['Quotation request', 'brand'],
    // generic
    inactive: ['Inactive', 'neutral'],
    processing: ['Processing', 'info'],
    completed: ['Completed', 'success'],
};

const entry = computed(() => MAP[props.status] ?? [props.status.replace(/_/g, ' '), 'neutral' as BadgeTone]);
</script>

<template>
    <Badge :tone="entry[1]" :size="size" dot class="capitalize">{{ label ?? entry[0] }}</Badge>
</template>
