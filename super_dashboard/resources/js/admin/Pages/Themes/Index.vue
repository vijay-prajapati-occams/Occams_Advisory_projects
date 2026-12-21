<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, Check, EyeOff, Pencil, Plus, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import PaletteEditor from '@/Components/branding/PaletteEditor.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Modal from '@/Components/ui/Modal.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import { useConfirm } from '@/composables/useConfirm';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { ThemeTokens } from '@/types';

interface Preset { id: number; name: string; is_system: boolean; tokens: ThemeTokens }
interface ThemeRow {
    id: number; key: string; name: string; style: string; description: string; ideal_for: string | null;
    fonts: { display: string; body: string }; features: Record<string, string> | null; is_active: boolean; tokens: ThemeTokens;
    presets: Preset[]; preview: { desktop: string | null; mobile: string | null }; websites: number; websites_published: number; demo: string | null;
}

const props = defineProps<{ themes: ThemeRow[]; universalPresets: Preset[]; tokenLabels: Record<keyof ThemeTokens, string>; canManage: boolean }>();

const confirm = useConfirm();
const FEATURE_LABELS: Record<string, string> = { hero: 'Hero', header: 'Header', three: '3D', motion: 'Motion' };

// --- Palette editor (create / edit custom presets) ---------------------------------------------
const editing = ref<Preset | null>(null);
const open = ref(false);
const form = useForm<{ theme_id: number | null; name: string; tokens: ThemeTokens }>({ theme_id: null, name: '', tokens: { ...props.themes[0].tokens } });

function create(themeId: number | null, base: ThemeTokens): void {
    editing.value = null;
    form.clearErrors();
    form.theme_id = themeId;
    form.name = '';
    form.tokens = { ...base };
    open.value = true;
}

function edit(preset: Preset, themeId: number | null): void {
    editing.value = preset;
    form.clearErrors();
    form.theme_id = themeId;
    form.name = preset.name;
    form.tokens = { ...preset.tokens };
    open.value = true;
}

function submit(): void {
    const options = { preserveScroll: true, onSuccess: () => (open.value = false) };
    editing.value ? form.put(route('admin.themes.presets.update', editing.value.id), options) : form.post(route('admin.themes.presets.store'), options);
}

async function destroy(preset: Preset): Promise<void> {
    if (await confirm({ title: `Delete “${preset.name}”?`, message: 'Websites already using these colours keep them — presets are only starting points.', confirmLabel: 'Delete palette', tone: 'danger' })) {
        router.delete(route('admin.themes.presets.destroy', preset.id), { preserveScroll: true });
    }
}

const themeOptions = computed(() => props.themes.map((theme) => ({ value: theme.id, label: theme.name })));
</script>

