<?php

namespace App\Http\Requests\Admin\Platform;

use App\Models\NotificationSetting;
use App\Support\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('settings.manage');
    }

    protected function prepareForValidation(): void
    {
        $notifications = (array) $this->input('notifications', []);

        // Recipients are compared case-insensitively, so normalise before the "distinct" rule runs.
        foreach ($notifications as $event => $setting) {
            if (is_array($setting) && is_array($setting['recipients'] ?? null)) {
                $notifications[$event]['recipients'] = array_values(array_map(
                    fn ($email) => is_string($email) ? mb_strtolower(trim($email)) : $email,
                    $setting['recipients'],
                ));
            }
        }

        $this->merge([
            'notifications' => $notifications,
            'support_email' => is_string($this->input('support_email')) ? (mb_strtolower(trim($this->input('support_email'))) ?: null) : $this->input('support_email'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [
            'platform_name' => ['required', 'string', 'min:2', 'max:80'],
            'support_email' => ['nullable', 'string', 'email:rfc', 'max:190'],
            'default_currency' => ['required', 'string', Rule::in(Money::CURRENCIES)],
            'new_sites_demo' => ['required', 'boolean'],
            'notifications' => ['required', 'array:'.implode(',', array_keys(NotificationSetting::LEAD_EVENTS))],
        ];

        foreach (array_keys(NotificationSetting::LEAD_EVENTS) as $event) {
            $rules["notifications.$event"] = ['required', 'array:enabled,recipients'];
            $rules["notifications.$event.enabled"] = ['required', 'boolean'];
            $rules["notifications.$event.recipients"] = ['present', 'array', 'max:10'];
            $rules["notifications.$event.recipients.*"] = ['required', 'string', 'email:rfc', 'max:190', 'distinct'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'default_currency.in' => 'Choose one of the supported currencies.',
            'notifications.*.recipients.max' => 'Add at most 10 extra recipients per event.',
            'notifications.*.recipients.*.email' => ':input is not a valid e-mail address.',
            'notifications.*.recipients.*.distinct' => ':input is listed more than once.',
        ];
    }
}
