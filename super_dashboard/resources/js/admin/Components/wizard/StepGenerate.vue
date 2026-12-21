<script setup lang="ts">
import { CircleAlert, CircleCheck, Globe, LoaderCircle, MapPin, Package, Palette, Sparkles } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import Switch from '@/Components/ui/Switch.vue';
import { usePermissions } from '@/composables/usePermissions';
import { useWizard } from '@/composables/useWizard';
import { http } from '@/lib/http';
import { route } from '@/lib/route';
import { debounce } from '@/lib/utils';

defineProps<{ generating: boolean }>();
const emit = defineEmits<{ generate: []; goto: [step: number] }>();

const { payload, props, theme, selectedDestinations, effectivePackages, errors } = useWizard();
const { can } = usePermissions();

interface SlugCheck { slug: string; host: string; available: boolean; reserved: boolean }

const address = ref<SlugCheck | null>(null);
const checking = ref(false);

const check = debounce(async () => {
    checking.value = true;
    try {
        address.value = await http.get<SlugCheck>(route('admin.wizard.check-slug', { value: payload.slug || payload.name }));
    } catch {
        address.value = null;
    } finally {
        checking.value = false;
    }
}, 350);

watch(() => [payload.slug, payload.name], check, { immediate: true });

function onSlugInput(event: Event): void {
    payload.slug = (event.target as HTMLInputElement).value.toLowerCase().replace(/[^a-z0-9-]+/g, '-').replace(/^-+/, '').slice(0, 40);
}

/** Server-side validation messages mapped back to the step that fixes them. */
const STEP_OF: Record<string, number> = { name: 1, tagline: 1, short_description: 1, about: 1, email: 1, phone: 1, whatsapp: 1, address: 1, social_links: 1, business_hours: 1, destination_ids: 2, theme_id: 3, tokens: 4, packages: 5, slug: 7 };
const problems = computed(() => Object.entries(errors.value).map(([key, messages]) => ({ message: messages[0], step: STEP_OF[key.split('.')[0]] ?? 1 })));

const ready = computed(() => payload.name.trim().length >= 2 && payload.destination_ids.length > 0 && payload.theme_id !== null);
const paletteKeys = ['primary', 'secondary', 'accent', 'button', 'header', 'footer'] as const;
</script>

