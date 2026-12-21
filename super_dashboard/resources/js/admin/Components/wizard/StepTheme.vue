<script setup lang="ts">
import { Check, Monitor, Smartphone } from '@lucide/vue';
import { useWizard } from '@/composables/useWizard';
import type { WizardTheme } from './types';

const { payload, props, selectTheme } = useWizard();

const swatches = (theme: WizardTheme): string[] => [theme.tokens.primary, theme.tokens.accent, theme.tokens.secondary, theme.tokens.background];
</script>

<template>
    <div class="space-y-6">
        <header>
            <h2 class="text-xl font-semibold tracking-tight text-ink">Choose a theme</h2>
            <p class="mt-1 text-[13.5px] text-muted">The theme controls the complete layout and motion of the website. You can switch it later without losing any content.</p>
        </header>

        <ul class="grid gap-5 lg:grid-cols-2" role="radiogroup" aria-label="Website theme">
            <li v-for="theme in props.themes" :key="theme.id">
                <div class="group relative overflow-hidden rounded-2xl border bg-surface transition"
                     :class="payload.theme_id === theme.id ? 'border-ink shadow-pop ring-1 ring-ink' : 'border-line hover:border-line-strong hover:shadow-pop'">
                    <!-- Preview: real screenshots when available, otherwise a palette-true miniature -->
                    <div class="relative aspect-[16/10] overflow-hidden" :style="{ background: theme.tokens.primary }">
                        <img v-if="theme.preview.desktop" :src="theme.preview.desktop" :alt="`${theme.name} desktop preview`" loading="lazy"
                             class="size-full object-cover object-top transition duration-[1.2s] ease-out group-hover:scale-[1.03]" />
                        <div v-else class="flex size-full flex-col justify-end p-6" aria-hidden="true">
                            <span class="mb-2 h-1.5 w-12 rounded-full" :style="{ background: theme.tokens.accent }" />
                            <span class="text-2xl font-semibold leading-tight text-white">{{ theme.name }}</span>
                            <span class="mt-3 h-8 w-28 rounded" :style="{ background: theme.tokens.button }" />
                        </div>

                        <div v-if="theme.preview.mobile" class="absolute bottom-0 right-5 w-[22%] translate-y-[14%] overflow-hidden rounded-t-[14px] border-[5px] border-b-0 border-ink bg-ink shadow-pop transition duration-700 ease-out group-hover:translate-y-[6%]">
                            <img :src="theme.preview.mobile" :alt="`${theme.name} mobile preview`" loading="lazy" class="aspect-[9/16] w-full object-cover object-top" />
                        </div>

                        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-ink backdrop-blur">
                            <Monitor class="size-3" /> <Smartphone class="size-3" /> Responsive
                        </span>
                        <span v-if="payload.theme_id === theme.id" class="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-ink px-2.5 py-1 text-[11px] font-semibold text-white">
                            <Check class="size-3" :stroke-width="3" /> Selected
                        </span>
                    </div>

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="text-[17px] font-semibold tracking-tight text-ink">{{ theme.name }}</h3>
                                <p class="mt-0.5 text-[12.5px] font-medium text-brand-600">{{ theme.style }}</p>
                            </div>
                            <span class="flex shrink-0 -space-x-1.5" aria-hidden="true">
                                <span v-for="color in swatches(theme)" :key="color" class="size-5 rounded-full ring-2 ring-surface" :style="{ background: color, boxShadow: 'inset 0 0 0 1px rgb(0 0 0 / 0.08)' }" />
                            </span>
                        </div>
                        <p class="mt-3 text-[13px] leading-relaxed text-body">{{ theme.description }}</p>
                        <p v-if="theme.ideal_for" class="mt-2 text-xs text-muted"><span class="font-medium text-ink">Ideal for:</span> {{ theme.ideal_for }}</p>
                        <button type="button" role="radio" :aria-checked="payload.theme_id === theme.id"
                                class="mt-4 inline-flex h-9 w-full items-center justify-center gap-2 rounded-md text-sm font-medium transition"
                                :class="payload.theme_id === theme.id ? 'bg-ink text-white' : 'border border-line-strong bg-surface text-ink hover:bg-canvas'"
                                @click="selectTheme(theme.id)">
                            <Check v-if="payload.theme_id === theme.id" class="size-4" />
                            {{ payload.theme_id === theme.id ? 'Selected' : `Select ${theme.name}` }}
                        </button>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</template>
