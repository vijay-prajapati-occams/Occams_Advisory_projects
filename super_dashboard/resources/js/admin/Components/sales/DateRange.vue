<script setup lang="ts">
/** Compact "from – to" date filter (YYYY-MM-DD strings, null when empty). Works with useTable filters. */
const from = defineModel<string | null>('from', { default: null });
const to = defineModel<string | null>('to', { default: null });

withDefaults(defineProps<{ label?: string }>(), { label: 'Received' });

const read = (event: Event): string | null => (event.target as HTMLInputElement).value || null;
</script>

<template>
    <div class="flex items-center gap-1.5" role="group" :aria-label="`${label} date range`">
        <input type="date" :value="from ?? ''" :max="to ?? undefined" :aria-label="`${label} from`" class="control w-[8.4rem] px-2 py-1.5 text-[13px]"
               :class="!from && 'text-muted'" @change="from = read($event)" />
        <span class="text-faint" aria-hidden="true">–</span>
        <input type="date" :value="to ?? ''" :min="from ?? undefined" :aria-label="`${label} to`" class="control w-[8.4rem] px-2 py-1.5 text-[13px]"
               :class="!to && 'text-muted'" @change="to = read($event)" />
    </div>
</template>
