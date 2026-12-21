<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Models\Agency;
use App\Models\AgencyPackageOverride;
use App\Models\MediaAsset;
use App\Support\Money;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Per-agency overrides of a master package. Every field is optional: NULL / empty = inherit the master value.
 */
class SaveOverrideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'agencies.update']);
    }

    protected function prepareForValidation(): void
    {
        $normalised = [];

        // Empty strings mean "inherit" for every field.
        foreach (AgencyPackageOverride::FIELDS as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                $normalised[$field] = is_string($value) && trim($value) === '' ? null : $value;
            }
        }

        if (isset($normalised['currency'])) {
            $normalised['currency'] = Str::upper((string) $normalised['currency']);
        }

        $this->merge($normalised);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Agency $agency */
        $agency = $this->route('agency');

        return [
            'title' => ['nullable', 'string', 'min:3', 'max:200'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            // Showing the master price under another currency would misprice the package.
            'currency' => ['nullable', Rule::in(Money::CURRENCIES), 'prohibited_if:price,null'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'cover_media_id' => ['nullable', 'integer', function (string $attribute, mixed $value, Closure $fail) use ($agency): void {
                // The shared library plus this agency's own uploads – never another agency's files.
                if (! MediaAsset::query()->usableBy($agency)->where('kind', 'image')->whereKey((int) $value)->exists()) {
                    $fail('Choose an image from the shared library or from this agency\'s own uploads.');
                }
            }],
            'promo_label' => ['nullable', 'string', 'max:60'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return ['cover_media_id' => 'cover image', 'seo_title' => 'SEO title', 'seo_description' => 'SEO description', 'promo_label' => 'promo label'];
    }

    public function messages(): array
    {
        return ['currency.prohibited_if' => 'Set a price override before changing the currency.'];
    }

    /**
     * Only the override fields that were actually submitted, as plain text.
     *
     * @return array<string, mixed>
     */
    public function overrides(): array
    {
        $values = array_intersect_key($this->validated(), array_flip(AgencyPackageOverride::FIELDS));

        foreach (['title', 'short_description', 'description', 'promo_label', 'seo_title', 'seo_description'] as $field) {
            if (isset($values[$field])) {
                $text = trim((string) preg_replace('/<\/?[a-zA-Z!][^>]*>/', '', (string) $values[$field]));
                $values[$field] = $text === '' ? null : $text;
            }
        }

        return $values;
    }
}
