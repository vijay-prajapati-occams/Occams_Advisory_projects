<script setup lang="ts">
/** Palette presets + the eight colour tokens, with plain-language contrast warnings. */
import { RotateCcw, TriangleAlert } from '@lucide/vue';
import { computed } from 'vue';
import Button from '@/Components/ui/Button.vue';
import ColorField from '@/Components/ui/ColorField.vue';
import type { ThemeTokens } from '@/types';

interface Preset { id: number; name: string; tokens: ThemeTokens }

const tokens = defineModel<ThemeTokens>({ required: true });

const props = defineProps<{
    labels: Record<keyof ThemeTokens, string>;
    themeName?: string;
    themeDefaults?: ThemeTokens;
    themePresets?: Preset[];
    universalPresets?: Preset[];
}>();

const keys = computed(() => Object.keys(props.labels) as Array<keyof ThemeTokens>);

function apply(next: ThemeTokens): void {
    tokens.value = { ...tokens.value, ...next };
}

function set(key: keyof ThemeTokens, value: string): void {
    tokens.value = { ...tokens.value, [key]: value };
}

const isActive = (preset: Preset): boolean => keys.value.every((key) => preset.tokens[key] === tokens.value[key]);

function luminance(hex: string): number {
    const channel = (i: number): number => {
        const c = parseInt(hex.slice(i, i + 2), 16) / 255;
        return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
    };
    return 0.2126 * channel(1) + 0.7152 * channel(3) + 0.0722 * channel(5);
}

function contrast(a: string, b: string): number {
    const [l1, l2] = [luminance(a), luminance(b)].sort((x, y) => y - x);
    return (l1 + 0.05) / (l2 + 0.05);
}

const warnings = computed(() => {
    const list: string[] = [];
    const t = tokens.value;
    if (contrast(t.text, t.background) < 4.5) list.push('Text and background colours are too similar — body text will be hard to read.');
    if (contrast(t.accent, t.background) < 2.2) list.push('The accent colour barely stands out from the background; labels and links that use it may be hard to see.');
    if (contrast(t.primary, t.background) < 1.6) list.push('Primary and background colours are almost identical, so dark sections will not stand out.');
    return list;
});
</script>

<template>
    <div class="space-y-6">
        <section v-if="themePresets?.length">
            <div class="mb-2.5 flex items-center justify-between">
                <h3 class="eyebrow">{{ themeName }} palettes</h3>
                <Button v-if="themeDefaults" variant="ghost" size="xs" @click="apply(themeDefaults)"><RotateCcw class="size-3.5" /> Theme default</Button>
            </div>
            <ul class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                <li v-for="preset in themePresets" :key="preset.id">
                    <button type="button" class="w-full rounded-lg border bg-surface p-2 text-left transition" :aria-pressed="isActive(preset)"
                            :class="isActive(preset) ? 'border-ink ring-1 ring-ink' : 'border-line hover:border-line-strong'" @click="apply(preset.tokens)">
                        <span class="flex h-9 overflow-hidden rounded-md ring-1 ring-inset ring-ink/10" aria-hidden="true">
                            <span class="flex-[2]" :style="{ background: preset.tokens.primary }" />
                            <span class="flex-1" :style="{ background: preset.tokens.accent }" />
                            <span class="flex-1" :style="{ background: preset.tokens.secondary }" />
                            <span class="flex-1" :style="{ background: preset.tokens.background }" />
                        </span>
                        <span class="mt-1.5 block truncate text-xs font-medium text-ink">{{ preset.name }}</span>
                    </button>
                </li>
            </ul>
        </section>

        <section v-if="universalPresets?.length">
            <h3 class="eyebrow mb-2.5">Brand palettes for any theme</h3>
            <ul class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                <li v-for="preset in universalPresets" :key="preset.id">
                    <button type="button" class="flex w-full items-center gap-2.5 rounded-lg border bg-surface p-2 text-left transition" :aria-pressed="isActive(preset)"
                            :class="isActive(preset) ? 'border-ink ring-1 ring-ink' : 'border-line hover:border-line-strong'" @click="apply(preset.tokens)">
                        <span class="flex shrink-0 -space-x-1.5" aria-hidden="true">
                            <span v-for="key in (['primary', 'accent', 'secondary'] as const)" :key="key" class="size-5 rounded-full ring-2 ring-surface" :style="{ background: preset.tokens[key], boxShadow: 'inset 0 0 0 1px rgb(0 0 0 / 0.1)' }" />
                        </span>
                        <span class="min-w-0 truncate text-xs font-medium text-ink">{{ preset.name }}</span>
                    </button>
                </li>
            </ul>
        </section>

        <section>
            <h3 class="eyebrow mb-2.5">Colours</h3>
            <div class="grid gap-2.5 sm:grid-cols-2">
                <ColorField v-for="key in keys" :key="key" :model-value="tokens[key]" :label="labels[key]" @update:model-value="set(key, $event)" />
            </div>
            <p class="mt-2.5 text-xs text-muted">Text placed on the header, footer and buttons automatically switches between light and dark to stay readable.</p>
        </section>

        <ul v-if="warnings.length" class="space-y-2">
            <li v-for="warning in warnings" :key="warning" class="flex gap-2.5 rounded-lg border border-warning/30 bg-warning-soft px-3.5 py-2.5 text-[13px] text-body">
                <TriangleAlert class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" /> {{ warning }}
            </li>
        </ul>
    </div>
</template>
