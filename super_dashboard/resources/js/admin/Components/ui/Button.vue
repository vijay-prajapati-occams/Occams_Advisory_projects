<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { LoaderCircle } from '@lucide/vue';
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        variant?: 'primary' | 'secondary' | 'ghost' | 'danger' | 'accent' | 'outline';
        size?: 'xs' | 'sm' | 'md' | 'lg';
        href?: string;
        /** Render a plain <a> (external links, downloads) instead of an Inertia visit. */
        external?: boolean;
        type?: 'button' | 'submit' | 'reset';
        loading?: boolean;
        disabled?: boolean;
        icon?: boolean;
        block?: boolean;
    }>(),
    { variant: 'secondary', size: 'md', type: 'button' },
);

const classes = computed(() =>
    cn(
        'inline-flex shrink-0 select-none items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium transition duration-150 active:scale-[0.985] disabled:pointer-events-none disabled:opacity-50',
        {
            primary: 'bg-ink text-white shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_1px_2px_rgb(20_23_28/0.3)] hover:bg-[#262b33]',
            accent: 'bg-brand-500 text-white shadow-[inset_0_1px_0_rgb(255_255_255/0.25),0_1px_2px_rgb(199_114_8/0.5)] hover:bg-brand-600',
            secondary: 'border border-line-strong bg-surface text-ink shadow-card hover:border-faint hover:bg-canvas',
            outline: 'border border-line-strong bg-transparent text-ink hover:bg-surface',
            ghost: 'text-body hover:bg-ink/5 hover:text-ink',
            danger: 'bg-danger text-white shadow-[inset_0_1px_0_rgb(255_255_255/0.15)] hover:bg-[#ad2b22]',
        }[props.variant],
        props.icon
            ? { xs: 'size-7', sm: 'size-8', md: 'size-9', lg: 'size-11' }[props.size]
            : { xs: 'h-7 px-2 text-xs', sm: 'h-8 px-3 text-[13px]', md: 'h-9 px-3.5 text-sm', lg: 'h-11 px-5 text-[15px]' }[props.size],
        props.block && 'w-full',
    ),
);
</script>

<template>
    <a v-if="href && external" :href="href" :class="classes"><slot /></a>
    <Link v-else-if="href" :href="href" :class="classes"><slot /></Link>
    <button v-else :type="type" :class="classes" :disabled="disabled || loading" :aria-busy="loading || undefined">
        <LoaderCircle v-if="loading" class="size-4 animate-spin" aria-hidden="true" />
        <slot />
    </button>
</template>
