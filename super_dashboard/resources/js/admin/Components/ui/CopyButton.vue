<script setup lang="ts">
import { Check, Copy } from '@lucide/vue';
import { ref } from 'vue';
import { copyToClipboard } from '@/lib/utils';

const props = defineProps<{ text: string; label?: string }>();

const copied = ref(false);

async function copy(): Promise<void> {
    if (await copyToClipboard(props.text)) {
        copied.value = true;
        window.setTimeout(() => (copied.value = false), 1800);
    }
}
</script>

<template>
    <button type="button" class="inline-flex items-center gap-1.5 rounded-md px-1.5 py-1 text-xs font-medium text-muted transition hover:bg-ink/5 hover:text-ink" :aria-label="label ?? 'Copy to clipboard'" @click="copy">
        <component :is="copied ? Check : Copy" class="size-3.5" :class="copied && 'text-success'" aria-hidden="true" />
        <slot>{{ copied ? 'Copied' : (label ?? 'Copy') }}</slot>
    </button>
</template>
