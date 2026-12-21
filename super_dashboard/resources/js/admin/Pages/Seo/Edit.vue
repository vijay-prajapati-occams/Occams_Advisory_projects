<script setup lang="ts">
/**
 * SEO Manager for one agency website: site-wide search settings, the package indexing policy
 * (duplicate-content strategy), robots.txt additions and per-page titles / descriptions.
 */
import { useForm } from '@inertiajs/vue3';
import { ArrowUpRight, Check, CircleCheck, EyeOff, FileSearch, Info, Pencil, ShieldAlert, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import ImageField from '@/Components/media/ImageField.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { MediaSummary, Option } from '@/types';
import SnippetPreview from './Partials/SnippetPreview.vue';
import { homeTitleFallback, isIndexed, pageDescription, pageRobots, pageTitle, titleSuffix, type SeoPage, type SeoSettings, type SeoSite } from './seo';

const props = defineProps<{
    agency: AgencySummary;
    settings: SeoSettings;
    ogMedia: MediaSummary | null;
    site: SeoSite;
    packages: { total: number; customised: number };
    pages: SeoPage[];
    robotsOptions: Option<string>[];
    canEditPages: boolean;
}>();

const form = useForm<SeoSettings>({
    ...props.settings,
    seo_title: props.settings.seo_title ?? '',
    seo_title_suffix: props.settings.seo_title_suffix ?? '',
    seo_description: props.settings.seo_description ?? '',
    robots_txt_extra: props.settings.robots_txt_extra ?? '',
});

const socialImage = ref<MediaSummary | null>(props.ogMedia);

function submit(): void {
    form.put(route('admin.agencies.seo.update', props.agency.id), { preserveScroll: true });
}

const counter = (length: number, ideal: number): string => (length > ideal ? 'font-medium text-warning' : 'text-faint');
const titleLength = computed(() => (form.seo_title ?? '').length);
const descriptionLength = computed(() => (form.seo_description ?? '').length);
const suffix = computed(() => titleSuffix(form, props.site));

// --- Package indexing policy (duplicate-content strategy) ------------------------------------------

const policies = computed(() => [
    {
        value: 'customised_only' as const,
        title: 'Only packages this agency has customised',
        recommended: true,
        text: 'A package page is offered to search engines only once this agency has written its own description or search text for it. Packages that still show the shared catalogue text stay fully visible to visitors, but are marked “noindex” and left out of the sitemap.',
        result: `${props.packages.customised} of ${props.packages.total} package pages would be indexed right now.`,
    },
    {
        value: 'all' as const,
        title: 'All package pages',
        recommended: false,
        text: 'Every package page is indexable, including those showing the shared catalogue text. Choose this only when no other website sells the same packages — otherwise search engines find identical pages on several sites and may ignore, or distrust, all of them.',
        result: `All ${props.packages.total} package pages would be indexed.`,
    },
    {
        value: 'none' as const,
        title: 'No package pages',
        recommended: false,
        text: 'Package pages are never indexed. Visitors can still browse and enquire as usual; in search results the website competes with its homepage and content pages only.',
        result: 'No package pages would be indexed.',
    },
]);

// --- Snippet preview --------------------------------------------------------------------------------

const previewPageId = ref<number>((props.pages.find((page) => page.is_home) ?? props.pages[0])?.id ?? 0);
const previewPage = computed(() => props.pages.find((page) => page.id === previewPageId.value) ?? null);
const previewOptions = computed(() => props.pages.map((page) => ({ value: page.id, label: page.is_home ? 'Homepage' : page.title })));
const previewTitle = computed(() => (previewPage.value ? pageTitle(previewPage.value, form, props.site) : ''));
const previewDescription = computed(() => (previewPage.value ? pageDescription(previewPage.value, form, props.site) : ''));
const previewRobots = computed(() => (previewPage.value ? pageRobots(previewPage.value, form, props.site) : 'noindex,nofollow'));

// --- Per-page inline editing ------------------------------------------------------------------------

const editingId = ref<number | null>(null);
const pageForm = useForm({ seo_title: '' as string | null, seo_description: '' as string | null, seo_robots: null as string | null });

function edit(page: SeoPage): void {
    pageForm.defaults({ seo_title: page.seo_title ?? '', seo_description: page.seo_description ?? '', seo_robots: page.seo_robots });
    pageForm.reset();
    pageForm.clearErrors();
    editingId.value = page.id;
}

function savePage(page: SeoPage): void {
    pageForm.patch(route('admin.agencies.seo.pages.update', [props.agency.id, page.id]), { preserveScroll: true, onSuccess: () => (editingId.value = null) });
}

/** In the sitemap only when the site is indexable and the page is published, listed and indexable itself. */
const inSitemap = (page: SeoPage): boolean =>
    props.site.indexable && page.status === 'published' && page.show_in_sitemap && page.type !== 'thank_you' && isIndexed(pageRobots(page, form, props.site));

const robotsLabel = (value: string): string => props.robotsOptions.find((option) => option.value === value)?.label ?? value;
</script>

<template>
    <AdminLayout :title="`SEO · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'SEO' }]">
        <AgencyHeader :agency="agency" current="seo" tool="seo" />

        <div class="mb-4">
            <h2 class="text-lg font-semibold tracking-tight text-ink">SEO Manager</h2>
            <p class="mt-1 max-w-2xl text-[13.5px] text-muted">How this website presents itself to search engines and when its pages are shared. Changes apply to the live website as soon as they are saved.</p>
        </div>

        <!-- Can search engines see this website at all? -->
        <div v-if="site.is_demo" class="mb-5 flex items-start gap-3 rounded-lg border border-warning/30 bg-warning-soft px-4 py-3.5" role="status" data-index-state="demo">
            <ShieldAlert class="mt-0.5 size-[18px] shrink-0 text-warning" aria-hidden="true" />
            <div class="text-[13px] leading-relaxed text-body">
                <p class="font-semibold text-ink">Demo website — never indexed</p>
                <p class="mt-0.5">Every page is served with <code class="rounded bg-surface px-1 font-mono text-[12px]">noindex, nofollow</code>, robots.txt blocks all crawlers and the sitemap is empty, whatever is configured below. Switch off “Demo website” in the agency details to let search engines in.</p>
            </div>
        </div>
        <div v-else-if="!site.is_published" class="mb-5 flex items-start gap-3 rounded-lg border border-info/20 bg-info-soft px-4 py-3.5" role="status" data-index-state="unpublished">
            <Info class="mt-0.5 size-[18px] shrink-0 text-info" aria-hidden="true" />
            <div class="text-[13px] leading-relaxed text-body">
                <p class="flex flex-wrap items-center gap-2 font-semibold text-ink">Not visible to search engines yet <StatusBadge :status="agency.status" size="sm" /></p>
                <p class="mt-0.5">The website is not published, so nothing can be crawled or indexed. Everything you set here takes effect the moment it goes live.</p>
            </div>
        </div>
        <div v-else class="mb-5 flex items-start gap-3 rounded-lg border border-success/20 bg-success-soft px-4 py-3.5" role="status" data-index-state="live">
            <CircleCheck class="mt-0.5 size-[18px] shrink-0 text-success" aria-hidden="true" />
            <div class="text-[13px] leading-relaxed text-body">
                <p class="font-semibold text-ink">Live and open to search engines</p>
                <p class="mt-0.5">Pages follow the rules below. Individual pages can be excluded in the table at the bottom.</p>
            </div>
        </div>

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_24rem]">
            <form id="seo-settings" class="space-y-6" @submit.prevent="submit">
                <Card title="Search appearance" description="Defaults for the homepage and for every page that has no title or description of its own.">
                    <div class="space-y-5">
                        <Field label="Homepage title" :error="form.errors.seo_title" hint="The headline of the website in search results. Empty: the agency name and tagline are used.">
                            <template #default="f"><Input v-model="form.seo_title" v-bind="f" maxlength="120" :placeholder="homeTitleFallback(site)" /></template>
                            <template #action><span class="text-[11px] tabular-nums" :class="counter(titleLength, 60)">{{ titleLength }} / 60</span></template>
                        </Field>

                        <div class="rounded-lg border border-line p-4">
                            <Switch v-model="form.use_title_suffix" label="Add the site name to page titles" description="Helps people recognise the brand in a list of results." />
                            <div v-if="form.use_title_suffix" class="mt-4 grid gap-4 sm:grid-cols-2">
                                <Field label="Site name in titles" :error="form.errors.seo_title_suffix" v-slot="f">
                                    <Input v-model="form.seo_title_suffix" v-bind="f" maxlength="80" :placeholder="site.name" />
                                </Field>
                                <div class="min-w-0">
                                    <p class="mb-1.5 text-[13px] font-medium text-ink">Example</p>
                                    <p class="truncate rounded-md bg-canvas px-3 py-2 text-[13px] text-body">About Us <span class="text-faint">|</span> <span class="font-medium text-ink">{{ suffix }}</span></p>
                                </div>
                            </div>
                        </div>

                        <Field label="Default meta description" :error="form.errors.seo_description" hint="One or two sentences shown under the title in search results. Empty: the agency’s short description is used.">
                            <template #default="f"><Textarea v-model="form.seo_description" v-bind="f" :rows="3" maxlength="320" :placeholder="site.short_description ?? 'What makes this agency worth a click?'" /></template>
                            <template #action><span class="text-[11px] tabular-nums" :class="counter(descriptionLength, 160)">{{ descriptionLength }} / 160</span></template>
                        </Field>

                        <Field label="Social sharing image" :error="form.errors.og_media_id" hint="Shown when a page without its own image is shared on WhatsApp, Facebook or LinkedIn. 1200 × 630 px works best." optional>
                            <ImageField v-model="form.og_media_id" :preview="ogMedia" :agency-id="agency.id" aspect="wide" class="max-w-md" @change="socialImage = $event" />
                        </Field>
                    </div>
                </Card>

                <Card title="Indexing" description="Which pages search engines are allowed to list.">
                    <div class="space-y-6">
                        <Field label="Default for pages" :error="form.errors.robots" hint="Applies to every page that does not set its own rule in the table below." v-slot="f">
                            <Select v-model="form.robots" v-bind="f" :options="robotsOptions" class="max-w-md" />
                        </Field>

                        <fieldset>
                            <legend class="text-[13px] font-medium text-ink">Package pages</legend>
                            <p class="mt-1 max-w-2xl text-[13px] leading-relaxed text-muted">
                                Many agency websites sell the same packages from the shared catalogue, so their package pages start out with identical text.
                                Search engines keep one copy of identical pages and may ignore the rest — which can hold back the whole site. This setting decides which package pages are put forward.
                            </p>
                            <div class="mt-3 space-y-2" role="radiogroup" aria-label="Package pages indexing policy">
                                <label v-for="policy in policies" :key="policy.value" class="flex cursor-pointer items-start gap-3 rounded-lg border p-3.5 transition"
                                       :class="form.package_indexing === policy.value ? 'border-ink bg-surface shadow-card' : 'border-line hover:border-line-strong'">
                                    <input v-model="form.package_indexing" type="radio" name="package_indexing" :value="policy.value" class="mt-0.5 size-4 shrink-0 accent-[#14171c]" />
                                    <span class="min-w-0">
                                        <span class="flex flex-wrap items-center gap-2 text-sm font-medium text-ink">{{ policy.title }} <Badge v-if="policy.recommended" tone="success" size="sm">Recommended</Badge></span>
                                        <span class="mt-1 block text-[13px] leading-relaxed text-muted">{{ policy.text }}</span>
                                        <span v-if="form.package_indexing === policy.value" class="mt-2 block text-xs font-medium text-ink">{{ policy.result }}</span>
                                    </span>
                                </label>
                            </div>
                            <p v-if="form.errors.package_indexing" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ form.errors.package_indexing }}</p>
                        </fieldset>

                        <Field label="Extra robots.txt lines" :error="form.errors.robots_txt_extra" hint="Added below the standard rules of the live website, one directive per line — for example “Disallow: /campaign”." optional v-slot="f">
                            <Textarea v-model="form.robots_txt_extra" v-bind="f" :rows="4" maxlength="2000" class="font-mono text-[13px]" placeholder="User-agent: *&#10;Disallow: /internal-offer" spellcheck="false" />
                        </Field>

                        <div class="flex flex-wrap items-center gap-2 rounded-lg bg-canvas px-4 py-3">
                            <FileSearch class="size-4 shrink-0 text-muted" aria-hidden="true" />
                            <p class="mr-auto min-w-0 text-[13px] text-body">
                                <template v-if="site.indexable">The live files search engines read:</template>
                                <template v-else-if="site.is_published">Live files — while this is a demo site they block all crawlers and list no pages:</template>
                                <template v-else>These files only exist once the website is published:</template>
                            </p>
                            <template v-if="site.is_published && site.sitemap_url && site.robots_url">
                                <Button variant="secondary" size="sm" :href="site.sitemap_url" external target="_blank" rel="noopener" data-sitemap-link>sitemap.xml <ArrowUpRight class="size-3.5" /></Button>
                                <Button variant="secondary" size="sm" :href="site.robots_url" external target="_blank" rel="noopener" data-robots-link>robots.txt <ArrowUpRight class="size-3.5" /></Button>
                            </template>
                            <template v-else>
                                <span class="rounded-md border border-line px-2.5 py-1 font-mono text-xs text-faint">sitemap.xml</span>
                                <span class="rounded-md border border-line px-2.5 py-1 font-mono text-xs text-faint">robots.txt</span>
                            </template>
                        </div>
                    </div>

                    <template #footer>
                        <span v-if="form.isDirty" class="mr-auto text-xs text-muted"><span class="mr-1.5 inline-block size-1.5 rounded-full bg-brand-500 align-middle" aria-hidden="true" />Unsaved changes</span>
                        <span v-else-if="form.recentlySuccessful" class="mr-auto inline-flex items-center gap-1 text-xs text-success"><Check class="size-3.5" /> Saved</span>
                        <Button v-if="form.isDirty" variant="ghost" :disabled="form.processing" @click="form.reset(); form.clearErrors(); socialImage = ogMedia">Reset</Button>
                        <Button variant="primary" type="submit" :loading="form.processing" :disabled="!form.isDirty" data-save-seo>Save SEO settings</Button>
                    </template>
                </Card>
            </form>

            <!-- Live preview of what the settings produce -->
            <aside class="space-y-4 xl:sticky xl:top-20" aria-label="Preview">
                <Card title="Search result preview" :padded="false">
                    <div class="space-y-3 p-4">
                        <Select v-model="previewPageId" :options="previewOptions" size="sm" aria-label="Page to preview" />
                        <SnippetPreview :title="previewTitle" :description="previewDescription" :host="site.host" :path="previewPage?.path" :site-name="site.name" :favicon="agency.logo" :noindex="!isIndexed(previewRobots)" />
                        <p class="flex items-start gap-2 text-xs leading-relaxed" :class="isIndexed(previewRobots) ? 'text-muted' : 'text-warning'">
                            <component :is="isIndexed(previewRobots) ? CircleCheck : EyeOff" class="mt-px size-3.5 shrink-0" :class="isIndexed(previewRobots) && 'text-success'" aria-hidden="true" />
                            <span v-if="isIndexed(previewRobots)">Can appear in search results (<span class="font-mono">{{ previewRobots }}</span>). Search engines may still rewrite titles and descriptions.</span>
                            <span v-else-if="!site.indexable">Not shown in search results: {{ site.is_demo ? 'demo websites are never indexed' : 'the website is not published' }}.</span>
                            <span v-else>Excluded from search results by its robots rule (<span class="font-mono">{{ previewRobots }}</span>).</span>
                        </p>
                    </div>
                </Card>

                <Card title="When shared" :padded="false">
                    <div class="p-4">
                        <div class="overflow-hidden rounded-lg border border-line bg-white">
                            <div class="grid aspect-[1.91/1] place-items-center bg-sunken text-xs text-muted">
                                <img v-if="socialImage && form.og_media_id" :src="socialImage.thumb ?? socialImage.url" alt="" class="size-full object-cover" />
                                <span v-else class="px-6 text-center">No sharing image — apps show a plain link or pick an image from the page.</span>
                            </div>
                            <div class="border-t border-line px-3 py-2.5">
                                <p class="truncate text-[11px] uppercase tracking-wide text-muted">{{ site.host ?? 'your-domain' }}</p>
                                <p class="mt-0.5 truncate text-[13px] font-semibold text-ink">{{ previewTitle }}</p>
                                <p class="mt-0.5 line-clamp-2 text-xs text-muted">{{ previewDescription }}</p>
                            </div>
                        </div>
                    </div>
                </Card>
            </aside>
        </div>

        <!-- Per-page SEO -->
        <Card class="mt-6" title="Pages" description="The title and description each page sends to search engines. Grey values are automatic — edit a row to write your own." :padded="false">
            <div class="scroll-slim overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-line text-[11.5px] uppercase tracking-wide text-muted">
                            <th scope="col" class="w-[18%] py-2.5 pl-5 pr-3 font-medium">Page</th>
                            <th scope="col" class="w-[28%] px-3 py-2.5 font-medium">Search title</th>
                            <th scope="col" class="px-3 py-2.5 font-medium">Description</th>
                            <th scope="col" class="w-[15%] px-3 py-2.5 font-medium">Visibility</th>
                            <th scope="col" class="w-px py-2.5 pr-5"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <template v-for="page in pages" :key="page.id">
                            <tr class="align-top transition-colors" :class="editingId === page.id ? 'bg-canvas/70' : 'hover:bg-canvas/50'" :data-seo-row="page.id">
                                <td class="py-3 pl-5 pr-3">
                                    <p class="font-medium text-ink">{{ page.title }}</p>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-1.5 font-mono text-[11.5px] text-muted">{{ page.path }} <StatusBadge v-if="page.status !== 'published'" :status="page.status" size="sm" /></p>
                                </td>
                                <td class="px-3 py-3">
                                    <p :class="page.seo_title ? 'text-ink' : 'text-muted'">{{ pageTitle(page, form, site) }}</p>
                                    <p v-if="pageTitle(page, form, site).length > 60" class="mt-0.5 text-[11.5px] text-warning">{{ pageTitle(page, form, site).length }} characters — may be cut off</p>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="line-clamp-2" :class="page.seo_description ? 'text-ink' : 'text-muted'">{{ pageDescription(page, form, site) || '—' }}</p>
                                </td>
                                <td class="px-3 py-3">
                                    <Badge :tone="isIndexed(pageRobots(page, form, site)) ? 'success' : 'neutral'" size="sm">{{ isIndexed(pageRobots(page, form, site)) ? 'Indexable' : 'Not indexed' }}</Badge>
                                    <p class="mt-1 text-[11.5px] text-muted">
                                        <template v-if="!site.indexable">Site-wide noindex</template>
                                        <template v-else-if="page.seo_robots">Own rule</template>
                                        <template v-else-if="page.type === 'thank_you'">Always hidden</template>
                                        <template v-else>Site default</template>
                                        <template v-if="site.indexable"> · {{ inSitemap(page) ? 'in sitemap' : 'not in sitemap' }}</template>
                                    </p>
                                </td>
                                <td class="whitespace-nowrap py-3 pr-5 text-right">
                                    <Button v-if="editingId !== page.id" variant="ghost" size="sm" :aria-label="`Edit search settings of ${page.title}`" :data-edit-seo="page.id" @click="edit(page)"><Pencil class="size-3.5" /> Edit</Button>
                                </td>
                            </tr>
                            <tr v-if="editingId === page.id" class="bg-canvas/70">
                                <td colspan="5" class="px-5 pb-5 pt-1">
                                    <form class="grid gap-4 rounded-lg border border-line bg-surface p-4 lg:grid-cols-2" @submit.prevent="savePage(page)">
                                        <Field label="Search title" :error="pageForm.errors.seo_title" hint="Empty: the page title is used.">
                                            <template #default="f"><Input v-model="pageForm.seo_title" v-bind="f" maxlength="120" :placeholder="page.is_home ? (form.seo_title || homeTitleFallback(site)) : page.title" /></template>
                                            <template #action><span class="text-[11px] tabular-nums" :class="counter((pageForm.seo_title ?? '').length, 60)">{{ (pageForm.seo_title ?? '').length }} / 60</span></template>
                                        </Field>
                                        <Field label="Search engine visibility" :error="pageForm.errors.seo_robots" v-slot="f">
                                            <Select v-model="pageForm.seo_robots" v-bind="f" :options="robotsOptions" :placeholder="`Use the site default (${robotsLabel(form.robots).toLowerCase()})`" />
                                        </Field>
                                        <Field class="lg:col-span-2" label="Search description" :error="pageForm.errors.seo_description" hint="Empty: the default meta description is used.">
                                            <template #default="f"><Textarea v-model="pageForm.seo_description" v-bind="f" :rows="2" maxlength="320" /></template>
                                            <template #action><span class="text-[11px] tabular-nums" :class="counter((pageForm.seo_description ?? '').length, 160)">{{ (pageForm.seo_description ?? '').length }} / 160</span></template>
                                        </Field>
                                        <div class="flex items-center justify-end gap-2 lg:col-span-2">
                                            <Button variant="ghost" size="sm" :disabled="pageForm.processing" @click="editingId = null"><X class="size-3.5" /> Cancel</Button>
                                            <Button variant="primary" size="sm" type="submit" :loading="pageForm.processing" data-save-page-seo>Save page</Button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </Card>
    </AdminLayout>
</template>
