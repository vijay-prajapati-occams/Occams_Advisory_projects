<script setup lang="ts">
/** The signed-in user's own profile and password. Role and access are shown but can only be changed by an administrator. */
import { useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, ShieldCheck } from '@lucide/vue';
import { ref } from 'vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';

const props = defineProps<{
    profile: {
        name: string;
        email: string;
        job_title: string | null;
        role_label: string;
        is_super_admin: boolean;
        agencies: string[];
        last_login_at: string | null;
        created_at: string | null;
    };
    passwordHint: string;
}>();

const profileForm = useForm({ name: props.profile.name, email: props.profile.email, job_title: props.profile.job_title ?? '' });
const passwordForm = useForm({ current_password: '', password: '', password_confirmation: '' });
const showPasswords = ref(false);

function saveProfile(): void {
    profileForm.put(route('admin.profile.update'), { preserveScroll: true, onSuccess: () => profileForm.defaults() });
}

function savePassword(): void {
    passwordForm.put(route('admin.profile.password'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
        onError: () => passwordForm.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <AdminLayout title="Profile & password" :breadcrumbs="[{ label: 'Profile & password' }]">
        <PageHeader title="Profile & password" description="Your own sign-in details. Role and agency access are managed by a Super Admin." />

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <Card title="Profile">
                    <form id="profile-form" class="grid gap-4 sm:grid-cols-2" novalidate @submit.prevent="saveProfile">
                        <Field label="Full name" :error="profileForm.errors.name" required v-slot="f">
                            <Input v-model="profileForm.name" v-bind="f" autocomplete="name" maxlength="120" />
                        </Field>
                        <Field label="Job title" :error="profileForm.errors.job_title" optional v-slot="f">
                            <Input v-model="profileForm.job_title" v-bind="f" autocomplete="organization-title" maxlength="120" />
                        </Field>
                        <Field label="E-mail address" :error="profileForm.errors.email" required v-slot="f" hint="You sign in with this address." class="sm:col-span-2">
                            <Input v-model="profileForm.email" type="email" v-bind="f" autocomplete="email" maxlength="190" spellcheck="false" autocapitalize="none" />
                        </Field>
                    </form>
                    <template #footer>
                        <Button type="submit" form="profile-form" variant="primary" :loading="profileForm.processing" :disabled="!profileForm.isDirty">Save profile</Button>
                    </template>
                </Card>

                <Card title="Change password" description="You need your current password to set a new one.">
                    <form id="password-form" class="grid gap-4 sm:grid-cols-2" novalidate @submit.prevent="savePassword">
                        <Field label="Current password" :error="passwordForm.errors.current_password" required v-slot="f" class="sm:col-span-2 sm:max-w-sm">
                            <Input v-model="passwordForm.current_password" :type="showPasswords ? 'text' : 'password'" v-bind="f" autocomplete="current-password" maxlength="200" />
                        </Field>
                        <Field label="New password" :error="passwordForm.errors.password" required v-slot="f" :hint="passwordHint">
                            <Input v-model="passwordForm.password" :type="showPasswords ? 'text' : 'password'" v-bind="f" autocomplete="new-password" maxlength="200" />
                        </Field>
                        <Field label="Repeat new password" :error="passwordForm.errors.password_confirmation" required v-slot="f">
                            <Input v-model="passwordForm.password_confirmation" :type="showPasswords ? 'text' : 'password'" v-bind="f" autocomplete="new-password" maxlength="200" />
                        </Field>
                    </form>
                    <template #footer>
                        <button type="button" class="mr-auto inline-flex items-center gap-1.5 text-[13px] font-medium text-body hover:text-ink" :aria-pressed="showPasswords" @click="showPasswords = !showPasswords">
                            <component :is="showPasswords ? EyeOff : Eye" class="size-4" /> {{ showPasswords ? 'Hide passwords' : 'Show passwords' }}
                        </button>
                        <Button type="submit" form="password-form" variant="primary" :loading="passwordForm.processing"
                                :disabled="!passwordForm.current_password || !passwordForm.password || !passwordForm.password_confirmation">Change password</Button>
                    </template>
                </Card>
            </div>

            <Card title="Your access">
                <div class="flex items-center gap-3">
                    <Avatar :name="profile.name" size="lg" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ profile.name }}</p>
                        <p class="truncate text-[13px] text-muted">{{ profile.email }}</p>
                    </div>
                </div>
                <dl class="mt-5 space-y-4 text-[13px]">
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Role</dt>
                        <dd class="mt-1"><Badge :tone="profile.is_super_admin ? 'dark' : 'neutral'"><ShieldCheck v-if="profile.is_super_admin" class="size-3" aria-hidden="true" />{{ profile.role_label }}</Badge></dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Agencies</dt>
                        <dd class="mt-1 text-ink">
                            <template v-if="profile.is_super_admin">All agency websites</template>
                            <ul v-else-if="profile.agencies.length" class="space-y-1"><li v-for="name in profile.agencies" :key="name">{{ name }}</li></ul>
                            <span v-else class="text-muted">None assigned yet</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Last sign-in</dt>
                        <dd class="mt-1 text-ink">{{ profile.last_login_at ? timeAgo(profile.last_login_at) : '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Member since</dt>
                        <dd class="mt-1 text-ink">{{ formatDate(profile.created_at) }}</dd>
                    </div>
                </dl>
            </Card>
        </div>
    </AdminLayout>
</template>
