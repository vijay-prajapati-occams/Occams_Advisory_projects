<script setup lang="ts">
import { router, useForm, usePoll } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, CloudUpload, Download, FileSpreadsheet, LoaderCircle, Play } from '@lucide/vue';
import { computed, ref } from 'vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDateTime } from '@/lib/utils';

interface ImportRow { line: number; name: string; theme: string; destinations: string; publish: boolean; errors: string[]; agency: { id: number; name: string; host: string | null; status: string } | null }

const props = defineProps<{
    columns: Record<string, string>;
    maxRows: number;
    import: { id: number; filename: string; status: string; total_rows: number; created_count: number; failed_count: number; rows: ImportRow[] } | null;
    history: Array<{ id: number; filename: string; status: string; total_rows: number; created_count: number; failed_count: number; created_at: string }>;
    canPublish: boolean;
}>();

const form = useForm<{ file: File | null }>({ file: null });
const dragging = ref(false);
const input = ref<HTMLInputElement>();
const starting = ref(false);

const validRows = computed(() => props.import?.rows.filter((row) => row.errors.length === 0).length ?? 0);
const isProcessing = computed(() => props.import?.status === 'processing');

// While the import job runs, refresh the results every two seconds.
const { start, stop } = usePoll(2000, { only: ['import', 'history'], onSuccess: () => { if (!isProcessing.value) stop(); } }, { autoStart: false });
if (isProcessing.value) start();

function choose(files: FileList | null | undefined): void {
    if (!files?.length) return;
    form.file = files[0];
    form.post(route('admin.agencies.import.upload'), { forceFormData: true, onFinish: () => { if (input.value) input.value.value = ''; } });
}

function run(): void {
    if (!props.import) return;
    starting.value = true;
    router.post(route('admin.agencies.import.run', props.import.id), {}, { preserveScroll: true, onSuccess: () => start(), onFinish: () => (starting.value = false) });
}
</script>

