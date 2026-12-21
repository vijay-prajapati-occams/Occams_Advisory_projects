<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Actions\Catalog\UniqueSlug;
use App\Models\PackageCategory;
use App\Sections\SectionRegistry;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends CatalogRequest
{
    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        $this->merge(['slug' => filled($slug) ? Str::lower(trim((string) $slug)) : null]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var PackageCategory|null $category */
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'min:2', 'max:80', Rule::unique('package_categories', 'name')->ignore($category?->id)],
            'slug' => ['nullable', 'string', 'max:100', 'regex:'.self::SLUG_PATTERN, Rule::unique('package_categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            // A legacy icon that is no longer offered may be kept, but not newly chosen.
            'icon' => ['nullable', 'string', Rule::in(array_filter([...SectionRegistry::ICONS, $category?->icon]))],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'A category with this name already exists.',
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens only (e.g. city-break).',
            'slug.unique' => 'Another category already uses this URL slug.',
            'icon.in' => 'Choose one of the available icons.',
        ];
    }

    /** @return array<string, mixed> */
    public function payload(): array
    {
        $data = $this->validated();
        /** @var PackageCategory|null $category */
        $category = $this->route('category');
        $name = (string) self::text($data['name']);

        return [
            'name' => $name,
            'slug' => $data['slug'] ?? UniqueSlug::make(PackageCategory::class, $name, $category?->id, max: 100),
            'description' => self::text($data['description'] ?? null),
            'icon' => $data['icon'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ];
    }
}
