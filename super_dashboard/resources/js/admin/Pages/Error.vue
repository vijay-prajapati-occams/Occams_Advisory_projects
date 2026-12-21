<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{ status: number }>();

const copy = computed(() => ({
    403: ['Access denied', 'You do not have permission to open this page. Ask a Super Admin if you need access.'],
    404: ['Page not found', 'The page you are looking for does not exist or has been moved.'],
    500: ['Something went wrong', 'An unexpected error occurred. Please try again in a moment.'],
    503: ['Temporarily unavailable', 'The platform is undergoing maintenance. Please check back shortly.'],
}[props.status] ?? ['Error', 'An error occurred.']));
</script>

<template>
    <Head :title="copy[0]" />
    <main class="grid min-h-dvh place-items-center bg-canvas px-6">
        <div class="max-w-md text-center">
            <p class="font-mono text-sm font-medium text-brand-600">{{ status }}</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">{{ copy[0] }}</h1>
            <p class="mt-3 text-[15px] text-muted">{{ copy[1] }}</p>
            <Link href="/admin" class="mt-7 inline-flex h-10 items-center rounded-md bg-ink px-4 text-sm font-medium text-white hover:bg-[#262b33]">Back to overview</Link>
        </div>
    </main>
</template>
