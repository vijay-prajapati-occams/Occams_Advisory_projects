<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Actions\Catalog\UniqueSlug;
use App\Models\Country;
use App\Models\Region;
use Illuminate\Validation\Rule;

class SaveRegionRequest extends CatalogRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Country $country */
        $country = $this->route('country');
        /** @var Region|null $region */
        $region = $this->route('region');

        return [
            'name' => [
                'required', 'string', 'min:2', 'max:120',
                Rule::unique('regions', 'name')->where('country_id', $country->id)->ignore($region?->id),
            ],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'This country already has a region with that name.'];
    }

    /** @return array{name: string, slug: string} */
    public function payload(): array
    {
        /** @var Country $country */
        $country = $this->route('country');
        /** @var Region|null $region */
        $region = $this->route('region');
        $name = (string) self::text($this->validated('name'));

        return [
            'name' => $name,
            'slug' => $region !== null && $region->name === $name
                ? $region->slug
                : UniqueSlug::make(Region::class, $name, $region?->id, ['country_id' => $country->id]),
        ];
    }
}
