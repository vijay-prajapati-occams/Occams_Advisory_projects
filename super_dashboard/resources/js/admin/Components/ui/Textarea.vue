<script setup lang="ts">
import { cn } from '@/lib/utils';

const model = defineModel<string | null>();

withDefaults(defineProps<{ rows?: number; class?: string }>(), { rows: 4 });
</script>

<template>
    <textarea v-model="model" :rows="rows" :class="cn('control resize-y leading-relaxed', $props.class)" />
</template>
