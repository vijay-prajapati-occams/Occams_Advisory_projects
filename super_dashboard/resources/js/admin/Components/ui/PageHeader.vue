<script setup lang="ts">
defineProps<{ title: string; description?: string; eyebrow?: string }>();
</script>

<template>
    <header class="mb-6 flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
        <div class="min-w-0">
            <p v-if="eyebrow" class="eyebrow mb-1.5">{{ eyebrow }}</p>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[22px] font-semibold leading-tight tracking-tight text-ink sm:text-2xl">{{ title }}</h1>
                <slot name="badge" />
            </div>
            <p v-if="description || $slots.description" class="mt-1.5 max-w-2xl text-[13.5px] text-muted"><slot name="description">{{ description }}</slot></p>
        </div>
        <div v-if="$slots.actions" class="flex flex-wrap items-center gap-2"><slot name="actions" /></div>
    </header>
</template>
