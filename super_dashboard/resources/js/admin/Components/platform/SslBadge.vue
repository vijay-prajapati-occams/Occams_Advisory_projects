<script setup lang="ts">
/**
 * HTTPS state of a domain. The platform never issues certificates, so the wording only states what is known:
 * managed (wildcard certificate), not verified yet, certificate needed, or a certificate that was actually seen.
 */
import { computed } from 'vue';
import Badge, { type BadgeTone } from '@/Components/ui/Badge.vue';

const props = defineProps<{ status: string; size?: 'sm' | 'md' }>();

const MAP: Record<string, { label: string; tone: BadgeTone; title: string }> = {
    managed: { label: 'Wildcard certificate', tone: 'info', title: 'Covered by the platform wildcard certificate for managed subdomains.' },
    pending: { label: 'After verification', tone: 'neutral', title: 'A certificate can only be issued once the domain is verified.' },
    action_required: { label: 'Certificate needed', tone: 'warning', title: 'Verified. Issue a certificate for this hostname on your web server or proxy — the platform does not issue certificates.' },
    active: { label: 'Valid certificate', tone: 'success', title: 'The last HTTPS check reached this domain over a valid certificate.' },
};

const entry = computed(() => MAP[props.status] ?? { label: props.status.replace(/_/g, ' '), tone: 'neutral' as BadgeTone, title: '' });
</script>

<template>
    <Badge :tone="entry.tone" :size="size" :title="entry.title">{{ entry.label }}</Badge>
</template>
