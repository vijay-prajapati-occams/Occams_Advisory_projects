<?php

namespace App\Http\Requests\Admin\Content;

use App\Models\AgencySettings;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeoRequest extends FormRequest
{
    /** Directives an agency may add to robots.txt (one per line). */
    private const string ROBOTS_LINE = '/^(#.*|(user-agent|allow|disallow|crawl-delay|sitemap|host|clean-param)\s*:\s*[\w\s:\/\-\.\*\$\?=&#]*)$/i';

    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'seo.manage']);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'seo_title' => ['nullable', 'string', 'max:120'],
            'use_title_suffix' => ['required', 'boolean'],
            'seo_title_suffix' => ['nullable', 'string', 'max:80'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'og_media_id' => ['nullable', 'integer', UpdatePageRequest::usableImage($this->route('agency')->getKey())],
            'robots' => ['required', 'string', Rule::in(array_keys(AgencySettings::ROBOTS_OPTIONS))],
            'package_indexing' => ['required', 'string', Rule::in(AgencySettings::PACKAGE_INDEXING)],
            'robots_txt_extra' => ['nullable', 'string', 'max:2000', function (string $attribute, mixed $value, Closure $fail): void {
                foreach (preg_split('/\R/', (string) $value) as $number => $line) {
                    if (trim($line) !== '' && ! preg_match(self::ROBOTS_LINE, trim($line))) {
                        $fail('Line '.($number + 1).' is not a valid robots.txt directive. Use lines such as "Disallow: /private" or "User-agent: Googlebot".');

                        return;
                    }
                }
            }],
        ];
    }

    /** Column values for agency_settings. */
    public function settings(): array
    {
        $data = $this->validated();
        $plain = fn (?string $value): ?string => ($value = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)))) === '' ? null : $value;

        $extra = collect(preg_split('/\R/', (string) ($data['robots_txt_extra'] ?? '')))
            ->map(fn (string $line) => trim($line))->filter(fn (string $line) => $line !== '')->implode("\n");

        return [
            'seo_title' => $plain($data['seo_title'] ?? null),
            // "" switches the suffix off; NULL falls back to the agency name (see SeoBuilder::withSuffix).
            'seo_title_suffix' => $data['use_title_suffix'] ? $plain($data['seo_title_suffix'] ?? null) : '',
            'seo_description' => $plain($data['seo_description'] ?? null),
            'og_media_id' => $data['og_media_id'] ?? null,
            'robots' => $data['robots'],
            'package_indexing' => $data['package_indexing'],
            'robots_txt_extra' => $extra === '' ? null : $extra,
        ];
    }
}
