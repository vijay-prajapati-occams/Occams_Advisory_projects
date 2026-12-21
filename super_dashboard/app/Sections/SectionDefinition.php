<?php

namespace App\Sections;

use App\Enums\SectionType;
use App\Support\HtmlSanitizer;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

final class SectionDefinition
{
    /** @param list<array<string, mixed>> $fields */
    public function __construct(
        public readonly SectionType $type,
        public readonly string $description,
        public readonly string $icon,
        public readonly array $fields,
    ) {}

    /** @return array<string, mixed> */
    public function defaults(): array
    {
        $defaults = [];

        foreach ($this->fields as $field) {
            $defaults[$field['key']] = $field['default'];
        }

        return $defaults;
    }

    /**
     * Validation rules for a data payload nested under $prefix (e.g. "data").
     *
     * @return array<string, mixed>
     */
    public function rules(string $prefix = 'data'): array
    {
        $rules = [$prefix => ['present', 'array']];

        foreach ($this->fields as $field) {
            $rules += $this->fieldRules($field, "$prefix.{$field['key']}");
        }

        return $rules;
    }

    /**
     * Drop unknown keys, coerce types and neutralise markup. Run AFTER validation.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function sanitize(array $data): array
    {
        $clean = [];

        foreach ($this->fields as $field) {
            $clean[$field['key']] = $this->sanitizeField($field, $data[$field['key']] ?? $field['default']);
        }

        return $clean;
    }

    /**
     * Every media id referenced by the given (sanitised) data.
     *
     * @param  array<string, mixed>  $data
     * @return list<int>
     */
    public function mediaIds(array $data): array
    {
        $ids = [];

        foreach ($this->fields as $field) {
            $value = $data[$field['key']] ?? null;

            if ($field['type'] === 'image' && $value) {
                $ids[] = (int) $value;
            }

            if ($field['type'] === 'repeater' && is_array($value)) {
                foreach ($value as $row) {
                    foreach ($field['fields'] as $sub) {
                        if ($sub['type'] === 'image' && ! empty($row[$sub['key']])) {
                            $ids[] = (int) $row[$sub['key']];
                        }
                    }
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'label' => $this->type->label(),
            'description' => $this->description,
            'icon' => $this->icon,
            'fields' => $this->fields,
            'defaults' => $this->defaults(),
        ];
    }

    private function fieldRules(array $field, string $path): array
    {
        $max = $field['max'] ?? null;

        return match ($field['type']) {
            'text', 'textarea' => [$path => ['nullable', 'string', 'max:'.$max]],
            'richtext' => [$path => ['nullable', 'string', 'max:'.$max]],
            'link' => [$path => ['nullable', 'string', 'max:'.$max, 'regex:#^(/(?!/)|https?://|mailto:|tel:|\#)#i']],
            'video_file' => [$path => ['nullable', 'string', 'max:'.$max, 'regex:#^(https://|/(?!/))[^\s"<>]+\.(mp4|webm)(\?[^\s"<>]*)?$#i']],
            'video_embed' => [$path => ['nullable', 'string', 'max:'.$max, 'regex:#^https://(www\.)?(youtube\.com/watch\?v=|youtu\.be/|vimeo\.com/)[\w\-?=&/]+$#i']],
            'image', 'destination' => [$path => ['nullable', 'integer', 'min:1']],
            'select' => [$path => ['nullable', 'string', Rule::in(array_map('strval', array_keys($field['options'])))]],
            'toggle' => [$path => ['nullable', 'boolean']],
            'number' => [$path => ['nullable', 'integer', 'min:'.$field['min'], 'max:'.$field['max']]],
            'packages', 'destinations' => [
                $path => ['nullable', 'array', 'max:24'],
                "$path.*" => ['integer', 'min:1'],
            ],
            'repeater' => $this->repeaterRules($field, $path),
            default => [],
        };
    }

    private function repeaterRules(array $field, string $path): array
    {
        $rules = [$path => ['nullable', 'array', 'min:'.$field['min'], 'max:'.$field['max']]];

        foreach ($field['fields'] as $sub) {
            $rules += $this->fieldRules($sub, "$path.*.{$sub['key']}");
        }

        return $rules;
    }

    private function sanitizeField(array $field, mixed $value): mixed
    {
        return match ($field['type']) {
            'text' => $this->plain($value, singleLine: true),
            'textarea' => $this->plain($value),
            'richtext' => HtmlSanitizer::clean(is_string($value) ? $value : ''),
            'link', 'video_file', 'video_embed' => is_string($value) ? trim($value) : '',
            'image', 'destination' => ($value !== null && $value !== '' && (int) $value > 0) ? (int) $value : null,
            'select' => array_key_exists((string) $value, $field['options']) ? (string) $value : $field['default'],
            'toggle' => filter_var($value, FILTER_VALIDATE_BOOL),
            'number' => ($value === null || $value === '') ? $field['default'] : (int) $value,
            'packages', 'destinations' => array_values(array_unique(array_map('intval', Arr::wrap($value)))),
            'repeater' => $this->sanitizeRows($field, $value),
            default => null,
        };
    }

    private function sanitizeRows(array $field, mixed $rows): array
    {
        if (! is_array($rows)) {
            return [];
        }

        $clean = [];

        foreach (array_slice(array_values($rows), 0, $field['max']) as $row) {
            if (! is_array($row)) {
                continue;
            }

            $item = [];
            foreach ($field['fields'] as $sub) {
                $item[$sub['key']] = $this->sanitizeField($sub, $row[$sub['key']] ?? $sub['default']);
            }
            $clean[] = $item;
        }

        return $clean;
    }

    /** Plain text only – tags are stripped; Blade escapes on output as a second layer. */
    private function plain(mixed $value, bool $singleLine = false): string
    {
        $text = trim(strip_tags(is_scalar($value) ? (string) $value : ''));

        return $singleLine ? preg_replace('/\s+/u', ' ', $text) : $text;
    }
}
