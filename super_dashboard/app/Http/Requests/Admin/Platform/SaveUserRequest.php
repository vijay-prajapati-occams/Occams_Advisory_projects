<?php

namespace App\Http\Requests\Admin\Platform;

use App\Enums\RoleSlug;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Create / update a dashboard user. Role and self-protection rules are enforced by App\Actions\Users\UserGuard. */
class SaveUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('users.manage');
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var User|null $target */
        $target = $this->route('user');

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($target?->getKey())],
            'job_title' => ['nullable', 'string', 'max:120'],
            'role' => ['required', Rule::enum(RoleSlug::class)],
            'is_active' => ['required', 'boolean'],
            // Required for a new account, optional (= keep the current one) when editing.
            'password' => [$target ? 'nullable' : 'required', 'string', 'max:200', Password::defaults()],
            'agency_ids' => ['nullable', 'array', 'max:500'],
            'agency_ids.*' => ['integer', 'distinct', Rule::exists('agencies', 'id')->whereNull('deleted_at')],
            'permissions' => ['nullable', 'array', 'max:60'],
            'permissions.*' => ['string', 'distinct', Rule::in(Permissions::slugs())],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Another user already has this e-mail address.',
            'agency_ids.*.exists' => 'One of the selected agencies no longer exists.',
            'permissions.*.in' => 'One of the selected permissions is not valid.',
        ];
    }
}
