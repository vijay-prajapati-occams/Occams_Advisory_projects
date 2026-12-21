<?php

namespace App\Services\Import;

use App\Http\Requests\Admin\Agency\UpdateAgencyRequest;
use App\Models\Destination;
use App\Models\Theme;
use App\Themes\ThemeTokens;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Parses and validates a bulk agency CSV. Every row is checked with the same rules as the wizard;
 * nothing is created here – the result is a list of rows that are either ready or carry errors.
 */
class AgencyCsvParser
{
    public const int MAX_ROWS = 200;

    /** Column => description (also drives the downloadable template). */
    public const array COLUMNS = [
        'name' => 'Agency name (required)',
        'destinations' => 'Destination names or slugs separated by | – first is primary (required)',
        'theme' => 'luxe-voyage | nova-travel | explore-wild | atlas-elite (default: luxe-voyage)',
        'subdomain' => 'Preferred web address, letters/numbers/hyphens (optional)',
        'tagline' => 'Optional',
        'short_description' => 'Optional',
        'email' => 'Optional',
        'phone' => 'Optional',
        'whatsapp' => 'Optional',
        'address' => 'Optional',
        'city' => 'Optional',
        'state' => 'Optional',
        'country' => 'Optional',
        'primary_color' => 'Hex colour e.g. #0f2440 (optional)',
        'secondary_color' => 'Hex colour (optional)',
        'accent_color' => 'Hex colour (optional)',
        'publish' => 'yes / no (default: no)',
        'demo' => 'yes / no (default: yes – hidden from search engines)',
    ];

    /**
     * @return array{rows: list<array{line: int, data: array<string, mixed>, errors: list<string>}>, errors: list<string>}
     */
    public function parse(string $contents): array
    {
        $contents = preg_replace('/^\xEF\xBB\xBF/', '', $contents);          // strip UTF-8 BOM
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', (string) $contents), fn ($line) => trim($line) !== ''));

        if (count($lines) < 2) {
            return ['rows' => [], 'errors' => ['The file needs a header row and at least one agency.']];
        }

        $delimiter = substr_count($lines[0], ';') > substr_count($lines[0], ',') ? ';' : ',';
        $header = array_map(fn ($h) => Str::snake(trim(mb_strtolower((string) $h))), str_getcsv(array_shift($lines), $delimiter, '"', ''));

        $unknown = array_diff(array_filter($header), array_keys(self::COLUMNS));
        $errors = [];

        if (! in_array('name', $header, true) || ! in_array('destinations', $header, true)) {
            return ['rows' => [], 'errors' => ['The header row must contain at least the columns "name" and "destinations".']];
        }
        if ($unknown) {
            $errors[] = 'Ignored unknown columns: '.implode(', ', $unknown).'.';
        }
        if (count($lines) > self::MAX_ROWS) {
            return ['rows' => [], 'errors' => ['A file may contain at most '.self::MAX_ROWS.' agencies. Split it into several files.']];
        }

        $themes = Theme::query()->where('is_active', true)->pluck('id', 'key');
        $destinations = Destination::query()->where('is_active', true)->get(['id', 'name', 'slug']);
        $rows = [];
        $seenNames = [];

        foreach ($lines as $index => $line) {
            $values = str_getcsv($line, $delimiter, '"', '');
            $raw = [];
            foreach ($header as $position => $column) {
                if (isset(self::COLUMNS[$column])) {
                    $raw[$column] = isset($values[$position]) ? trim((string) $values[$position]) : '';
                }
            }

            $rows[] = $this->row($index + 2, $raw, $themes, $destinations, $seenNames);
        }

        return ['rows' => $rows, 'errors' => $errors];
    }

