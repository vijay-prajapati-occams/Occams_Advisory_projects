<?php

namespace App\Http\Requests\Admin\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

/**
 * Base for every write to the global (non-tenant) catalogue: destinations, countries, categories and master packages.
 * Restricted admins without `catalog.manage` are rejected with a 403 before validation runs.
 */
abstract class CatalogRequest extends FormRequest
{
    public const string SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public function authorize(): bool
    {
        return $this->user()->can('catalog.manage');
    }

    /**
     * Master catalogue records are shown on every agency website, so they may only use images
     * from the shared library (agency_id NULL) – never one agency's private upload.
     */
    protected static function sharedImage(): Exists
    {
        return Rule::exists('media_assets', 'id')->whereNull('agency_id')->whereNull('deleted_at')->where('kind', 'image');
    }

    /** Trimmed plain text, or NULL when empty. Catalogue text is rendered escaped, so markup is dropped here. */
    protected static function text(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        // Removes real tags (<b>, </p>, <script …>) but keeps text such as "children <12 years".
        $value = trim((string) preg_replace('/<\/?[a-zA-Z!][^>]*>/', '', (string) $value));

        return $value === '' ? null : $value;
    }

    /**
     * A clean list of non-empty, unique strings.
     *
     * @return list<string>
     */
    protected static function lines(mixed $values): array
    {
        return collect(is_array($values) ? $values : [])
            ->map(fn ($value) => self::text($value))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
