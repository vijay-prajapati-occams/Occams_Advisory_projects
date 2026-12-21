<script setup lang="ts">
/**
 * Create / edit a dashboard user: profile, role, assigned agencies, extra permissions, status and password.
 * The option lists only contain what the signed-in user may hand out; the server checks everything again.
 */
import { useForm } from '@inertiajs/vue3';
import { Check, Eye, EyeOff, Info, KeyRound, Lock, Search, ShieldCheck, Wand2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';

interface EditableUser {
    id: number;
    name: string;
    email: string;
    job_title: string | null;
    role: 'super_admin' | 'admin';
    is_active: boolean;
    agency_ids: number[];
    permissions: string[];
    is_self: boolean;
    is_last_super_admin: boolean;
    last_login_at: string | null;
    created_at: string | null;
}

const props = defineProps<{
    user: EditableUser | null;
    roles: Array<{ value: 'super_admin' | 'admin'; label: string; description: string }>;
    agencies: Array<{ id: number; name: string; status: string }>;
    permissionGroups: Array<{ group: string; permissions: Array<{ slug: string; label: string; grantable: boolean }> }>;
    inherited: string[];
    passwordHint: string;
}>();

const editing = computed(() => props.user !== null);

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    job_title: props.user?.job_title ?? '',
    role: (props.user?.role ?? 'admin') as 'super_admin' | 'admin',
    is_active: props.user?.is_active ?? true,
    password: '',
    agency_ids: [...(props.user?.agency_ids ?? [])] as number[],
    permissions: [...(props.user?.permissions ?? [])] as string[],
});

const isSuperAdmin = computed(() => form.role === 'super_admin');
// Your own role and status can never be changed by you (the server refuses it as well).
const roleLocked = computed(() => Boolean(props.user?.is_self) || Boolean(props.user?.is_last_super_admin));
const statusLocked = computed(() => Boolean(props.user?.is_self) || Boolean(props.user?.is_last_super_admin));

// --- Agencies -------------------------------------------------------------------------------
const agencySearch = ref('');
const visibleAgencies = computed(() => {
    const term = agencySearch.value.trim().toLowerCase();
    return term ? props.agencies.filter((agency) => agency.name.toLowerCase().includes(term)) : props.agencies;
});
const allAgenciesSelected = computed(() => props.agencies.length > 0 && props.agencies.every((agency) => form.agency_ids.includes(agency.id)));

function toggleAgency(id: number): void {
    form.agency_ids = form.agency_ids.includes(id) ? form.agency_ids.filter((value) => value !== id) : [...form.agency_ids, id];
}

function toggleAllAgencies(): void {
    const known = props.agencies.map((agency) => agency.id);
    // Assignments to agencies outside this list (beyond your own reach) are never touched.
    const outside = form.agency_ids.filter((id) => !known.includes(id));
    form.agency_ids = allAgenciesSelected.value ? outside : [...outside, ...known];
}

// --- Permissions ----------------------------------------------------------------------------
const isInherited = (slug: string): boolean => props.inherited.includes(slug);
const isGranted = (slug: string): boolean => isInherited(slug) || form.permissions.includes(slug);

function togglePermission(slug: string): void {
    form.permissions = form.permissions.includes(slug) ? form.permissions.filter((value) => value !== slug) : [...form.permissions, slug];
}

const extraCount = computed(() => form.permissions.filter((slug) => !isInherited(slug)).length);

// --- Password -------------------------------------------------------------------------------
const showPassword = ref(false);

function generatePassword(): void {
    // Unambiguous characters; always contains lower, upper and a digit so it passes the production policy.
    const sets = ['abcdefghjkmnpqrstuvwxyz', 'ABCDEFGHJKLMNPQRSTUVWXYZ', '23456789'];
    const all = sets.join('') + '-_!';
    const pick = (chars: string): string => chars[crypto.getRandomValues(new Uint32Array(1))[0] % chars.length];
    const chars = [...sets.map(pick), ...Array.from({ length: 15 }, () => pick(all))];

    for (let i = chars.length - 1; i > 0; i--) {
        const j = crypto.getRandomValues(new Uint32Array(1))[0] % (i + 1);
        [chars[i], chars[j]] = [chars[j], chars[i]];
    }

    form.password = chars.join('');
    showPassword.value = true;
}