    public function template(): string
    {
        $header = implode(',', array_keys(self::COLUMNS));
        $example = ['Sample Sunrise Tours', 'dubai|thailand', 'nova-travel', 'sunrise-tours', 'Bright holidays made simple', 'Family holidays to Dubai and Thailand.', 'hello@sunrise.example', '+971 4 555 0123', '', '', 'Dubai', '', 'United Arab Emirates', '#0a66c2', '#e9f3fc', '#ff7a45', 'no', 'yes'];

        return $header."\n".implode(',', array_map(fn ($v) => str_contains($v, ',') ? '"'.$v.'"' : $v, $example))."\n";
    }

    private function row(int $line, array $raw, $themes, $destinations, array &$seenNames): array
    {
        $errors = [];

        // Destinations: accept names or slugs.
        $destinationIds = [];
        foreach (array_filter(array_map('trim', explode('|', $raw['destinations'] ?? ''))) as $token) {
            $match = $destinations->first(fn ($d) => $d->slug === Str::slug($token) || mb_strtolower($d->name) === mb_strtolower($token));
            $match ? $destinationIds[] = $match->id : $errors[] = "Unknown destination \"$token\".";
        }

        $themeKey = ($raw['theme'] ?? '') !== '' ? Str::slug($raw['theme']) : 'luxe-voyage';
        if (! isset($themes[$themeKey])) {
            $errors[] = "Unknown theme \"{$raw['theme']}\".";
        }

        $tokens = [];
        foreach (['primary', 'secondary', 'accent'] as $key) {
            $value = $raw[$key.'_color'] ?? '';
            if ($value === '') {
                continue;
            }
            ($hex = ThemeTokens::normalizeHex($value)) ? $tokens[$key] = $hex : $errors[] = "Invalid $key colour \"$value\" (use #rrggbb).";
        }
        // A custom primary colour also drives the header, footer and buttons unless stated otherwise.
        if (isset($tokens['primary'])) {
            $tokens += ['header' => $tokens['primary'], 'footer' => $tokens['primary']];
        }
        if (isset($tokens['accent'])) {
            $tokens += ['button' => $tokens['accent']];
        }

        $data = [
            'name' => $raw['name'] ?? '',
            'slug' => ($raw['subdomain'] ?? '') !== '' ? Str::slug($raw['subdomain']) : null,
            'tagline' => $raw['tagline'] ?? null,
            'short_description' => $raw['short_description'] ?? null,
            'email' => $raw['email'] ?? null,
            'phone' => $raw['phone'] ?? null,
            'whatsapp' => $raw['whatsapp'] ?? null,
            'address' => $raw['address'] ?? null,
            'city' => $raw['city'] ?? null,
            'state' => $raw['state'] ?? null,
            'country' => $raw['country'] ?? null,
            'destination_ids' => array_values(array_unique($destinationIds)),
            'theme_id' => $themes[$themeKey] ?? null,
            'theme' => $themeKey,
            'tokens' => $tokens,
            'publish' => $this->truthy($raw['publish'] ?? '', false),
            'is_demo' => $this->truthy($raw['demo'] ?? '', true),
        ];

        $validator = Validator::make(array_map(fn ($v) => $v === '' ? null : $v, $data), [
            ...UpdateAgencyRequest::profileRules(),
            'destination_ids' => ['required', 'array', 'min:1'],
        ], [
            'name.required' => 'Agency name is required.',
            'destination_ids.required' => 'At least one valid destination is required.',
            'email.email' => 'The e-mail address is not valid.',
        ]);

        $errors = [...$errors, ...$validator->errors()->all()];

        $key = mb_strtolower(trim($data['name']));
        if ($key !== '' && isset($seenNames[$key])) {
            $errors[] = "Duplicate of line {$seenNames[$key]} (same agency name).";
        }
        $seenNames[$key] ??= $line;

        return ['line' => $line, 'data' => $data, 'errors' => array_values(array_unique($errors))];
    }

    private function truthy(string $value, bool $default): bool
    {
        $value = mb_strtolower(trim($value));

        return $value === '' ? $default : in_array($value, ['1', 'yes', 'y', 'true', 'published', 'live'], true);
    }
}
