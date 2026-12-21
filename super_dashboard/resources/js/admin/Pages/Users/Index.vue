<script setup lang="ts">
/** Admin Users: everyone who can sign in to the dashboard, their role, agencies and status. */
import { Link, router } from '@inertiajs/vue3';
import { Ellipsis, Pencil, Plus, ShieldCheck, Trash2, Undo2, UserCheck, UserCog, UserX } from '@lucide/vue';
import { computed } from 'vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { useConfirm } from '@/composables/useConfirm';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface UserRow {
    id: number;
    name: string;
    email: string;
    job_title: string | null;
    role: 'super_admin' | 'admin';
    role_label: string;
    is_active: boolean;
    is_self: boolean;
    agencies: string[];
    agencies_count: number;
    extra_permissions: number;
    last_login_at: string | null;
    created_at: string | null;
    can_manage: boolean;
    is_last_super_admin: boolean;
}

interface Filters extends TableFilters {
    role: string | null;
    status: string | null;
}

const props = defineProps<{
    users: Paginated<UserRow>;
    filters: Filters;
    roles: Option<string>[];
    counts: { total: number; active: number; super_admins: number };
}>();

const ONLY = ['users', 'filters', 'counts'];
const confirm = useConfirm();
const table = useTable<Filters>(route('admin.users.index'), props.filters, { only: ONLY });

const columns: Column[] = [
    { key: 'name', label: 'User', sortable: true },
    { key: 'role', label: 'Role' },
    { key: 'agencies_count', label: 'Agencies', sortable: true },
    { key: 'is_active', label: 'Status', sortable: true },
    { key: 'last_login_at', label: 'Last sign-in', sortable: true },
    { key: 'created_at', label: 'Added', sortable: true },
];

const hasFilters = computed(() => Boolean(table.filters.search || table.filters.role || table.filters.status));

/** Why the destructive actions are unavailable for a row (the server enforces the same rules). */
function lockReason(user: UserRow): string | null {
    if (user.is_self) return 'This is your own account';
    if (!user.can_manage) return 'Only Super Admins can change a Super Admin';
    if (user.is_last_super_admin) return 'The last active Super Admin is protected';
    return null;
}

async function setActive(user: UserRow, active: boolean): Promise<void> {
    if (!active) {
        const ok = await confirm({
            title: `Deactivate ${user.name}?`,
            message: 'They are signed out on their next click and cannot sign in until the account is reactivated. Nothing they created is removed.',
            confirmLabel: 'Deactivate user',
            tone: 'danger',
        });
        if (!ok) return;
    }
    router.patch(route('admin.users.status', user.id), { is_active: active }, { preserveScroll: true });
}

