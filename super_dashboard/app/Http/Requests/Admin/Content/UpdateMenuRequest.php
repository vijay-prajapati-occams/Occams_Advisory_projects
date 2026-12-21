<?php

namespace App\Http\Requests\Admin\Content;

use App\Actions\Content\SaveMenu;
use App\Models\NavigationItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'content.manage']);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $agencyId = $this->route('agency')->getKey();

        return [
            'items' => ['present', 'array', 'max:'.SaveMenu::MAX_ITEMS],
            'items.*.label' => ['required', 'string', 'max:60'],
            'items.*.type' => ['required', Rule::in(NavigationItem::TYPES)],
            // A page target must be a (non-deleted) page of THIS agency.
            'items.*.website_page_id' => [
                'nullable', 'required_if:items.*.type,page', 'integer',
                Rule::exists('website_pages', 'id')->where('agency_id', $agencyId)->whereNull('deleted_at'),
            ],
            'items.*.url' => ['nullable', 'required_if:items.*.type,url', 'string', 'max:500', 'regex:'.NavigationItem::URL_PATTERN],
            'items.*.open_in_new_tab' => ['sometimes', 'boolean'],
            'items.*.is_visible' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'items.max' => 'A menu can have at most '.SaveMenu::MAX_ITEMS.' links.',
            'items.*.label.required' => 'Give this link a label.',
            'items.*.website_page_id.required_if' => 'Choose the page this link opens.',
            'items.*.website_page_id.exists' => 'Choose a page of this website.',
            'items.*.url.required_if' => 'Enter the address this link opens.',
            'items.*.url.regex' => 'Enter a full address starting with https:// (or http://), or a path on this website starting with /.',
        ];
    }

    /** @return list<array<string, mixed>> */
    public function items(): array
    {
        return array_values($this->validated('items') ?? []);
    }
}
