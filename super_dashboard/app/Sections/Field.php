<?php

namespace App\Sections;

/**
 * Tiny builder for section field definitions. A field is a plain array so it can be
 * sent to the page-builder UI unchanged.
 *
 * Supported types: text, textarea, richtext, link, image, video_file, video_embed,
 * select, toggle, number, repeater, packages, destinations, destination.
 */
final class Field
{
    public static function text(string $key, string $label, int $max = 255, string $default = '', ?string $help = null): array
    {
        return self::make('text', $key, $label, $default, $help, ['max' => $max]);
    }

    public static function textarea(string $key, string $label, int $max = 1000, string $default = '', ?string $help = null): array
    {
        return self::make('textarea', $key, $label, $default, $help, ['max' => $max]);
    }

    public static function richText(string $key, string $label, ?string $help = null): array
    {
        return self::make('richtext', $key, $label, '', $help, ['max' => 20000]);
    }

    /** Site-relative path ("/packages") or absolute http(s)/mailto/tel URL. */
    public static function link(string $key, string $label, string $default = '', ?string $help = null): array
    {
        return self::make('link', $key, $label, $default, $help, ['max' => 500]);
    }

    /** Stores a media_assets.id. */
    public static function image(string $key, string $label, ?string $help = null): array
    {
        return self::make('image', $key, $label, null, $help);
    }

    public static function videoFile(string $key, string $label, ?string $help = null): array
    {
        return self::make('video_file', $key, $label, '', $help, ['max' => 500]);
    }

    public static function videoEmbed(string $key, string $label, ?string $help = null): array
    {
        return self::make('video_embed', $key, $label, '', $help, ['max' => 500]);
    }

    /** @param array<string, string> $options */
    public static function select(string $key, string $label, array $options, ?string $default = null, ?array $showWhen = null): array
    {
        return self::make('select', $key, $label, $default ?? array_key_first($options), null, [
            'options' => $options,
            'show_when' => $showWhen,
        ]);
    }

    public static function toggle(string $key, string $label, bool $default = false): array
    {
        return self::make('toggle', $key, $label, $default);
    }

    public static function number(string $key, string $label, int $min = 0, int $max = 100, ?int $default = null): array
    {
        return self::make('number', $key, $label, $default, null, ['min' => $min, 'max' => $max]);
    }

    /** @param list<array<string, mixed>> $fields */
    public static function repeater(string $key, string $label, array $fields, int $min = 0, int $max = 12, ?string $itemLabel = null): array
    {
        return self::make('repeater', $key, $label, [], null, [
            'fields' => $fields,
            'min' => $min,
            'max' => $max,
            'item_label' => $itemLabel,
        ]);
    }

    /** List of travel_packages.id assigned to the agency. */
    public static function packages(string $key, string $label, ?array $showWhen = null): array
    {
        return self::make('packages', $key, $label, [], null, ['show_when' => $showWhen]);
    }

    /** List of destinations.id assigned to the agency. */
    public static function destinations(string $key, string $label, ?array $showWhen = null): array
    {
        return self::make('destinations', $key, $label, [], null, ['show_when' => $showWhen]);
    }

    public static function destination(string $key, string $label, ?array $showWhen = null): array
    {
        return self::make('destination', $key, $label, null, null, ['show_when' => $showWhen]);
    }

    private static function make(string $type, string $key, string $label, mixed $default, ?string $help = null, array $extra = []): array
    {
        return array_filter([
            'type' => $type,
            'key' => $key,
            'label' => $label,
            'help' => $help,
            ...$extra,
        ], fn ($value) => $value !== null) + ['default' => $default];
    }
}
