<script setup lang="ts">
/** Global agency search (⌘K / Ctrl+K). Results come from the server and respect the user's agency access. */
import { router } from '@inertiajs/vue3';
import { onKeyStroke } from '@vueuse/core';
import { ArrowRight, Globe, LoaderCircle, Search } from '@lucide/vue';
import { DialogContent, DialogDescription, DialogOverlay, DialogPortal, DialogRoot, DialogTitle } from 'reka-ui';
import { ref, watch } from 'vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { http } from '@/lib/http';
import { hasRoute, route } from '@/lib/route';
import { debounce } from '@/lib/utils';

interface Result {
    id: number;
    name: string;
    host: string | null;
    status: string;
    theme: string | null;
}

const open = ref(false);
const query = ref('');
const results = ref<Result[]>([]);
const loading = ref(false);
const active = ref(0);
let controller: AbortController | null = null;

onKeyStroke(['k', 'K'], (event) => {
    if (event.metaKey || event.ctrlKey) {
        event.preventDefault();
        open.value = !open.value;
    }
});

const search = debounce(async (term: string) => {
    if (!hasRoute('admin.agencies.search')) return;
    controller?.abort();
    controller = new AbortController();
    loading.value = true;
    try {
        results.value = await http.get<Result[]>(route('admin.agencies.search', { q: term }), controller.signal);
        active.value = 0;
    } catch {
        /* aborted or failed: keep the previous results */
    } finally {
        loading.value = false;
    }
}, 200);

watch(query, (term) => search(term));
watch(open, (isOpen) => {
    if (isOpen) {
        query.value = '';
        search('');
    }
});

function go(result: Result | undefined): void {
    if (!result) return;
    open.value = false;
    router.visit(route('admin.agencies.show', result.id));
}

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'ArrowDown') {
        event.preventDefault();
        active.value = Math.min(active.value + 1, results.value.length - 1);
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        active.value = Math.max(active.value - 1, 0);
    } else if (event.key === 'Enter') {
        event.preventDefault();
        go(results.value[active.value]);
    }
}
</script>

<template>
    <div>
        <button type="button" class="flex h-9 w-full items-center gap-2.5 rounded-md border border-line-strong bg-surface px-3 text-left text-[13px] text-faint shadow-card transition hover:border-faint" @click="open = true">
            <Search class="size-4 shrink-0" aria-hidden="true" />
            <span class="min-w-0 flex-1 truncate">Search agency websites…</span>
            <span class="hidden items-center gap-0.5 sm:flex" aria-hidden="true"><kbd class="kbd">⌘</kbd><kbd class="kbd">K</kbd></span>
        </button>

        <DialogRoot v-model:open="open">
            <DialogPortal>
                <DialogOverlay class="fixed inset-0 z-50 bg-ink/45 backdrop-blur-[2px] data-[state=open]:animate-fade-in" />
                <DialogContent class="fixed left-1/2 top-[12vh] z-50 w-[calc(100vw-2rem)] max-w-xl -translate-x-1/2 overflow-hidden rounded-xl bg-surface shadow-modal outline-none data-[state=open]:animate-slide-up" @keydown="onKeydown">
                    <DialogTitle class="sr-only">Search agency websites</DialogTitle>
                    <DialogDescription class="sr-only">Type to search by agency name, subdomain or e-mail.</DialogDescription>
                    <div class="flex items-center gap-3 border-b border-line px-4">
                        <component :is="loading ? LoaderCircle : Search" class="size-[18px] shrink-0 text-muted" :class="loading && 'animate-spin'" aria-hidden="true" />
                        <input v-model="query" type="text" autofocus placeholder="Search by agency name, domain or e-mail…" aria-label="Search agencies"
                               class="h-14 w-full bg-transparent text-[15px] text-ink outline-none placeholder:text-faint" role="combobox" aria-expanded="true" aria-controls="command-results" />
                        <kbd class="kbd">Esc</kbd>
                    </div>
                    <ul id="command-results" class="scroll-slim max-h-[52vh] overflow-y-auto p-2" role="listbox">
                        <li v-for="(result, index) in results" :key="result.id" role="option" :aria-selected="index === active">
                            <button type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left transition" :class="index === active ? 'bg-canvas' : 'hover:bg-canvas/60'"
                                    @mouseenter="active = index" @click="go(result)">
                                <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg border border-line bg-surface text-muted"><Globe class="size-4" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-[13.5px] font-medium text-ink">{{ result.name }}</span>
                                    <span class="block truncate font-mono text-[11.5px] text-muted">{{ result.host ?? 'No domain' }}</span>
                                </span>
                                <StatusBadge :status="result.status" size="sm" />
                                <ArrowRight v-if="index === active" class="size-4 text-faint" aria-hidden="true" />
                            </button>
                        </li>
                        <li v-if="!results.length && !loading" class="px-3 py-10 text-center text-[13px] text-muted">
                            {{ query ? `No agency websites match “${query}”.` : 'No agency websites yet.' }}
                        </li>
                    </ul>
                </DialogContent>
            </DialogPortal>
        </DialogRoot>
    </div>
</template>
