<?php

namespace App\Http\Requests\Admin\Content;

use App\Actions\Content\PageManager;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'content.manage']);
    }

    protected function prepareForValidation(): void
    {
        // An empty slug is derived from the title; anything typed is kept as-is so reserved names are reported, not silently altered.
        $title = trim(strip_tags((string) $this->input('title')));
        $slug = trim((string) $this->input('slug'));

        $this->merge([
            'title' => $title,
            'slug' => mb_strtolower($slug !== '' ? trim($slug, '/ ') : Str::slug($title)),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'slug' => self::slugRules($this->route('agency')->getKey()),
        ];
    }

    /**
     * Shared by the create form and the page settings drawer.
     *
     * @return list<mixed>
     */
    public static function slugRules(int $agencyId, ?int $ignorePageId = null): array
    {
        return [
            'bail', 'required', 'string', 'max:80',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (PageManager::isReserved((string) $value)) {
                    $fail("\"$value\" is reserved by the website and cannot be used as a page address.");
                }
            },
            'regex:'.PageManager::SLUG_PATTERN,
            // Deleted pages release their slug, so every remaining row is a real conflict.
            Rule::unique('website_pages', 'slug')->where('agency_id', $agencyId)->ignore($ignorePageId),
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return self::slugMessages();
    }

    /** @return array<string, string> */
    public static function slugMessages(): array
    {
        return [
            'slug.required' => 'Enter a page address (or a title it can be derived from).',
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens only, e.g. "group-tours".',
            'slug.unique' => 'Another page of this website already uses this address.',
        ];
    }
}