<template>
    <AdminLayout title="Bulk agency creation" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: 'Bulk import' }]">
        <PageHeader title="Bulk agency creation" :description="`Create up to ${maxRows} agency websites from a CSV file. Every row is validated first; nothing is created until you confirm.`">
            <template #actions><Button variant="secondary" :href="route('admin.agencies.import.template')" external><Download class="size-4" /> Download template</Button></template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="space-y-6">
                <!-- Upload -->
                <div class="card p-5">
                    <div class="grid place-items-center rounded-xl border-2 border-dashed px-6 py-10 text-center transition" :class="dragging ? 'border-brand-400 bg-brand-50' : 'border-line-strong bg-canvas/50'"
                         @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="dragging = false; choose($event.dataTransfer?.files)">
                        <span class="inline-grid size-12 place-items-center rounded-xl border border-line bg-surface text-muted"><component :is="form.processing ? LoaderCircle : CloudUpload" class="size-5" :class="form.processing && 'animate-spin'" /></span>
                        <p class="mt-3 text-[14px] font-semibold text-ink">{{ form.processing ? 'Checking file…' : 'Drop a CSV file here' }}</p>
                        <p class="mt-1 text-[13px] text-muted">Comma or semicolon separated, UTF-8, up to 1 MB.</p>
                        <Button class="mt-4" variant="primary" :disabled="form.processing" @click="input?.click()"><FileSpreadsheet class="size-4" /> Choose file</Button>
                        <input ref="input" type="file" accept=".csv,text/csv,text/plain" class="sr-only" tabindex="-1" @change="choose(($event.target as HTMLInputElement).files)" />
                        <p v-if="form.errors.file" class="mt-3 text-[13px] font-medium text-danger" role="alert">{{ form.errors.file }}</p>
                    </div>
                </div>

                <!-- Review / results -->
                <Card v-if="props.import" :title="props.import.filename" :padded="false">
                    <template #header>
                        <div class="min-w-0">
                            <h2 class="flex items-center gap-2.5 text-[15px] font-semibold text-ink"><span class="truncate">{{ props.import.filename }}</span> <StatusBadge :status="props.import.status" size="sm" /></h2>
                            <p class="mt-0.5 text-[13px] text-muted">
                                <template v-if="props.import.status === 'pending'">{{ validRows }} of {{ props.import.total_rows }} rows are ready · {{ props.import.total_rows - validRows }} need fixing</template>
                                <template v-else-if="isProcessing">Creating websites…</template>
                                <template v-else>{{ props.import.created_count }} created · {{ props.import.failed_count }} skipped</template>
                            </p>
                        </div>
                    </template>
                    <template #actions>
                        <Button v-if="props.import.status === 'pending'" variant="accent" :disabled="validRows === 0" :loading="starting" @click="run"><Play class="size-4" /> Create {{ validRows }} {{ validRows === 1 ? 'website' : 'websites' }}</Button>
                        <span v-else-if="isProcessing" class="inline-flex items-center gap-2 text-[13px] text-muted"><LoaderCircle class="size-4 animate-spin" /> Working…</span>
                    </template>

                    <div class="scroll-slim overflow-x-auto">
                        <table class="w-full text-left text-[13px]">
                            <thead><tr class="border-b border-line text-[11.5px] uppercase tracking-wide text-muted">
                                <th class="py-2.5 pl-5 pr-3 font-medium">Line</th><th class="px-3 py-2.5 font-medium">Agency</th><th class="px-3 py-2.5 font-medium">Destinations</th>
                                <th class="px-3 py-2.5 font-medium">Theme</th><th class="px-3 py-2.5 pr-5 font-medium">Result</th>
                            </tr></thead>
                            <tbody class="divide-y divide-line">
                                <tr v-for="row in props.import.rows" :key="row.line" :class="row.errors.length ? 'bg-danger-soft/40' : ''">
                                    <td class="py-3 pl-5 pr-3 align-top tabular-nums text-muted">{{ row.line }}</td>
                                    <td class="px-3 py-3 align-top font-medium text-ink">{{ row.name || '—' }}</td>
                                    <td class="px-3 py-3 align-top text-body">{{ row.destinations || '—' }}</td>
                                    <td class="px-3 py-3 align-top text-body">{{ row.theme }}</td>
                                    <td class="px-3 py-3 pr-5 align-top">
                                        <ul v-if="row.errors.length" class="space-y-1 text-danger">
                                            <li v-for="error in row.errors" :key="error" class="flex gap-1.5"><CircleAlert class="mt-0.5 size-3.5 shrink-0" /> {{ error }}</li>
                                        </ul>
                                        <a v-else-if="row.agency" :href="route('admin.agencies.show', row.agency.id)" class="inline-flex items-center gap-1.5 font-medium text-success hover:underline" @click.prevent="router.visit(route('admin.agencies.show', row.agency.id))">
                                            <CircleCheck class="size-3.5" /> <span class="font-mono text-[12px]">{{ row.agency.host }}</span>
                                        </a>
                                        <span v-else class="inline-flex items-center gap-1.5 text-muted"><CircleCheck class="size-3.5 text-success" /> Ready<template v-if="row.publish && canPublish"> · will be published</template></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </Card>
            </div>

            <aside class="space-y-6">
                <Card title="Columns">
                    <dl class="space-y-2.5 text-[13px]">
                        <div v-for="(description, column) in columns" :key="column">
                            <dt class="font-mono text-[12px] font-medium text-ink">{{ column }}</dt>
                            <dd class="text-xs text-muted">{{ description }}</dd>
                        </div>
                    </dl>
                    <p v-if="!canPublish" class="mt-4 rounded-md bg-warning-soft px-3 py-2 text-xs text-body">You do not have permission to publish: imported websites are created as drafts.</p>
                </Card>

                <Card v-if="history.length" title="Recent imports" :padded="false">
                    <ul class="divide-y divide-line">
                        <li v-for="item in history" :key="item.id">
                            <a :href="route('admin.agencies.import', { import: item.id })" class="flex items-center gap-3 px-5 py-3 transition hover:bg-canvas/70" @click.prevent="router.visit(route('admin.agencies.import', { import: item.id }))">
                                <span class="min-w-0 flex-1"><span class="block truncate text-[13px] font-medium text-ink">{{ item.filename }}</span><span class="block text-xs text-muted">{{ formatDateTime(item.created_at) }}</span></span>
                                <Badge :tone="item.status === 'completed' ? 'success' : item.status === 'processing' ? 'info' : 'neutral'" size="sm">{{ item.status === 'completed' ? `${item.created_count}/${item.total_rows}` : item.status }}</Badge>
                            </a>
                        </li>
                    </ul>
                </Card>
            </aside>
        </div>
    </AdminLayout>
</template>
