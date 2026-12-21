import { router } from '@inertiajs/vue3';
import { reactive, ref, watch } from 'vue';
import { debounce } from '@/lib/utils';
import type { TableFilters } from '@/types';

/**
 * Server-driven table state: search, filters, sorting, page size and row selection.
 * Every change becomes a GET visit to `url`, so table state lives in the query string
 * (shareable, back-button friendly) and the server remains the single source of truth.
 *
 *   const table = useTable(route('admin.agencies.index'), props.filters, { only: ['agencies', 'filters'] });
 */
export function useTable<F extends TableFilters>(url: string, initial: F, options: { only?: string[] } = {}) {
    const filters = reactive({ ...initial }) as F;
    const selected = ref<number[]>([]);

    const visit = (): void => {
        const query: Record<string, unknown> = {};
        Object.entries(filters).forEach(([key, value]) => {
            if (value !== null && value !== undefined && value !== '') query[key] = value;
        });

        selected.value = [];
        router.get(url, query as Record<string, any>, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            ...(options.only ? { only: options.only } : {}),
        });
    };

    const visitDebounced = debounce(visit, 320);

    // Typing in the search box is debounced; every other filter applies immediately.
    watch(() => filters.search, visitDebounced);
    watch(
        () => {
            const { search, ...rest } = filters as TableFilters;
            return JSON.stringify(rest);
        },
        visit,
    );

    const sortBy = (column: string): void => {
        if (filters.sort === column) {
            filters.direction = filters.direction === 'asc' ? 'desc' : 'asc';
        } else {
            filters.sort = column;
            filters.direction = 'asc';
        }
    };

    const reset = (): void => {
        Object.keys(filters).forEach((key) => {
            (filters as Record<string, unknown>)[key] = key === 'per_page' ? (initial.per_page ?? null) : null;
        });
    };

    const toggleAll = (ids: number[]): void => {
        selected.value = selected.value.length === ids.length ? [] : [...ids];
    };

    const toggle = (id: number): void => {
        const index = selected.value.indexOf(id);
        index === -1 ? selected.value.push(id) : selected.value.splice(index, 1);
    };

    return { filters, selected, sortBy, reset, toggle, toggleAll };
}
