import { computed, inject, provide, reactive, ref, watch, type InjectionKey } from 'vue';
import type { WizardPackageRow, WizardProps } from '@/Components/wizard/types';
import { http } from '@/lib/http';
import { route } from '@/lib/route';
import { debounce } from '@/lib/utils';
import type { ThemeTokens } from '@/types';

export const POPULAR_COUNT = 6;

/**
 * State for the Create Website wizard.
 *  - every change is autosaved to the server-side draft (debounced)
 *  - colour changes are pushed straight into the live preview (no reload)
 *  - anything that changes the generated structure reloads the preview after the save completes
 */
function createWizard(props: WizardProps) {
    // JSON clone: props are reactive proxies, which structuredClone() cannot copy.
    const payload = reactive(JSON.parse(JSON.stringify(props.draft.payload)) as WizardProps['draft']['payload']);
    const step = ref(Math.min(Math.max(props.draft.step, 1), 7));
    const saveState = ref<'idle' | 'saving' | 'saved' | 'error'>('idle');
    const previewKey = ref(0);          // bump → preview iframe reloads
    const errors = ref<Record<string, string[]>>({});

    let reloadAfterSave = false;
    let inFlight: Promise<void> | null = null;
    let dirtyWhileSaving = false;

    async function persist(): Promise<void> {
        if (inFlight) {
            dirtyWhileSaving = true;
            return inFlight;
        }

        saveState.value = 'saving';
        inFlight = http
            .put(route('admin.wizard.update', props.draft.id), { step: step.value, payload })
            .then(() => {
                saveState.value = 'saved';
                if (reloadAfterSave) {
                    reloadAfterSave = false;
                    previewKey.value++;
                }
            })
            .catch(() => {
                saveState.value = 'error';
            })
            .finally(() => {
                inFlight = null;
                if (dirtyWhileSaving) {
                    dirtyWhileSaving = false;
                    void persist();
                }
            });

        return inFlight;
    }

    const persistSoon = debounce(() => void persist(), 600);

    // Colours: instant in the preview via postMessage, saved quietly.
    watch(() => ({ ...payload.tokens }), persistSoon, { deep: true });

    // Everything else changes what gets generated → save, then reload the preview.
    watch(
        () => {
            const { tokens, publish, is_demo, slug, ...structural } = payload;
            return JSON.stringify(structural);
        },
        () => {
            reloadAfterSave = true;
            persistSoon();
        },
    );

    watch(() => [payload.publish, payload.is_demo, payload.slug, step.value], persistSoon);

    /** Save immediately (used before generating and when leaving a step). */
    async function flush(): Promise<void> {
        await persist();
        if (dirtyWhileSaving || inFlight) await inFlight;
    }

    const theme = computed(() => props.themes.find((item) => item.id === payload.theme_id) ?? props.themes[0]);
    const selectedDestinations = computed(() =>
        payload.destination_ids.map((id) => props.destinations.find((item) => item.id === id)).filter((item): item is NonNullable<typeof item> => Boolean(item)),
    );

    /** The automatic selection the server would make: every package of the chosen destinations. */
    const suggestedPackages = computed<WizardPackageRow[]>(() =>
        props.packages
            .filter((item) => payload.destination_ids.includes(item.destination_id))
            .map((item, index) => ({ id: item.id, featured: item.is_featured, price: null, collections: index < POPULAR_COUNT ? ['popular'] : [] })),
    );

    const effectivePackages = computed(() => payload.packages ?? suggestedPackages.value);

    function applyTokens(tokens: ThemeTokens): void {
        Object.assign(payload.tokens, tokens);
    }

    function selectTheme(id: number): void {
        const next = props.themes.find((item) => item.id === id);
        if (!next || payload.theme_id === id) return;

        // Keep a custom palette; swap palettes only when the current one is still the old theme's default.
        const previous = theme.value;
        const untouched = previous && JSON.stringify(previous.tokens) === JSON.stringify(payload.tokens);
        payload.theme_id = id;
        if (untouched) applyTokens(next.tokens);
    }

    /** Steps the user can already open, based on what has been filled in. */
    const completed = computed(() => ({
        1: payload.name.trim().length >= 2,
        2: payload.destination_ids.length > 0,
        3: payload.theme_id !== null,
        4: true,
        5: effectivePackages.value.length > 0,
        6: true,
        7: false,
    }));

    return {
        props, payload, step, saveState, previewKey, errors, flush, theme, selectedDestinations,
        suggestedPackages, effectivePackages, applyTokens, selectTheme, completed,
    };
}

export type Wizard = ReturnType<typeof createWizard>;

const KEY: InjectionKey<Wizard> = Symbol('wizard');

export function provideWizard(props: WizardProps): Wizard {
    const wizard = createWizard(props);
    provide(KEY, wizard);
    return wizard;
}

export function useWizard(): Wizard {
    const wizard = inject(KEY);
    if (!wizard) throw new Error('useWizard() must be used inside the Create Website wizard.');
    return wizard;
}
