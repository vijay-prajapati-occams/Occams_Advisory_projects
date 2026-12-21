<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Check, CloudAlert, CloudCheck, ExternalLink, Eye, LoaderCircle, Monitor, Smartphone, Tablet, Trash2 } from '@lucide/vue';
import { computed, nextTick, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Modal from '@/Components/ui/Modal.vue';
import SitePreviewFrame, { type PreviewDevice } from '@/Components/wizard/SitePreviewFrame.vue';
import StepAgency from '@/Components/wizard/StepAgency.vue';
import StepColors from '@/Components/wizard/StepColors.vue';
import StepDestinations from '@/Components/wizard/StepDestinations.vue';
import StepGenerate from '@/Components/wizard/StepGenerate.vue';
import StepPackages from '@/Components/wizard/StepPackages.vue';
import StepTheme from '@/Components/wizard/StepTheme.vue';
import type { WizardProps } from '@/Components/wizard/types';
import { useConfirm } from '@/composables/useConfirm';
import { provideWizard } from '@/composables/useWizard';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';

const props = defineProps<WizardProps>();

const wizard = provideWizard(props);
const { payload, step, saveState, previewKey, completed, errors } = wizard;
const confirm = useConfirm();

const STEPS = [
    { id: 1, label: 'Agency', title: 'Agency information' },
    { id: 2, label: 'Destination', title: 'Primary destination' },
    { id: 3, label: 'Theme', title: 'Select theme' },
    { id: 4, label: 'Colours', title: 'Customise colours' },
    { id: 5, label: 'Packages', title: 'Package assignment' },
    { id: 6, label: 'Preview', title: 'Live preview' },
    { id: 7, label: 'Generate', title: 'Generate website' },
];

const device = ref<PreviewDevice>('desktop');
const previewPage = ref('');
const previewModal = ref(false);
const generating = ref(false);
const panel = ref<HTMLElement>();

const PREVIEW_PAGES = [
    { path: '', label: 'Home' },
    { path: 'packages', label: 'Packages' },
    { path: 'about', label: 'About' },
    { path: 'contact', label: 'Contact' },
];

const previewSrc = computed(() => `${props.previewUrl}${previewPage.value ? `/${previewPage.value}` : ''}`);
const canContinue = computed(() => completed.value[step.value as keyof typeof completed.value] || step.value >= 6);
/** The side-by-side preview is shown while editing; step 6 is the preview itself, step 7 is the summary. */
const showSidePreview = computed(() => step.value <= 5);

function go(target: number): void {
    step.value = Math.min(Math.max(target, 1), 7);
    nextTick(() => {
        panel.value?.scrollTo({ top: 0 });
        panel.value?.querySelector<HTMLElement>('h2')?.focus?.();
    });
}

// A step is reachable once every step before it is complete.
function reachable(target: number): boolean {
    for (let i = 1; i < target; i++) {
        if (!completed.value[i as keyof typeof completed.value] && i < 6) return false;
    }
    return true;
}

watch(step, () => (errors.value = step.value === 7 ? errors.value : errors.value));

async function generate(): Promise<void> {
    generating.value = true;
    errors.value = {};
    await wizard.flush();

    router.post(route('admin.wizard.generate', props.draft.id), {}, {
        preserveScroll: true,
        onError: (bag) => {
            // Inertia flattens validation errors to { field: message }.
            errors.value = Object.fromEntries(Object.entries(bag).map(([key, message]) => [key, [String(message)]]));
        },
        onFinish: () => (generating.value = false),
    });
}

async function discard(): Promise<void> {
    const ok = await confirm({ title: 'Discard this draft?', message: 'Everything entered in the wizard will be removed. No website has been created yet.', confirmLabel: 'Discard draft', tone: 'danger' });
    if (ok) router.delete(route('admin.wizard.destroy', props.draft.id));
}

const devices: Array<{ id: PreviewDevice; label: string; icon: typeof Monitor }> = [
    { id: 'desktop', label: 'Desktop', icon: Monitor },
    { id: 'tablet', label: 'Tablet', icon: Tablet },
    { id: 'mobile', label: 'Mobile', icon: Smartphone },
];
</script>

<template>
    <AdminLayout title="Create Website" flush>
        <div class="flex min-h-0 flex-1 flex-col lg:h-[calc(100dvh-4rem)]">
            <!-- Wizard header: progress + save state -->
            <header class="shrink-0 border-b border-line bg-surface px-4 py-3 sm:px-6">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    <div class="min-w-0 shrink-0">
                        <p class="eyebrow">Create website · Step {{ step }} of {{ STEPS.length }}</p>
                        <h1 class="mt-0.5 truncate text-[17px] font-semibold tracking-tight text-ink">{{ STEPS[step - 1].title }}</h1>
                    </div>

                    <ol class="scroll-slim order-last flex w-full min-w-0 items-center gap-1 overflow-x-auto pb-0.5 lg:order-none lg:w-auto lg:flex-1" aria-label="Progress">
                        <li v-for="item in STEPS" :key="item.id" class="flex items-center gap-1">
                            <button type="button" :disabled="!reachable(item.id)" :aria-current="step === item.id ? 'step' : undefined"
                                    class="group flex items-center gap-2 rounded-full p-1 text-[12.5px] font-medium transition disabled:cursor-not-allowed disabled:opacity-45" :title="item.title"
                                    :class="step === item.id ? 'bg-ink pr-3 text-white' : 'text-muted hover:bg-ink/5 hover:text-ink 2xl:pr-3'" @click="go(item.id)">
                                <span class="inline-grid size-6 place-items-center rounded-full text-[11px] font-semibold transition"
                                      :class="step === item.id ? 'bg-white/15 text-white' : completed[item.id as keyof typeof completed] && item.id < step ? 'bg-success text-white' : 'bg-sunken text-muted'">
                                    <Check v-if="completed[item.id as keyof typeof completed] && item.id < step" class="size-3.5" :stroke-width="3" />
                                    <template v-else>{{ item.id }}</template>
                                </span>
                                <span class="whitespace-nowrap" :class="step !== item.id && 'hidden 2xl:inline'">{{ item.label }}</span>
                            </button>
                            <span v-if="item.id < STEPS.length" class="h-px w-3 shrink-0 bg-line-strong xl:w-5" aria-hidden="true" />
                        </li>
                    </ol>

                    <div class="ml-auto flex items-center gap-2">
                        <span class="hidden items-center gap-1.5 text-xs text-muted sm:inline-flex" role="status" aria-live="polite">
                            <template v-if="saveState === 'saving'"><LoaderCircle class="size-3.5 animate-spin" /> Saving…</template>
                            <template v-else-if="saveState === 'error'"><CloudAlert class="size-3.5 text-danger" /> <span class="text-danger">Not saved — check your connection</span></template>
                            <template v-else><CloudCheck class="size-3.5 text-success" /> Draft saved</template>
                        </span>
                        <Button variant="ghost" size="sm" @click="discard"><Trash2 class="size-4" /> <span class="hidden sm:inline">Discard</span></Button>
                    </div>
                </div>
            </header>

            <div class="flex min-h-0 flex-1 flex-col lg:flex-row">
                <!-- Step content -->
                <section v-show="step !== 6" ref="panel" class="scroll-slim min-h-0 flex-1 overflow-y-auto" :class="showSidePreview ? 'lg:max-w-[min(46rem,52%)] lg:border-r lg:border-line' : ''">
                    <div class="px-4 py-6 sm:px-8 sm:py-8" :class="step === 3 && 'lg:px-6'">
                        <StepAgency v-if="step === 1" />
                        <StepDestinations v-else-if="step === 2" />
                        <StepTheme v-else-if="step === 3" />
                        <StepColors v-else-if="step === 4" />
                        <StepPackages v-else-if="step === 5" />
                        <StepGenerate v-else-if="step === 7" :generating="generating" @generate="generate" @goto="go" />
                    </div>
                </section>

                <!-- Live preview: beside the form on large screens (steps 1–5), full width on step 6 -->
                <aside v-if="step <= 6" class="min-h-0 flex-1 flex-col bg-sunken" :class="step === 6 ? 'flex' : 'hidden lg:flex'" aria-label="Live preview">
                    <div class="flex shrink-0 flex-wrap items-center gap-2 border-b border-line bg-surface/80 px-4 py-2 backdrop-blur">
                        <span class="mr-1 inline-flex items-center gap-1.5 text-xs font-medium text-muted"><span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-success opacity-60" /><span class="relative inline-flex size-2 rounded-full bg-success" /></span> Live preview</span>
                        <div class="inline-flex rounded-md bg-sunken p-0.5" role="group" aria-label="Preview page">
                            <button v-for="page in PREVIEW_PAGES" :key="page.path" type="button" class="rounded-[5px] px-2.5 py-1 text-xs font-medium transition"
                                    :class="previewPage === page.path ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="previewPage === page.path" @click="previewPage = page.path">{{ page.label }}</button>
                        </div>
                        <div class="ml-auto inline-flex rounded-md bg-sunken p-0.5" role="group" aria-label="Preview device">
                            <button v-for="option in devices" :key="option.id" type="button" class="inline-flex items-center gap-1.5 rounded-[5px] px-2.5 py-1 text-xs font-medium transition"
                                    :class="device === option.id ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="device === option.id" :aria-label="option.label" @click="device = option.id">
                                <component :is="option.icon" class="size-3.5" /> <span class="hidden xl:inline">{{ option.label }}</span>
                            </button>
                        </div>
                        <a :href="previewSrc" target="_blank" rel="noopener" class="inline-grid size-7 place-items-center rounded-md text-muted hover:bg-ink/5 hover:text-ink" aria-label="Open preview in a new tab"><ExternalLink class="size-3.5" /></a>
                    </div>
                    <div class="min-h-[60vh] flex-1 p-3 lg:min-h-0" :class="device !== 'desktop' && 'p-6'">
                        <div class="size-full overflow-hidden" :class="device === 'desktop' && 'rounded-lg shadow-pop ring-1 ring-line'">
                            <SitePreviewFrame :src="previewSrc" :device="device" :tokens="payload.tokens" :reload-key="previewKey" />
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Footer navigation -->
            <footer class="flex shrink-0 items-center gap-3 border-t border-line bg-surface px-4 py-3 sm:px-6">
                <Button variant="secondary" :disabled="step === 1" @click="go(step - 1)"><ArrowLeft class="size-4" /> Back</Button>
                <Button v-if="showSidePreview" variant="ghost" class="lg:hidden" @click="previewModal = true"><Eye class="size-4" /> Preview</Button>
                <p v-if="!canContinue" class="ml-auto hidden text-[13px] text-muted sm:block">
                    {{ step === 1 ? 'Enter the agency name to continue.' : step === 2 ? 'Choose at least one destination.' : step === 5 ? 'Select at least one package.' : '' }}
                </p>
                <Button v-if="step < 7" variant="primary" class="ml-auto" :class="!canContinue && 'sm:ml-0'" :disabled="!canContinue" @click="go(step + 1)">
                    {{ step === 6 ? 'Looks good — continue' : 'Continue' }} <ArrowRight class="size-4" />
                </Button>
            </footer>
        </div>

        <!-- Small screens: preview in a dialog -->
        <Modal v-model:open="previewModal" title="Live preview" size="full" flush>
            <div class="h-[74dvh] bg-sunken p-3">
                <SitePreviewFrame v-if="previewModal" :src="previewSrc" device="mobile" :tokens="payload.tokens" :reload-key="previewKey" />
            </div>
        </Modal>
    </AdminLayout>
</template>
