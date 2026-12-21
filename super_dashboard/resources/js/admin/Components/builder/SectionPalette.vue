<script setup lang="ts">
/** "Add section" palette: every section type the registry declares, grouped the way editors look for them. */
import { computed, ref, watch } from 'vue';
import Modal from '@/Components/ui/Modal.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import { SECTION_GROUPS, sectionIcon } from './sectionIcons';
import type { SectionDef } from './types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ definitions: SectionDef[]; busy?: boolean; disabledReason?: string | null }>();

const emit = defineEmits<{ select: [type: string] }>();

const search = ref('');
watch(open, (isOpen) => isOpen && (search.value = ''));

const groups = computed(() => {
    const term = search.value.trim().toLowerCase();
    const matches = (definition: SectionDef): boolean => !term || `${definition.label} ${definition.description}`.toLowerCase().includes(term);
    const byType = new Map(props.definitions.map((definition) => [definition.type, definition]));
    const grouped = new Set(SECTION_GROUPS.flatMap((group) => group.types));

    return [
        ...SECTION_GROUPS.map((group) => ({ label: group.label, items: group.types.map((type) => byType.get(type)).filter((d): d is SectionDef => Boolean(d)) })),
        // Types added to the registry later still show up without touching this file.
        { label: 'More', items: props.definitions.filter((definition) => !grouped.has(definition.type)) },
    ]
        .map((group) => ({ ...group, items: group.items.filter(matches) }))
        .filter((group) => group.items.length);
});
</script>

<template>
    <Modal v-model:open="open" title="Add a section" :description="`${definitions.length} section types. New sections start with sensible defaults — edit them before publishing.`" size="lg" flush>
        <div class="border-b border-line px-6 py-3">
            <SearchInput v-model="search" placeholder="Search sections…" class="sm:w-full" />
        </div>
        <p v-if="disabledReason" class="border-b border-warning/25 bg-warning-soft px-6 py-2.5 text-[13px] text-warning" role="status">{{ disabledReason }}</p>

        <div class="space-y-5 px-6 py-5">
            <section v-for="group in groups" :key="group.label">
                <h3 class="eyebrow mb-2">{{ group.label }}</h3>
                <ul class="grid gap-2 sm:grid-cols-2">
                    <li v-for="definition in group.items" :key="definition.type">
                        <button type="button" :disabled="busy || Boolean(disabledReason)" :data-section-type="definition.type"
                                class="group flex h-full w-full items-start gap-3 rounded-lg border border-line bg-surface p-3 text-left transition hover:border-ink hover:shadow-card disabled:pointer-events-none disabled:opacity-50"
                                @click="emit('select', definition.type)">
                            <span class="inline-grid size-9 shrink-0 place-items-center rounded-md bg-sunken text-body transition group-hover:bg-ink group-hover:text-white">
                                <component :is="sectionIcon(definition.icon)" class="size-[18px]" aria-hidden="true" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[13.5px] font-semibold text-ink">{{ definition.label }}</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ definition.description }}</span>
                            </span>
                        </button>
                    </li>
                </ul>
            </section>
            <p v-if="!groups.length" class="py-8 text-center text-[13px] text-muted">No section matches “{{ search }}”.</p>
        </div>
    </Modal>
</template>
