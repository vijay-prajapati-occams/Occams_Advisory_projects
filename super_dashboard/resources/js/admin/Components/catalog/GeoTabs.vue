<script setup lang="ts">
/** Route-based tabs shared by the two Destination Manager screens (destinations / countries & regions). */
import { computed } from 'vue';
import Tabs from '@/Components/ui/Tabs.vue';
import { route } from '@/lib/route';

const props = defineProps<{
    current: 'destinations' | 'countries';
    stats: { destinations: number; active: number; countries: number; regions: number };
}>();

const tabs = computed(() => [
    { value: 'destinations', label: 'Destinations', href: route('admin.destinations.index'), count: props.stats.destinations },
    { value: 'countries', label: 'Countries & regions', href: route('admin.countries.index'), count: props.stats.countries },
]);
</script>

<template>
    <Tabs :model-value="current" :tabs="tabs" class="px-5 pt-3" />
</template>
