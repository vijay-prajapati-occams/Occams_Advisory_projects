<?php

namespace App\Themes;

/**
 * Self-hosted typefaces an agency can choose in the Branding Manager.
 * Each has its own small CSS entry (resources/css/fonts/<key>.css) that is only loaded
 * when a website actually overrides its theme's default fonts.
 */
final class FontCatalog
{
    /** key => [label, CSS font-family, generic fallback, suggested use] */
    public const array FONTS = [
        'fraunces' => ['Fraunces', "'Fraunces Variable'", 'serif', 'display'],
        'instrument-serif' => ['Instrument Serif', "'Instrument Serif'", 'serif', 'display'],
        'bricolage-grotesque' => ['Bricolage Grotesque', "'Bricolage Grotesque Variable'", 'sans-serif', 'display'],
        'sora' => ['Sora', "'Sora Variable'", 'sans-serif', 'display'],
        'plus-jakarta-sans' => ['Plus Jakarta Sans', "'Plus Jakarta Sans Variable'", 'sans-serif', 'both'],
        'manrope' => ['Manrope', "'Manrope Variable'", 'sans-serif', 'body'],
        'dm-sans' => ['DM Sans', "'DM Sans Variable'", 'sans-serif', 'body'],
        'instrument-sans' => ['Instrument Sans', "'Instrument Sans Variable'", 'sans-serif', 'body'],
        'inter' => ['Inter', "'Inter Variable'", 'sans-serif', 'body'],
    ];

    public static function exists(?string $key): bool
    {
        return $key !== null && isset(self::FONTS[$key]);
    }

    /** Full CSS font stack for a catalogue key. */
    public static function stack(string $key): string
    {
        [, $family, $fallback] = self::FONTS[$key];

        return $family.', '.($fallback === 'serif' ? "Georgia, 'Times New Roman', serif" : 'system-ui, -apple-system, sans-serif');
    }

    /** @return list<array{value: string, label: string, use: string, stack: string}> */
    public static function options(): array
    {
        $options = [];

        foreach (self::FONTS as $key => [$label, , , $use]) {
            $options[] = ['value' => $key, 'label' => $label, 'use' => $use, 'stack' => self::stack($key)];
        }

        return $options;
    }
}
