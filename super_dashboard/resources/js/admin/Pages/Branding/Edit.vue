<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { Check, Monitor, Smartphone, Tablet } from '@lucide/vue';
import { computed, ref } from 'vue';
import PaletteEditor from '@/Components/branding/PaletteEditor.vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import ImageField from '@/Components/media/ImageField.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Modal from '@/Components/ui/Modal.vue';
import Select from '@/Components/ui/Select.vue';
import Switch from '@/Components/ui/Switch.vue';
import SitePreviewFrame, { type PreviewDevice } from '@/Components/wizard/SitePreviewFrame.vue';
import type { WizardPreset, WizardTheme } from '@/Components/wizard/types';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { MediaSummary, ThemeTokens } from '@/types';

interface ThemeOption extends WizardTheme { features: Record<string, string> | null }

const props = defineProps<{
    agency: AgencySummary;
    branding: {
        theme_id: number; tokens: ThemeTokens; logo_media_id: number | null; logo_light_media_id: number | null; favicon_media_id: number | null;
        header_style: string; footer_style: string; font_display: string | null; font_body: string | null; show_globe: boolean;
    };
    media: { logo: MediaSummary | null; logo_light: MediaSummary | null; favicon: MediaSummary | null };
    themes: ThemeOption[];
    universalPresets: WizardPreset[];
    tokenLabels: Record<keyof ThemeTokens, string>;
    fonts: Array<{ value: string; label: string; use: string; stack: string }>;
    headerStyles: Record<string, string>;
    footerStyles: Record<string, string>;
}>();

const form = useForm({
    tokens: { ...props.branding.tokens },
    logo_media_id: props.branding.logo_media_id,
    logo_light_media_id: props.branding.logo_light_media_id,
    favicon_media_id: props.branding.favicon_media_id,
    header_style: props.branding.header_style,
    footer_style: props.branding.footer_style,
    font_display: props.branding.font_display,
    font_body: props.branding.font_body,
    show_globe: props.branding.show_globe,
});

const device = ref<PreviewDevice>('desktop');
const previewKey = ref(0);
const theme = computed(() => props.themes.find((item) => item.id === props.branding.theme_id) ?? props.themes[0]);

function save(): void {
    form.put(route('admin.agencies.branding.update', props.agency.id), {
        preserveScroll: true,
        onSuccess: () => previewKey.value++,
    });
}

// --- Theme switching ---------------------------------------------------------------------------
const switchTo = ref<ThemeOption | null>(null);
const palette = ref<'keep' | 'theme'>('keep');
const switching = ref(false);
const switchOpen = computed({ get: () => switchTo.value !== null, set: (open) => !open && (switchTo.value = null) });

function confirmSwitch(): void {
    if (!switchTo.value) return;
    switching.value = true;
    router.put(route('admin.agencies.branding.theme', props.agency.id), { theme_id: switchTo.value.id, palette: palette.value }, {
        preserveScroll: true,
        onSuccess: () => {
            switchTo.value = null;
            // Reload the page data so the form starts from the saved palette of the new theme.
            form.defaults({ ...form.data(), tokens: { ...props.branding.tokens } }).reset();
            previewKey.value++;
        },
        onFinish: () => (switching.value = false),
    });
}

const devices: Array<{ id: PreviewDevice; label: string; icon: typeof Monitor }> = [
    { id: 'desktop', label: 'Desktop', icon: Monitor }, { id: 'tablet', label: 'Tablet', icon: Tablet }, { id: 'mobile', label: 'Mobile', icon: Smartphone },
];
const fontOptions = (role: 'display' | 'body') => props.fonts.filter((font) => font.use === role || font.use === 'both' || role === 'display').map((font) => ({ value: font.value, label: font.label }));
</script>

