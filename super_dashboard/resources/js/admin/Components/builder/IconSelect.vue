<script setup lang="ts">
/**
 * Visual picker for "icon" select fields. The glyphs are the website's own icon set
 * (resources/data/icons.json), so what the editor picks is exactly what visitors see.
 */
import { ChevronDown } from '@lucide/vue';
import { PopoverContent, PopoverPortal, PopoverRoot, PopoverTrigger } from 'reka-ui';
import { ref } from 'vue';
import siteIcons from '../../../../data/icons.json';

const model = defineModel<string | null>();

defineProps<{ options: string[]; id?: string }>();

const open = ref(false);
const glyphs = siteIcons as Record<string, string>;

const name = (key: string | null | undefined): string => (key ?? '').replace(/-/g, ' ');

function pick(key: string): void {
    model.value = key;
    open.value = false;
}
</script>

<template>
    <PopoverRoot v-model:open="open">
        <PopoverTrigger :id="id" class="control flex items-center gap-2.5 text-left" :aria-label="`Icon: ${name(model) || 'none'}`">
            <!-- eslint-disable-next-line vue/no-v-html — static SVG paths shipped with the app -->
            <svg v-if="model && glyphs[model]" viewBox="0 0 24 24" class="size-[18px] shrink-0 text-ink" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" v-html="glyphs[model]" />
            <span class="min-w-0 flex-1 truncate capitalize">{{ name(model) || 'Choose an icon' }}</span>
            <ChevronDown class="size-4 shrink-0 text-muted" aria-hidden="true" />
        </PopoverTrigger>
        <PopoverPortal>
            <PopoverContent align="start" :side-offset="6" class="z-[70] w-[304px] rounded-lg bg-surface p-2 shadow-pop outline-none data-[state=open]:animate-pop-in">
                <ul class="scroll-slim grid max-h-64 grid-cols-7 gap-1 overflow-y-auto" role="listbox" aria-label="Icons">
                    <li v-for="key in options" :key="key">
                        <button type="button" role="option" :aria-selected="model === key" :title="name(key)" :aria-label="name(key)"
                                class="inline-grid size-9 place-items-center rounded-md text-body transition hover:bg-ink/5 hover:text-ink aria-selected:bg-ink aria-selected:text-white"
                                @click="pick(key)">
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" v-html="glyphs[key] ?? ''" />
                        </button>
                    </li>
                </ul>
            </PopoverContent>
        </PopoverPortal>
    </PopoverRoot>
</template>
