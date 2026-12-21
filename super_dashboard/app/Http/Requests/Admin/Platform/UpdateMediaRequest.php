<?php

namespace App\Http\Requests\Admin\Platform;

use App\Models\MediaAsset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Editable metadata of a media asset. Authorisation (agency access / shared library) happens in the controller. */
class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('media.manage');
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('folder'))) {
            $this->merge(['folder' => trim(mb_strtolower(preg_replace('#/+#', '/', $this->input('folder'))), "/ \t")]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:200'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'caption' => ['nullable', 'string', 'max:500'],
            'credit' => ['nullable', 'string', 'max:500'],
            'folder' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9][a-z0-9\/_-]*$/', Rule::notIn([MediaAsset::WIZARD_FOLDER])],
            'tags' => ['nullable', 'array', 'max:20'],
            'tags.*' => ['string', 'max:40', 'distinct:ignore_case'],
        ];
    }

    public function messages(): array
    {
        return [
            'folder.regex' => 'Folders may contain letters, digits, hyphens, underscores and "/" for sub-folders.',
            'folder.not_in' => 'This folder name is reserved.',
            'tags.max' => 'Use at most 20 tags.',
        ];
    }

    /** Validated metadata with markup stripped and empty strings stored as NULL. */
    public function metadata(): array
    {
        $data = $this->validated();

        foreach (['title', 'alt_text', 'caption', 'credit'] as $key) {
            $data[$key] = filled($data[$key] ?? null) ? trim(strip_tags((string) $data[$key])) : null;
        }

        $tags = collect($data['tags'] ?? [])->map(fn ($tag) => trim(strip_tags((string) $tag)))->filter()->unique()->values()->all();
        $data['tags'] = $tags ?: null;

        return $data;
    }
}