function submit(): void {
    const options = { preserveScroll: true, onError: () => window.scrollTo({ top: 0, behavior: 'smooth' }) };

    if (props.user) form.put(route('admin.users.update', props.user.id), options);
    else form.post(route('admin.users.store'), options);
}

const errorCount = computed(() => Object.keys(form.errors).length);
const listError = (prefix: string): string | undefined => Object.entries(form.errors).find(([key]) => key === prefix || key.startsWith(`${prefix}.`))?.[1];
</script>

<template>
    <AdminLayout :title="editing ? `Edit ${user!.name}` : 'Add user'" :breadcrumbs="[{ label: 'Admin Users', href: route('admin.users.index') }, { label: editing ? user!.name : 'Add user' }]">
        <PageHeader :title="editing ? user!.name : 'Add user'" :description="editing ? undefined : 'Create a sign-in for a colleague and decide what they can work on.'">
            <template v-if="editing" #badge>
                <StatusBadge :status="user!.is_active ? 'active' : 'inactive'" />
                <Badge v-if="user!.is_self" tone="neutral">You</Badge>
            </template>
            <template v-if="editing" #description>
                Added {{ formatDate(user!.created_at) }} · {{ user!.last_login_at ? `last signed in ${timeAgo(user!.last_login_at)}` : 'has never signed in' }}
            </template>
        </PageHeader>

        <form class="grid gap-6 xl:grid-cols-3" novalidate @submit.prevent="submit">
            <div class="space-y-6 xl:col-span-2">
                <p v-if="errorCount" class="rounded-lg border border-danger/25 bg-danger-soft px-4 py-3 text-[13px] font-medium text-danger" role="alert">
                    {{ errorCount === 1 ? 'One field needs' : `${errorCount} fields need` }} your attention before this user can be saved.
                </p>

                <Card title="Profile">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field label="Full name" :error="form.errors.name" required v-slot="f">
                            <Input v-model="form.name" v-bind="f" autocomplete="off" maxlength="120" />
                        </Field>
                        <Field label="Job title" :error="form.errors.job_title" optional v-slot="f">
                            <Input v-model="form.job_title" v-bind="f" autocomplete="off" maxlength="120" placeholder="e.g. Content editor" />
                        </Field>
                        <Field label="E-mail address" :error="form.errors.email" required v-slot="f" hint="Used to sign in. Must be unique." class="sm:col-span-2">
                            <Input v-model="form.email" type="email" v-bind="f" autocomplete="off" maxlength="190" spellcheck="false" autocapitalize="none" />
                        </Field>
                    </div>
                </Card>

                <Card title="Role" description="The role decides the baseline of what this user can do.">
                    <fieldset :disabled="roleLocked">
                        <legend class="sr-only">Role</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label v-for="role in roles" :key="role.value" class="relative flex gap-3 rounded-lg border p-4 transition"
                                   :class="[form.role === role.value ? 'border-ink bg-canvas/60 ring-1 ring-ink' : 'border-line-strong hover:border-faint', roleLocked ? 'cursor-not-allowed opacity-70' : 'cursor-pointer']">
                                <input v-model="form.role" type="radio" name="role" :value="role.value" class="peer sr-only" />
                                <span class="mt-0.5 inline-grid size-[18px] shrink-0 place-items-center rounded-full border transition peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500"
                                      :class="form.role === role.value ? 'border-ink bg-ink text-white' : 'border-line-strong bg-surface text-transparent'">
                                    <Check class="size-3" :stroke-width="3" aria-hidden="true" />
                                </span>
                                <span class="min-w-0">
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-ink"><ShieldCheck v-if="role.value === 'super_admin'" class="size-4 text-brand-600" aria-hidden="true" />{{ role.label }}</span>
                                    <span class="mt-1 block text-[12.5px] leading-relaxed text-muted">{{ role.description }}</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>
                    <p v-if="form.errors.role" class="mt-2 text-xs font-medium text-danger" role="alert">{{ form.errors.role }}</p>
                    <p v-if="roleLocked" class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <Lock class="mt-px size-3.5 shrink-0" aria-hidden="true" />
                        {{ user?.is_self ? 'You cannot change your own role. Ask another Super Admin.' : 'This is the last active Super Admin — promote another user before changing this role.' }}
                    </p>
                    <p v-else-if="roles.length === 1" class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <Info class="mt-px size-3.5 shrink-0" aria-hidden="true" /> Only Super Admins can grant the Super Admin role.
                    </p>
                </Card>

                <template v-if="isSuperAdmin">
                    <div class="flex items-start gap-3 rounded-lg border border-line bg-surface px-5 py-4 shadow-card">
                        <ShieldCheck class="mt-0.5 size-5 shrink-0 text-brand-600" aria-hidden="true" />
                        <div class="text-[13px] leading-relaxed">
                            <p class="font-semibold text-ink">Super Admins have access to everything</p>
                            <p class="mt-0.5 text-muted">Every agency, the master catalogue, users, settings and audit logs. Agency assignments and individual permissions do not apply and are cleared when you save.</p>
                        </div>
                    </div>
                </template>

                <template v-else>
                    <Card :padded="false">
                        <template #header>
                            <div class="min-w-0">
                                <h2 class="text-[15px] font-semibold text-ink">Assigned agencies</h2>
                                <p class="mt-0.5 text-[13px] text-muted">An Admin can only open and change the websites selected here.</p>
                            </div>
                        </template>
                        <template #actions>
                            <Badge :tone="form.agency_ids.length ? 'brand' : 'warning'">{{ form.agency_ids.length }} selected</Badge>
                        </template>

                        <div v-if="agencies.length" class="flex flex-wrap items-center gap-3 border-b border-line px-5 py-3">
                            <div class="relative w-full sm:w-64">
                                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" aria-hidden="true" />
                                <input v-model="agencySearch" type="search" class="control py-1.5 pl-9 text-[13px]" placeholder="Filter agencies…" aria-label="Filter agencies" />
                            </div>
                            <button type="button" class="ml-auto text-[13px] font-medium text-body underline-offset-2 hover:text-ink hover:underline" @click="toggleAllAgencies">
                                {{ allAgenciesSelected ? 'Clear all' : 'Select all' }}
                            </button>
                        </div>

                        <ul v-if="visibleAgencies.length" class="scroll-slim grid max-h-72 gap-px overflow-y-auto bg-line sm:grid-cols-2" aria-label="Agencies">
                            <li v-for="agency in visibleAgencies" :key="agency.id" class="bg-surface">
                                <div class="flex items-center gap-3 px-5 py-2.5 transition hover:bg-canvas/70">
                                    <Checkbox class="min-w-0 flex-1 cursor-pointer" :model-value="form.agency_ids.includes(agency.id)" @update:model-value="toggleAgency(agency.id)">
                                        <span class="block truncate text-[13.5px]">{{ agency.name }}</span>
                                    </Checkbox>
                                    <StatusBadge :status="agency.status" size="sm" />
                                </div>
                            </li>
                        </ul>
                        <p v-else class="px-5 py-8 text-center text-[13px] text-muted">{{ agencies.length ? 'No agency matches this filter.' : 'There are no agency websites to assign yet.' }}</p>

                        <p v-if="listError('agency_ids')" class="border-t border-line px-5 py-3 text-xs font-medium text-danger" role="alert">{{ listError('agency_ids') }}</p>
                        <p v-else-if="!form.agency_ids.length && agencies.length" class="flex items-start gap-2 border-t border-line bg-warning-soft/60 px-5 py-3 text-xs leading-relaxed text-body">
                            <Info class="mt-px size-3.5 shrink-0 text-warning" aria-hidden="true" /> Without an agency this user can sign in but will not see any website.
                        </p>
                    </Card>

                    <Card :padded="false">
                        <template #header>
                            <div class="min-w-0">
                                <h2 class="text-[15px] font-semibold text-ink">Permissions</h2>
                                <p class="mt-0.5 text-[13px] text-muted">Role defaults are inherited by every Admin. Tick anything else this user should be able to do.</p>
                            </div>
                        </template>
                        <template #actions>
                            <Badge :tone="extraCount ? 'brand' : 'neutral'">{{ extraCount }} extra</Badge>
                        </template>

                        <div class="divide-y divide-line">
                            <fieldset v-for="group in permissionGroups" :key="group.group" class="grid gap-x-6 gap-y-1 px-5 py-4 md:grid-cols-[180px_minmax(0,1fr)]">
                                <legend class="float-left mb-2 text-[13px] font-semibold text-ink md:mb-0">{{ group.group }}</legend>
                                <ul class="grid gap-x-6 gap-y-2.5 sm:grid-cols-2">
                                    <li v-for="permission in group.permissions" :key="permission.slug">
                                        <Checkbox :class="!isInherited(permission.slug) && permission.grantable && 'cursor-pointer'" :model-value="isGranted(permission.slug)"
                                                  :disabled="isInherited(permission.slug) || !permission.grantable" @update:model-value="togglePermission(permission.slug)">
                                            <span class="block text-[13px] leading-snug">
                                                {{ permission.label }}
                                                <span v-if="isInherited(permission.slug)" class="ml-1 whitespace-nowrap rounded-full bg-sunken px-1.5 py-px text-[10.5px] font-medium text-muted">Inherited from role</span>
                                                <span v-else-if="!permission.grantable" class="ml-1 whitespace-nowrap text-[11px] text-faint" title="You can only grant permissions you hold yourself">Not yours to grant</span>
                                            </span>
                                        </Checkbox>
                                    </li>
                                </ul>
                            </fieldset>
                        </div>
                        <p v-if="listError('permissions')" class="border-t border-line px-5 py-3 text-xs font-medium text-danger" role="alert">{{ listError('permissions') }}</p>
                    </Card>
                </template>
            </div>

            <!-- Side column -->
            <div class="space-y-6">
                <Card title="Account status">
                    <Switch v-model="form.is_active" :disabled="statusLocked" label="Active" :description="form.is_active ? 'Can sign in to the dashboard.' : 'Cannot sign in. Existing sessions end on the next click.'" />
                    <p v-if="form.errors.is_active" class="mt-2 text-xs font-medium text-danger" role="alert">{{ form.errors.is_active }}</p>
                    <p v-if="statusLocked" class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-muted">
                        <Lock class="mt-px size-3.5 shrink-0" aria-hidden="true" />
                        {{ user?.is_self ? 'You cannot deactivate your own account.' : 'The last active Super Admin cannot be deactivated.' }}
                    </p>
                </Card>

                <Card :title="editing ? 'Reset password' : 'Password'" :description="editing ? 'Leave empty to keep the current password.' : 'Share it with the user through a secure channel.'">
                    <Field :label="editing ? 'New password' : 'Password'" :error="form.errors.password" :required="!editing" v-slot="f" :hint="passwordHint">
                        <div class="flex items-stretch gap-2">
                            <div class="relative min-w-0 flex-1">
                                <KeyRound class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" aria-hidden="true" />
                                <Input v-model="form.password" :type="showPassword ? 'text' : 'password'" v-bind="f" class="pl-9 pr-9 font-mono" autocomplete="new-password" maxlength="200" spellcheck="false" />
                                <button type="button" class="absolute right-2 top-1/2 inline-grid size-6 -translate-y-1/2 place-items-center rounded text-muted hover:text-ink" :aria-label="showPassword ? 'Hide password' : 'Show password'" :aria-pressed="showPassword" @click="showPassword = !showPassword">
                                    <component :is="showPassword ? EyeOff : Eye" class="size-4" />
                                </button>
                            </div>
                        </div>
                    </Field>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <Button size="sm" variant="secondary" @click="generatePassword"><Wand2 class="size-3.5" /> Generate</Button>
                        <CopyButton v-if="form.password" :text="form.password" label="Copy password" />
                    </div>
                    <p v-if="editing && form.password" class="mt-3 text-xs leading-relaxed text-muted">Saving replaces the password. “Remember me” sign-ins on the user’s devices stop working.</p>
                </Card>

                <div class="flex items-center justify-end gap-2 xl:sticky xl:bottom-6">
                    <Button variant="secondary" :href="route('admin.users.index')">Cancel</Button>
                    <Button type="submit" variant="primary" :loading="form.processing" :disabled="editing && !form.isDirty">{{ editing ? 'Save changes' : 'Create user' }}</Button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
