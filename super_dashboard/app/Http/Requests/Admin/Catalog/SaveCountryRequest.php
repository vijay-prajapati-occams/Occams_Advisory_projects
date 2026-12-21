<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Actions\Catalog\UniqueSlug;
use App\Models\Country;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveCountryRequest extends CatalogRequest
{
    public const array CONTINENTS = ['Africa', 'Antarctica', 'Asia', 'Europe', 'North America', 'Oceania', 'South America'];

    protected function prepareForValidation(): void
    {
        $this->merge([
            'iso2' => Str::upper(trim((string) $this->input('iso2'))),
            'currency_code' => filled($this->input('currency_code')) ? Str::upper(trim((string) $this->input('currency_code'))) : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Country|null $country */
        $country = $this->route('country');

        return [
            'name' => ['required', 'string', 'min:2', 'max:120', Rule::unique('countries', 'name')->ignore($country?->id)],
            'iso2' => ['required', 'string', 'size:2', 'regex:/^[A-Z]{2}$/', Rule::unique('countries', 'iso2')->ignore($country?->id)],
            'continent' => ['nullable', Rule::in(self::CONTINENTS)],
            'currency_code' => ['nullable', 'string', 'regex:/^[A-Z]{3}$/'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['iso2' => 'ISO code', 'currency_code' => 'currency code'];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This country already exists.',
            'iso2.regex' => 'Use the two-letter ISO 3166 code, e.g. AE.',
            'iso2.size' => 'Use the two-letter ISO 3166 code, e.g. AE.',
            'iso2.unique' => 'Another country already uses this ISO code.',
            'currency_code.regex' => 'Use the three-letter ISO 4217 code, e.g. AED.',
            'latitude.between' => 'Latitude must be between -90 and 90.',
            'longitude.between' => 'Longitude must be between -180 and 180.',
        ];
    }

    /** @return array<string, mixed> */
    public function payload(): array
    {
        $data = $this->validated();
        /** @var Country|null $country */
        $country = $this->route('country');
        $name = (string) self::text($data['name']);

        return [
            'name' => $name,
            // The slug follows the name unless the name is unchanged (keeps existing URLs stable).
            'slug' => $country !== null && $country->name === $name ? $country->slug : UniqueSlug::make(Country::class, $name, $country?->id),
            'iso2' => $data['iso2'],
            'continent' => $data['continent'] ?? null,
            'currency_code' => $data['currency_code'] ?? null,
            'latitude' => filled($data['latitude'] ?? null) ? round((float) $data['latitude'], 6) : null,
            'longitude' => filled($data['longitude'] ?? null) ? round((float) $data['longitude'], 6) : null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ];
    }
}