<template>
    <AdminLayout title="Website Theme Library" :breadcrumbs="[{ label: 'Website Theme Library' }]">
        <PageHeader title="Website Theme Library" description="Four complete themes share one content model, so any agency can switch between them without losing a thing. Colour palettes are reusable starting points for branding." />

        <ul class="grid gap-6 xl:grid-cols-2">
            <li v-for="theme in themes" :key="theme.id" class="card overflow-hidden">
                <div class="relative aspect-[16/9] overflow-hidden" :style="{ background: theme.tokens.primary }">
                    <img v-if="theme.preview.desktop" :src="theme.preview.desktop" :alt="`${theme.name} desktop preview`" loading="lazy" class="size-full object-cover object-top" />
                    <div v-if="theme.preview.mobile" class="absolute bottom-0 right-6 w-[18%] translate-y-[12%] overflow-hidden rounded-t-[14px] border-[5px] border-b-0 border-ink bg-ink shadow-pop">
                        <img :src="theme.preview.mobile" :alt="`${theme.name} mobile preview`" loading="lazy" class="aspect-[9/16] w-full object-cover object-top" />
                    </div>
                    <div class="absolute left-4 top-4 flex gap-2">
                        <Badge v-if="!theme.is_active" tone="dark"><EyeOff class="size-3" /> Hidden from new websites</Badge>
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold tracking-tight text-ink">{{ theme.name }}</h2>
                            <p class="text-[13px] font-medium text-brand-600">{{ theme.style }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button v-if="theme.demo" variant="secondary" size="sm" :href="theme.demo" external target="_blank" rel="noopener">Live example <ArrowUpRight class="size-3.5" /></Button>
                            <Button v-if="canManage" variant="ghost" size="sm" @click="router.patch(route('admin.themes.toggle', theme.id), {}, { preserveScroll: true })">{{ theme.is_active ? 'Hide' : 'Make available' }}</Button>
                        </div>
                    </div>
                    <p class="mt-3 text-[13.5px] leading-relaxed text-body">{{ theme.description }}</p>
                    <p v-if="theme.ideal_for" class="mt-2 text-[13px] text-muted"><span class="font-medium text-ink">Ideal for:</span> {{ theme.ideal_for }}</p>

                    <dl class="mt-4 grid grid-cols-2 gap-x-6 gap-y-3 border-t border-line pt-4 text-[13px] sm:grid-cols-4">
                        <div><dt class="text-xs text-muted">Websites</dt><dd class="mt-0.5 font-semibold text-ink">{{ theme.websites }} <span class="font-normal text-muted">({{ theme.websites_published }} live)</span></dd></div>
                        <div><dt class="text-xs text-muted">Heading font</dt><dd class="mt-0.5 truncate font-medium text-ink">{{ theme.fonts.display.replace(' Variable', '') }}</dd></div>
                        <div><dt class="text-xs text-muted">Body font</dt><dd class="mt-0.5 truncate font-medium text-ink">{{ theme.fonts.body.replace(' Variable', '') }}</dd></div>
                        <div v-for="(value, key) in theme.features ?? {}" v-show="key === 'motion' || (key === 'three' && value !== 'none')" :key="key">
                            <dt class="text-xs text-muted">{{ FEATURE_LABELS[key] ?? key }}</dt><dd class="mt-0.5 truncate font-medium capitalize text-ink">{{ value }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="eyebrow">Palettes</h3>
                            <Button v-if="canManage" variant="ghost" size="xs" @click="create(theme.id, theme.tokens)"><Plus class="size-3.5" /> New palette</Button>
                        </div>
                        <ul class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            <li v-for="preset in theme.presets" :key="preset.id" class="group relative rounded-lg border border-line p-2">
                                <span class="flex h-8 overflow-hidden rounded-md ring-1 ring-inset ring-ink/10" aria-hidden="true">
                                    <span class="flex-[2]" :style="{ background: preset.tokens.primary }" /><span class="flex-1" :style="{ background: preset.tokens.accent }" />
                                    <span class="flex-1" :style="{ background: preset.tokens.secondary }" /><span class="flex-1" :style="{ background: preset.tokens.background }" />
                                </span>
                                <span class="mt-1.5 block truncate text-xs font-medium text-ink">{{ preset.name }}</span>
                                <span v-if="canManage && !preset.is_system" class="absolute right-1 top-1 hidden gap-0.5 rounded-md bg-surface p-0.5 shadow-pop group-focus-within:flex group-hover:flex">
                                    <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink" :aria-label="`Edit ${preset.name}`" @click="edit(preset, theme.id)"><Pencil class="size-3" /></button>
                                    <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-danger-soft hover:text-danger" :aria-label="`Delete ${preset.name}`" @click="destroy(preset)"><Trash2 class="size-3" /></button>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </li>
        </ul>

        <Card class="mt-6" title="Brand palettes for any theme" description="Offered in the wizard and Branding Manager regardless of the selected theme.">
            <template #actions><Button v-if="canManage" variant="secondary" size="sm" @click="create(null, themes[0].tokens)"><Plus class="size-4" /> New palette</Button></template>
            <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                <li v-for="preset in universalPresets" :key="preset.id" class="group relative rounded-lg border border-line p-2.5">
                    <span class="flex h-10 overflow-hidden rounded-md ring-1 ring-inset ring-ink/10" aria-hidden="true">
                        <span class="flex-[2]" :style="{ background: preset.tokens.primary }" /><span class="flex-1" :style="{ background: preset.tokens.accent }" />
                        <span class="flex-1" :style="{ background: preset.tokens.secondary }" /><span class="flex-1" :style="{ background: preset.tokens.background }" />
                    </span>
                    <span class="mt-2 flex items-center gap-1.5 truncate text-xs font-medium text-ink">{{ preset.name }} <Check v-if="preset.is_system" class="size-3 text-faint" aria-label="Built-in" /></span>
                    <span v-if="canManage && !preset.is_system" class="absolute right-1 top-1 hidden gap-0.5 rounded-md bg-surface p-0.5 shadow-pop group-focus-within:flex group-hover:flex">
                        <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink" :aria-label="`Edit ${preset.name}`" @click="edit(preset, null)"><Pencil class="size-3" /></button>
                        <button type="button" class="inline-grid size-6 place-items-center rounded text-muted hover:bg-danger-soft hover:text-danger" :aria-label="`Delete ${preset.name}`" @click="destroy(preset)"><Trash2 class="size-3" /></button>
                    </span>
                </li>
            </ul>
        </Card>

        <Modal v-model:open="open" :title="editing ? 'Edit palette' : 'New palette'" description="A named set of the eight brand colours." size="lg">
            <form id="preset-form" class="space-y-5" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <Field label="Name" required :error="form.errors.name" v-slot="field"><Input v-model="form.name" v-bind="field" placeholder="e.g. Coral Reef" maxlength="60" /></Field>
                    <Field label="Available for" :error="form.errors.theme_id" v-slot="field">
                        <Select v-model="form.theme_id" v-bind="field" :options="themeOptions" placeholder="Every theme" :disabled="editing !== null" />
                    </Field>
                </div>
                <PaletteEditor v-model="form.tokens" :labels="tokenLabels" />
            </form>
            <template #footer>
                <Button variant="secondary" @click="open = false">Cancel</Button>
                <Button type="submit" form="preset-form" variant="primary" :loading="form.processing">{{ editing ? 'Save palette' : 'Create palette' }}</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
