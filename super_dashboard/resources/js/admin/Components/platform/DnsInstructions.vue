<script setup lang="ts">
/**
 * The DNS records a customer has to create for a custom domain, each value with its own copy button.
 *
 *   <DnsInstructions :domain="domain" />
 */
import { computed } from 'vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import type { DomainRow } from './types';

const props = defineProps<{ domain: DomainRow; compact?: boolean }>();

const records = computed(() => {
    const dns = props.domain.dns;
    if (!dns) return [];

    return [
        {
            step: '1',
            title: 'Prove ownership',
            text: 'Add this TXT record at your DNS provider. It is what the Verify button looks for.',
            type: 'TXT',
            name: dns.txt_name,
            value: dns.txt_value,
        },
        {
            step: '2',
            title: 'Point the domain at the platform',
            text: 'Add this CNAME so visitors reach the website. For a root domain (example.com) use an ALIAS / ANAME record or your provider’s CNAME flattening.',
            type: 'CNAME',
            name: dns.cname_name,
            value: dns.cname_target,
        },
    ];
});
</script>

<template>
    <ol v-if="domain.dns" class="space-y-4">
        <li v-for="record in records" :key="record.type">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-grid size-5 shrink-0 place-items-center rounded-full bg-ink text-[11px] font-semibold text-white" aria-hidden="true">{{ record.step }}</span>
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-semibold text-ink">{{ record.title }}</p>
                    <p v-if="!compact" class="mt-0.5 text-xs leading-relaxed text-muted">{{ record.text }}</p>

                    <dl class="mt-2 overflow-hidden rounded-md border border-line bg-canvas/60 text-[12.5px]">
                        <div class="flex items-center gap-3 border-b border-line px-3 py-1.5">
                            <dt class="w-12 shrink-0 text-[11px] uppercase tracking-wide text-faint">Type</dt>
                            <dd class="font-mono font-medium text-ink">{{ record.type }}</dd>
                        </div>
                        <div class="flex items-center gap-3 border-b border-line px-3 py-1.5">
                            <dt class="w-12 shrink-0 text-[11px] uppercase tracking-wide text-faint">Name</dt>
                            <dd class="min-w-0 flex-1 break-all font-mono text-ink">{{ record.name }}</dd>
                            <CopyButton :text="record.name" :label="`Copy ${record.type} record name`">Copy</CopyButton>
                        </div>
                        <div class="flex items-center gap-3 px-3 py-1.5">
                            <dt class="w-12 shrink-0 text-[11px] uppercase tracking-wide text-faint">Value</dt>
                            <dd class="min-w-0 flex-1 break-all font-mono text-ink">{{ record.value }}</dd>
                            <CopyButton :text="record.value" :label="`Copy ${record.type} record value`">Copy</CopyButton>
                        </div>
                    </dl>
                </div>
            </div>
        </li>
    </ol>
</template>