async function destroy(user: UserRow): Promise<void> {
    const ok = await confirm({
        title: `Delete ${user.name}?`,
        message: 'The account is removed from the dashboard and its e-mail address becomes available again. Audit entries keep the user’s name.',
        confirmLabel: 'Delete user',
        tone: 'danger',
        requireText: user.email,
    });
    if (ok) router.delete(route('admin.users.destroy', user.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Admin Users" :breadcrumbs="[{ label: 'Admin Users' }]">
        <PageHeader title="Admin Users" description="Super Admins manage everything. Admins work only on the agencies they are assigned to, with the permissions you grant.">
            <template #actions>
                <Button variant="primary" :href="route('admin.users.create')"><Plus class="size-4" /> Add user</Button>
            </template>
        </PageHeader>

        <dl class="mb-6 grid gap-px overflow-hidden rounded-lg border border-line bg-line shadow-card sm:grid-cols-3">
            <div class="bg-surface px-5 py-4"><dt class="text-xs text-muted">Users</dt><dd class="mt-0.5 text-lg font-semibold tabular-nums text-ink">{{ counts.total }}</dd></div>
            <div class="bg-surface px-5 py-4"><dt class="text-xs text-muted">Active</dt><dd class="mt-0.5 text-lg font-semibold tabular-nums text-ink">{{ counts.active }}<span v-if="counts.total - counts.active" class="ml-2 text-[13px] font-normal text-muted">{{ counts.total - counts.active }} inactive</span></dd></div>
            <div class="bg-surface px-5 py-4"><dt class="text-xs text-muted">Super Admins</dt><dd class="mt-0.5 text-lg font-semibold tabular-nums text-ink">{{ counts.super_admins }}</dd></div>
        </dl>

        <div class="card overflow-hidden">
            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search name, e-mail or job title…" />
                <Select v-model="table.filters.role" :options="roles" placeholder="All roles" class="w-[calc(50%-0.25rem)] sm:w-40" size="sm" aria-label="Filter by role" />
                <Select v-model="table.filters.status" :options="[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]" placeholder="Any status" class="w-[calc(50%-0.25rem)] sm:w-36" size="sm" aria-label="Filter by status" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
            </div>

            <DataTable :rows="users.data" :columns="columns" :sort="table.filters.sort ?? 'name'" :direction="table.filters.sort ? table.filters.direction : 'asc'" @sort="table.sortBy">
                <template #cell-name="{ row }">
                    <component :is="row.can_manage ? Link : 'div'" :href="row.can_manage ? route('admin.users.edit', row.id) : undefined" class="group/link flex items-center gap-3">
                        <Avatar :name="row.name" />
                        <span class="min-w-0">
                            <span class="flex items-center gap-2">
                                <span class="truncate font-medium text-ink" :class="row.can_manage && 'group-hover/link:underline'">{{ row.name }}</span>
                                <Badge v-if="row.is_self" tone="neutral" size="sm">You</Badge>
                            </span>
                            <span class="block truncate text-[12px] text-muted">{{ row.email }}<template v-if="row.job_title"> · {{ row.job_title }}</template></span>
                        </span>
                    </component>
                </template>
                <template #cell-role="{ row }">
                    <Badge :tone="row.role === 'super_admin' ? 'dark' : 'neutral'"><ShieldCheck v-if="row.role === 'super_admin'" class="size-3" aria-hidden="true" />{{ row.role_label }}</Badge>
                    <span v-if="row.role === 'admin' && row.extra_permissions" class="ml-2 text-[11.5px] text-muted">+{{ row.extra_permissions }} extra {{ row.extra_permissions === 1 ? 'permission' : 'permissions' }}</span>
                </template>
                <template #cell-agencies_count="{ row }">
                    <span v-if="row.role === 'super_admin'" class="text-muted">All agencies</span>
                    <span v-else-if="row.agencies_count" class="line-clamp-1 max-w-56 whitespace-normal" :title="row.agencies.join(', ')">
                        {{ row.agencies.join(', ') }}<template v-if="row.agencies_count > row.agencies.length"> +{{ row.agencies_count - row.agencies.length }} more</template>
                    </span>
                    <span v-else class="text-warning">None assigned</span>
                </template>
                <template #cell-is_active="{ row }"><StatusBadge :status="row.is_active ? 'active' : 'inactive'" /></template>
                <template #cell-last_login_at="{ row }">
                    <span v-if="row.last_login_at" :title="formatDate(row.last_login_at, { dateStyle: 'medium', timeStyle: 'short' })">{{ timeAgo(row.last_login_at) }}</span>
                    <span v-else class="text-muted">Never</span>
                </template>
                <template #cell-created_at="{ row }">{{ formatDate(row.created_at) }}</template>

                <template #actions="{ row }">
                    <Dropdown width="min-w-56">
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.name}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Pencil" :href="route('admin.users.edit', row.id)" :disabled="!row.can_manage">Edit user</DropdownItem>
                        <template v-if="lockReason(row)">
                            <DropdownItem separator />
                            <div class="max-w-56 px-2.5 py-1.5 text-xs leading-snug text-muted">{{ lockReason(row) }} — it cannot be deactivated or deleted here.</div>
                        </template>
                        <template v-else>
                            <DropdownItem separator />
                            <DropdownItem v-if="row.is_active" :icon="UserX" @select="setActive(row, false)">Deactivate</DropdownItem>
                            <DropdownItem v-else :icon="UserCheck" @select="setActive(row, true)">Reactivate</DropdownItem>
                            <DropdownItem :icon="Trash2" tone="danger" @select="destroy(row)">Delete</DropdownItem>
                        </template>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="UserCog" :title="hasFilters ? 'No users match these filters' : 'No users yet'" :description="hasFilters ? 'Try a different search or clear the filters.' : undefined">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="users" :only="ONLY" /></div>
        </div>
    </AdminLayout>
</template>