<template>
    <div class="mx-auto max-w-3xl space-y-7">
        <header class="text-center">
            <h2 class="text-2xl font-semibold tracking-tight text-ink">Ready to generate</h2>
            <p class="mx-auto mt-1.5 max-w-xl text-[13.5px] text-muted">One click creates the agency, reserves its web address, applies the brand and theme, assigns packages, and builds every page with navigation and SEO defaults.</p>
        </header>

        <ul v-if="problems.length" class="space-y-2" role="alert">
            <li v-for="problem in problems" :key="problem.message" class="flex items-center gap-2.5 rounded-lg border border-danger/25 bg-danger-soft px-3.5 py-2.5 text-[13px] text-body">
                <CircleAlert class="size-4 shrink-0 text-danger" aria-hidden="true" />
                <span class="min-w-0 flex-1">{{ problem.message }}</span>
                <button type="button" class="shrink-0 font-medium text-danger underline-offset-2 hover:underline" @click="emit('goto', problem.step)">Fix in step {{ problem.step }}</button>
            </li>
        </ul>

        <dl class="grid gap-3 sm:grid-cols-2">
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-medium text-muted"><Globe class="size-3.5" /> Agency</dt>
                <dd class="mt-1.5 text-[15px] font-semibold text-ink">{{ payload.name || '— name missing —' }}</dd>
                <dd v-if="payload.tagline" class="mt-0.5 line-clamp-1 text-[13px] text-muted">{{ payload.tagline }}</dd>
                <button type="button" class="mt-2 text-xs font-medium text-brand-600 hover:underline" @click="emit('goto', 1)">Edit details</button>
            </div>
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-medium text-muted"><MapPin class="size-3.5" /> Destinations</dt>
                <dd class="mt-1.5 text-[15px] font-semibold text-ink">{{ selectedDestinations.map((d) => d.name).join(', ') || '— none selected —' }}</dd>
                <button type="button" class="mt-2 text-xs font-medium text-brand-600 hover:underline" @click="emit('goto', 2)">Change destinations</button>
            </div>
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-medium text-muted"><Palette class="size-3.5" /> Theme &amp; colours</dt>
                <dd class="mt-1.5 flex items-center gap-3">
                    <span class="text-[15px] font-semibold text-ink">{{ theme?.name }}</span>
                    <span class="flex -space-x-1" aria-hidden="true"><span v-for="key in paletteKeys" :key="key" class="size-4 rounded-full ring-2 ring-surface" :style="{ background: payload.tokens[key], boxShadow: 'inset 0 0 0 1px rgb(0 0 0 / 0.1)' }" /></span>
                </dd>
                <button type="button" class="mt-2 text-xs font-medium text-brand-600 hover:underline" @click="emit('goto', 3)">Change theme</button>
            </div>
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-medium text-muted"><Package class="size-3.5" /> Packages</dt>
                <dd class="mt-1.5 text-[15px] font-semibold text-ink">{{ effectivePackages.length }} {{ effectivePackages.length === 1 ? 'package' : 'packages' }}</dd>
                <dd class="mt-0.5 text-[13px] text-muted">{{ payload.packages === null ? 'Suggested automatically' : 'Custom selection' }} · {{ effectivePackages.filter((row) => row.featured).length }} featured · {{ effectivePackages.filter((row) => row.price !== null).length }} price overrides</dd>
                <button type="button" class="mt-2 text-xs font-medium text-brand-600 hover:underline" @click="emit('goto', 5)">Manage packages</button>
            </div>
        </dl>

        <section class="card p-5">
            <label for="wizard-slug" class="label">Website address</label>
            <div class="flex items-stretch">
                <span class="inline-flex items-center rounded-l-md border border-r-0 border-line-strong bg-sunken px-3 font-mono text-[13px] text-muted">https://</span>
                <input id="wizard-slug" :value="payload.slug" class="control rounded-none font-mono text-[13px]" :placeholder="address?.slug ?? 'your-agency'" maxlength="40" spellcheck="false" autocomplete="off"
                       aria-describedby="wizard-slug-status" :aria-invalid="errors.slug ? 'true' : undefined" @input="onSlugInput" />
                <span class="inline-flex items-center rounded-r-md border border-l-0 border-line-strong bg-sunken px-3 font-mono text-[13px] text-muted">.{{ props.baseDomain }}</span>
            </div>
            <p id="wizard-slug-status" class="mt-2 flex items-center gap-2 text-[13px]" aria-live="polite">
                <LoaderCircle v-if="checking" class="size-4 animate-spin text-muted" />
                <template v-else-if="address">
                    <CircleCheck class="size-4 shrink-0 text-success" aria-hidden="true" />
                    <span class="text-body">
                        Will be created at <span class="font-mono font-medium text-ink">{{ address.host }}</span>
                        <span v-if="!address.available" class="text-muted"> — {{ address.reserved ? 'that name is reserved' : 'your first choice is taken' }}, so the next free address is used.</span>
                    </span>
                </template>
            </p>
            <p class="mt-1 text-xs text-muted">Leave empty to derive the address from the agency name. A custom domain can be connected afterwards in the Domain Manager.</p>
        </section>

        <section class="card divide-y divide-line">
            <div class="p-5">
                <Switch v-model="payload.publish" :disabled="!can('agencies.publish')" label="Publish immediately"
                        :description="can('agencies.publish') ? 'Final confirmation: the website goes live at its address as soon as it is generated. Switch off to create it as a private draft with a preview link.' : 'You do not have permission to publish. The website will be created as a draft for review.'" />
            </div>
            <div class="p-5">
                <Switch v-model="payload.is_demo" label="Demo website (hide from search engines)" description="Keeps the whole site noindex. Switch off for a real agency that should appear in search results." />
            </div>
        </section>

        <div class="text-center">
            <button type="button" :disabled="!ready || generating"
                    class="group relative inline-flex h-14 w-full max-w-md items-center justify-center gap-3 overflow-hidden rounded-xl bg-ink px-8 text-[15px] font-semibold uppercase tracking-[0.14em] text-white shadow-[0_18px_40px_-16px_rgb(20_23_28/0.7)] transition hover:bg-[#232830] active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('generate')">
                <span class="absolute inset-x-0 bottom-0 h-0.5 bg-gradient-to-r from-brand-300 via-brand-500 to-brand-300" aria-hidden="true" />
                <LoaderCircle v-if="generating" class="size-5 animate-spin" />
                <Sparkles v-else class="size-5 text-brand-300 transition group-hover:rotate-12" />
                {{ generating ? 'Generating website…' : 'Generate my website' }}
            </button>
            <p v-if="!ready" class="mt-3 text-[13px] text-muted">Add an agency name, a destination and a theme to continue.</p>
        </div>
    </div>
</template>