<template>
    <AdminLayout :title="`Branding · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'Branding' }]">
        <AgencyHeader :agency="agency" current="branding" tool="branding" />

        <div class="grid gap-6 xl:grid-cols-[minmax(0,34rem)_minmax(0,1fr)]">
            <form class="space-y-6" @submit.prevent="save">
                <Card title="Logo &amp; favicon" description="Changes apply to this agency only.">
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-[1.3fr_1.3fr_0.8fr]">
                        <Field label="Logo" :error="form.errors.logo_media_id" hint="Shown on light surfaces.">
                            <ImageField v-model="form.logo_media_id" :preview="media.logo" :agency-id="agency.id" aspect="logo" upload-folder="branding" empty-label="Upload logo" />
                        </Field>
                        <Field label="Light logo" :error="form.errors.logo_light_media_id" hint="For dark header / footer.">
                            <ImageField v-model="form.logo_light_media_id" :preview="media.logo_light" :agency-id="agency.id" aspect="logo" upload-folder="branding" empty-label="Upload light logo" class="bg-ink/90" />
                        </Field>
                        <Field label="Favicon" :error="form.errors.favicon_media_id" hint="Square.">
                            <ImageField v-model="form.favicon_media_id" :preview="media.favicon" :agency-id="agency.id" aspect="square" upload-folder="branding" empty-label="Icon" class="max-w-[7.5rem]" />
                        </Field>
                    </div>
                </Card>

                <Card title="Colours" description="Pick a palette or fine-tune each colour. The preview updates instantly; nothing is live until you save.">
                    <PaletteEditor v-model="form.tokens" :labels="tokenLabels" :theme-name="theme.name" :theme-defaults="theme.tokens" :theme-presets="theme.presets" :universal-presets="universalPresets" />
                    <p v-if="form.errors.tokens" class="mt-3 text-xs font-medium text-danger">{{ form.errors.tokens }}</p>
                </Card>

                <Card title="Typography &amp; layout">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <Field label="Heading font" :error="form.errors.font_display" :hint="`Theme default: ${theme.fonts.display.replace(' Variable', '')}`" v-slot="field">
                            <Select v-model="form.font_display" v-bind="field" :options="fontOptions('display')" placeholder="Use theme default" />
                        </Field>
                        <Field label="Body font" :error="form.errors.font_body" :hint="`Theme default: ${theme.fonts.body.replace(' Variable', '')}`" v-slot="field">
                            <Select v-model="form.font_body" v-bind="field" :options="fontOptions('body')" placeholder="Use theme default" />
                        </Field>
                        <Field label="Header style" :error="form.errors.header_style" v-slot="field">
                            <Select v-model="form.header_style" v-bind="field" :options="Object.entries(headerStyles).map(([value, label]) => ({ value, label }))" />
                        </Field>
                        <Field label="Footer style" :error="form.errors.footer_style" v-slot="field">
                            <Select v-model="form.footer_style" v-bind="field" :options="Object.entries(footerStyles).map(([value, label]) => ({ value, label }))" />
                        </Field>
                    </div>
                    <div v-if="theme.features?.three === 'globe'" class="mt-5 border-t border-line pt-5">
                        <Switch v-model="form.show_globe" label="Interactive 3D destination globe" description="Shown on capable devices only; visitors with reduced-motion settings always get the static destination list." />
                    </div>
                </Card>

                <div class="sticky bottom-4 z-10 flex items-center justify-between gap-3 rounded-xl border border-line bg-surface/95 px-4 py-3 shadow-pop backdrop-blur">
                    <p class="text-[13px] text-muted">{{ form.isDirty ? 'You have unsaved changes.' : form.recentlySuccessful ? 'Saved.' : 'No changes.' }}</p>
                    <div class="flex gap-2">
                        <Button variant="secondary" :disabled="!form.isDirty || form.processing" @click="form.reset()">Revert</Button>
                        <Button type="submit" variant="primary" :loading="form.processing" :disabled="!form.isDirty">Save branding</Button>
                    </div>
                </div>

                <Card title="Theme" description="Switching the theme changes the layout only. Business information, pages, packages, leads and quotations are never touched.">
                    <ul class="grid gap-3 sm:grid-cols-2">
                        <li v-for="item in themes" :key="item.id">
                            <div class="flex h-full flex-col overflow-hidden rounded-xl border transition" :class="item.id === branding.theme_id ? 'border-ink ring-1 ring-ink' : 'border-line'">
                                <div class="relative aspect-[16/9]" :style="{ background: item.tokens.primary }">
                                    <img v-if="item.preview.desktop" :src="item.preview.desktop" :alt="`${item.name} preview`" loading="lazy" class="size-full object-cover object-top" />
                                    <span v-if="item.id === branding.theme_id" class="absolute left-2.5 top-2.5 inline-flex items-center gap-1 rounded-full bg-ink px-2 py-0.5 text-[11px] font-semibold text-white"><Check class="size-3" :stroke-width="3" /> Current</span>
                                </div>
                                <div class="flex flex-1 flex-col p-3.5">
                                    <p class="text-[14px] font-semibold text-ink">{{ item.name }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ item.style }}</p>
                                    <Button class="mt-3" size="sm" :variant="item.id === branding.theme_id ? 'ghost' : 'secondary'" :disabled="item.id === branding.theme_id" block @click="switchTo = item; palette = 'keep'">
                                        {{ item.id === branding.theme_id ? 'In use' : `Switch to ${item.name}` }}
                                    </Button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </Card>
            </form>

            <!-- Live preview -->
            <aside class="xl:sticky xl:top-20 xl:h-[calc(100dvh-7rem)]" aria-label="Live preview">
                <div class="card flex h-[70vh] flex-col overflow-hidden xl:h-full">
                    <div class="flex shrink-0 items-center gap-2 border-b border-line px-4 py-2">
                        <span class="text-xs font-medium text-muted">Live preview <span v-if="form.isDirty" class="ml-1 rounded-full bg-brand-50 px-1.5 py-px text-[10.5px] font-semibold text-brand-700">unsaved colours</span></span>
                        <div class="ml-auto inline-flex rounded-md bg-sunken p-0.5" role="group" aria-label="Preview device">
                            <button v-for="option in devices" :key="option.id" type="button" class="inline-flex items-center gap-1.5 rounded-[5px] px-2.5 py-1 text-xs font-medium transition"
                                    :class="device === option.id ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="device === option.id" :aria-label="option.label" @click="device = option.id">
                                <component :is="option.icon" class="size-3.5" />
                            </button>
                        </div>
                    </div>
                    <div class="min-h-0 flex-1 bg-sunken" :class="device !== 'desktop' && 'p-5'">
                        <SitePreviewFrame :src="agency.preview_url" :device="device" :tokens="form.tokens" :reload-key="previewKey" />
                    </div>
                </div>
            </aside>
        </div>

        <Modal v-model:open="switchOpen" :title="`Switch to ${switchTo?.name ?? ''}?`" description="The layout changes; your content does not." size="md">
            <div v-if="switchTo" class="space-y-5">
                <ul class="space-y-2 text-[13.5px] text-body">
                    <li class="flex gap-2.5"><Check class="mt-0.5 size-4 shrink-0 text-success" /> Agency details, pages, sections and navigation stay as they are.</li>
                    <li class="flex gap-2.5"><Check class="mt-0.5 size-4 shrink-0 text-success" /> Assigned packages, price overrides, leads and quotations are untouched.</li>
                    <li class="flex gap-2.5"><Check class="mt-0.5 size-4 shrink-0 text-success" /> You can switch back at any time.</li>
                </ul>
                <fieldset>
                    <legend class="label">Colours</legend>
                    <div class="grid gap-2.5">
                        <label v-for="option in ([['keep', 'Keep this agency’s current colours', agency.tokens], ['theme', `Use ${switchTo.name}’s signature palette`, switchTo.tokens]] as const)" :key="option[0]"
                               class="flex cursor-pointer items-center gap-3 rounded-lg border p-3 transition" :class="palette === option[0] ? 'border-ink ring-1 ring-ink' : 'border-line hover:border-line-strong'">
                            <input v-model="palette" type="radio" name="palette" :value="option[0]" class="size-4 accent-[var(--color-ink)]" />
                            <span class="min-w-0 flex-1 text-[13.5px] font-medium text-ink">{{ option[1] }}</span>
                            <span class="flex shrink-0 -space-x-1" aria-hidden="true"><span v-for="key in ['primary', 'accent', 'secondary']" :key="key" class="size-4 rounded-full ring-2 ring-surface" :style="{ background: option[2][key] }" /></span>
                        </label>
                    </div>
                </fieldset>
            </div>
            <template #footer>
                <Button variant="secondary" @click="switchTo = null">Cancel</Button>
                <Button variant="primary" :loading="switching" @click="confirmSwitch">Switch theme</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
