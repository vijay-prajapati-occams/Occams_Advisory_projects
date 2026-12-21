<?php

namespace App\Http\Requests\Admin\Agency;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'agencies.update']);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return self::profileRules();
    }

    /**
     * Agency profile rules shared by the edit form, the wizard and the clone form.
     *
     * @return array<string, mixed>
     */
    public static function profileRules(bool $nameRequired = true): array
    {
        $phone = ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{5,40}$/'];

        return [
            'name' => [$nameRequired ? 'required' : 'nullable', 'string', 'min:2', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'short_description' => ['nullable', 'string', 'max:600'],
            'about' => ['nullable', 'string', 'max:6000'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'phone' => $phone,
            'whatsapp' => $phone,
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'social_links' => ['nullable', 'array:facebook,instagram,youtube,linkedin,twitter,tiktok'],
            'social_links.*' => ['nullable', 'url:http,https', 'max:300'],
            'business_hours' => ['nullable', 'array', 'max:10'],
            'business_hours.*.label' => ['required_with:business_hours.*.value', 'nullable', 'string', 'max:80'],
            'business_hours.*.value' => ['required_with:business_hours.*.label', 'nullable', 'string', 'max:80'],
            'is_demo' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + ( ) - only).',
            'whatsapp.regex' => 'Enter a valid WhatsApp number (digits, spaces, + ( ) - only).',
            'social_links.*.url' => 'Social links must be full URLs starting with https://',
        ];
    }

    /** Validated data with empty strings normalised to NULL and empty rows removed. */
    public function profile(): array
    {
        return self::normalise($this->validated());
    }

    public static function normalise(array $data): array
    {
        foreach (['tagline', 'short_description', 'about', 'email', 'phone', 'whatsapp', 'address', 'city', 'state', 'country'] as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = filled($data[$key]) ? trim(strip_tags((string) $data[$key])) : null;
            }
        }

        if (array_key_exists('name', $data) && $data['name'] !== null) {
            $data['name'] = trim(strip_tags((string) $data['name']));
        }

        if (array_key_exists('social_links', $data)) {
            $data['social_links'] = array_filter((array) $data['social_links'], 'filled') ?: null;
        }

        if (array_key_exists('business_hours', $data)) {
            $data['business_hours'] = array_values(array_filter(
                (array) $data['business_hours'],
                fn ($row) => is_array($row) && filled($row['label'] ?? null) && filled($row['value'] ?? null),
            )) ?: null;
        }

        return $data;
    }
}
