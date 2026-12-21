<?php

namespace App\Themes;

/**
 * The validated colour-token configuration of an agency website.
 *
 * Tokens are plain #rrggbb values. Nothing user-supplied is ever written into CSS
 * without passing through this class, so the generated <style> block cannot be
 * used for CSS injection.
 */
final class ThemeTokens
{
    /** Token keys in the order the branding UI presents them. */
    public const array KEYS = ['primary', 'secondary', 'accent', 'header', 'footer', 'button', 'text', 'background'];

    public const array LABELS = [
        'primary' => 'Primary colour',
        'secondary' => 'Secondary colour',
        'accent' => 'Accent colour',
        'header' => 'Header colour',
        'footer' => 'Footer colour',
        'button' => 'Button colour',
        'text' => 'Text colour',
        'background' => 'Background colour',
    ];

    private const array FALLBACK = [
        'primary' => '#0f2742',
        'secondary' => '#f5efe4',
        'accent' => '#c8a45c',
        'header' => '#0f2742',
        'footer' => '#0b1c30',
        'button' => '#c8a45c',
        'text' => '#1c2430',
        'background' => '#ffffff',
    ];

    /** @param array<string, string> $colors */
    private function __construct(private readonly array $colors) {}

    /**
     * Layer agency overrides on top of the theme defaults, ignoring anything invalid.
     *
     * @param  array<string, mixed>  $themeDefaults
     * @param  array<string, mixed>  $overrides
     */
    public static function resolve(array $themeDefaults, array $overrides = []): self
    {
        return new self(array_merge(self::FALLBACK, self::sanitize($themeDefaults), self::sanitize($overrides)));
    }

    /**
     * Keep only known keys with valid hex values, normalised to lower-case #rrggbb.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, string>
     */
    public static function sanitize(array $input): array
    {
        $clean = [];

        foreach (self::KEYS as $key) {
            $value = $input[$key] ?? null;

            if (is_string($value) && ($hex = self::normalizeHex($value)) !== null) {
                $clean[$key] = $hex;
            }
        }

        return $clean;
    }

    /** Laravel validation rules for a token payload nested under $prefix. */
    public static function rules(string $prefix = 'tokens', bool $required = false): array
    {
        $rules = [$prefix => [$required ? 'required' : 'nullable', 'array:'.implode(',', self::KEYS)]];

        foreach (self::KEYS as $key) {
            $rules["$prefix.$key"] = [$required ? 'required' : 'nullable', 'string', 'regex:/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'];
        }

        return $rules;
    }

    public static function normalizeHex(string $value): ?string
    {
        $value = strtolower(trim($value));

        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $value, $m)) {
            return "#{$m[1]}{$m[1]}{$m[2]}{$m[2]}{$m[3]}{$m[3]}";
        }

        return preg_match('/^#[0-9a-f]{6}$/', $value) ? $value : null;
    }

    public function get(string $key): string
    {
        return $this->colors[$key];
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return $this->colors;
    }

    /**
     * CSS custom properties consumed by every theme stylesheet, including readable
     * "on-colour" values so text placed on brand colours always has contrast.
     *
     * @return array<string, string>
     */
    public function cssVariables(): array
    {
        $vars = [];

        foreach ($this->colors as $key => $hex) {
            $vars["--c-$key"] = $hex;
            $vars["--c-$key-rgb"] = implode(' ', self::rgb($hex));
        }

        foreach (['primary', 'secondary', 'accent', 'header', 'footer', 'button'] as $key) {
            $vars["--c-on-$key"] = self::readableOn($this->colors[$key]);
        }

        $vars['--c-scheme'] = self::luminance($this->colors['background']) < 0.4 ? 'dark' : 'light';

        return $vars;
    }

    public function toCss(string $selector = ':root'): string
    {
        $declarations = '';

        foreach ($this->cssVariables() as $name => $value) {
            $declarations .= "$name:$value;";
        }

        return "$selector{{$declarations}}";
    }

    /** Near-white or near-black, whichever reads better on the given background. */
    public static function readableOn(string $hex): string
    {
        return self::luminance($hex) > 0.45 ? '#14181f' : '#ffffff';
    }

    /** @return array{0:int,1:int,2:int} */
    public static function rgb(string $hex): array
    {
        return [hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2))];
    }

    /** WCAG relative luminance (0 = black, 1 = white). */
    public static function luminance(string $hex): float
    {
        [$r, $g, $b] = array_map(function (int $channel): float {
            $c = $channel / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, self::rgb($hex));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    public static function contrastRatio(string $a, string $b): float
    {
        $la = self::luminance($a);
        $lb = self::luminance($b);

        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }
}
