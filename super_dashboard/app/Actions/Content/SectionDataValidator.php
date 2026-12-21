<?php

namespace App\Actions\Content;

use App\Enums\SectionType;
use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\MediaAsset;
use App\Sections\SectionDefinition;
use App\Sections\SectionRegistry;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator as ValidatorInstance;

/**
 * The single gate every page-builder payload passes through before it is stored.
 *
 *  1. validates the payload against the section's schema (SectionDefinition::rules)
 *  2. checks that every referenced record is one THIS agency may use
 *     (media: own uploads + shared library; packages / destinations: its own assignments)
 *  3. returns the data sanitised by the schema (unknown keys dropped, markup neutralised)
 *
 * Errors are keyed by field path ("data.slides.0.cta_url") so the schema form can show them inline.
 */
class SectionDataValidator
{
    /** Field types stored as strings: an empty input means "empty", not "reset to the schema default". */
    private const array STRING_TYPES = ['text', 'textarea', 'richtext', 'link', 'video_file', 'video_embed'];

    public function __construct(private readonly SectionRegistry $registry) {}

    /**
     * @return array<string, mixed> clean data, safe to store
     *
     * @throws ValidationException
     */
    public function validate(Agency $agency, SectionType|string $type, mixed $data, string $prefix = 'data'): array
    {
        $definition = $this->registry->get($type);
        $data = is_array($data) ? $data : [];

        $validator = Validator::make([$prefix => $data], $definition->rules($prefix), $this->messages($definition, $prefix), $this->attributes($definition, $prefix));

        $validator->after(function (ValidatorInstance $validator) use ($agency, $definition, $data, $prefix): void {
            $this->checkReferences($validator, $agency, $definition, $data, $prefix);
        });

        $validator->validate();

        return $definition->sanitize($this->blankStrings($definition->fields, $data));
    }

    /** Every reference in the payload as [path => id], grouped by what it points to. */
    private function checkReferences(ValidatorInstance $validator, Agency $agency, SectionDefinition $definition, array $data, string $prefix): void
    {
        $references = ['image' => [], 'package' => [], 'destination' => []];
        $this->collect($definition->fields, $data, $prefix, $references);

        $errors = $validator->errors();
        $valid = fn (mixed $id): bool => is_numeric($id) && (int) $id > 0;

        if ($ids = array_filter($references['image'], $valid)) {
            $usable = MediaAsset::query()->usableBy($agency)->where('kind', 'image')
                ->whereIn('id', array_map('intval', $ids))->pluck('id')->flip();

            foreach ($ids as $path => $id) {
                if (! $usable->has((int) $id) && ! $errors->has($path)) {
                    $errors->add($path, 'This image is not available in the media library of this website. Choose another one.');
                }
            }
        }

        if ($ids = array_filter($references['package'], $valid)) {
            $assigned = AgencyPackage::query()->withoutGlobalScopes()->where('agency_id', $agency->getKey())
                ->whereIn('travel_package_id', array_map('intval', $ids))->pluck('travel_package_id')->flip();

            foreach ($ids as $path => $id) {
                // Reported on the list field itself (strip the trailing index).
                $field = preg_replace('/\.\d+$/', '', $path);
                if (! $assigned->has((int) $id) && ! $errors->has($field)) {
                    $errors->add($field, 'One or more selected packages are not assigned to this website.');
                }
            }
        }

        if ($ids = array_filter($references['destination'], $valid)) {
            $assigned = $agency->destinations()->whereIn('destinations.id', array_map('intval', $ids))->pluck('destinations.id')->flip();

            foreach ($ids as $path => $id) {
                $field = preg_replace('/\.\d+$/', '', $path);
                if (! $assigned->has((int) $id) && ! $errors->has($field)) {
                    $errors->add($field, 'Only destinations assigned to this website can be selected.');
                }
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $fields
     * @param  array{image: array<string, mixed>, package: array<string, mixed>, destination: array<string, mixed>}  $references
     */
    private function collect(array $fields, array $data, string $path, array &$references): void
    {
        foreach ($fields as $field) {
            $value = $data[$field['key']] ?? null;
            $at = "$path.{$field['key']}";

            if (in_array($field['type'], ['image', 'destination'], true) && $value !== null && $value !== '') {
                $references[$field['type']][$at] = $value;
            } elseif ($field['type'] === 'packages') {
                $this->collectList('package', $value, $at, $references);
            } elseif ($field['type'] === 'destinations') {
                $this->collectList('destination', $value, $at, $references);
            } elseif ($field['type'] === 'repeater') {
                $this->collectRows($field, $value, $at, $references);
            }
        }
    }

    private function collectList(string $kind, mixed $value, string $path, array &$references): void
    {
        foreach (is_array($value) ? array_values($value) : [] as $index => $id) {
            $references[$kind]["$path.$index"] = $id;
        }
    }

    private function collectRows(array $field, mixed $rows, string $path, array &$references): void
    {
        foreach (is_array($rows) ? array_values($rows) : [] as $index => $row) {
            if (is_array($row)) {
                $this->collect($field['fields'], $row, "$path.$index", $references);
            }
        }
    }

    /**
     * Empty strings reach us as NULL (ConvertEmptyStringsToNull). For string fields NULL must stay
     * "empty" – otherwise sanitize() would silently restore the schema default the editor just cleared.
     *
     * @param  list<array<string, mixed>>  $fields
     */
    private function blankStrings(array $fields, array $data): array
    {
        foreach ($fields as $field) {
            $key = $field['key'];

            if (in_array($field['type'], self::STRING_TYPES, true) && array_key_exists($key, $data) && $data[$key] === null) {
                $data[$key] = '';
            }

            if ($field['type'] === 'repeater' && is_array($data[$key] ?? null)) {
                $data[$key] = array_map(
                    fn ($row) => is_array($row) ? $this->blankStrings($field['fields'], $row) : $row,
                    array_values($data[$key]),
                );
            }
        }

        return $data;
    }

    /** Field labels instead of "data.slides.0.cta_url" in messages. @return array<string, string> */
    private function attributes(SectionDefinition $definition, string $prefix): array
    {
        $names = [];

        foreach ($definition->fields as $field) {
            $names["$prefix.{$field['key']}"] = mb_strtolower($field['label']);

            foreach ($field['fields'] ?? [] as $sub) {
                $names["$prefix.{$field['key']}.*.{$sub['key']}"] = mb_strtolower($sub['label']);
            }

            if (in_array($field['type'], ['packages', 'destinations'], true)) {
                $names["$prefix.{$field['key']}.*"] = mb_strtolower($field['label']);
            }
        }

        return $names;
    }

    /** Plain-language messages for the format rules. @return array<string, string> */
    private function messages(SectionDefinition $definition, string $prefix): array
    {
        $formats = [
            'link' => 'Enter a page path starting with / or a full https:// address (mailto: and tel: links also work).',
            'video_file' => 'Enter a direct https:// link to an .mp4 or .webm file.',
            'video_embed' => 'Enter a YouTube or Vimeo link starting with https://.',
        ];

        $messages = [
            'min.array' => 'Add at least :min item(s).',
            'max.array' => 'No more than :max items are allowed here.',
        ];

        foreach ($definition->fields as $field) {
            if (isset($formats[$field['type']])) {
                $messages["$prefix.{$field['key']}.regex"] = $formats[$field['type']];
            }

            foreach ($field['fields'] ?? [] as $sub) {
                if (isset($formats[$sub['type']])) {
                    $messages["$prefix.{$field['key']}.*.{$sub['key']}.regex"] = $formats[$sub['type']];
                }
            }
        }

        return $messages;
    }
}
