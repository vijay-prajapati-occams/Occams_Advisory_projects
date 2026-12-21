<?php

namespace Database\Seeders;

use App\Models\Theme;
use App\Models\ThemePreset;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            [
                'key' => 'luxe-voyage',
                'name' => 'Luxe Voyage',
                'style' => 'Premium luxury travel',
                'description' => 'Dark navy, cream and gold with editorial serif typography, a full-screen cinematic hero and generous whitespace.',
                'ideal_for' => 'Luxury tours, honeymoon packages and premium international travel agencies.',
                'fonts' => ['display' => 'Fraunces Variable', 'body' => 'Manrope Variable'],
                'features' => ['hero' => 'cinematic', 'header' => 'floating', 'three' => 'none', 'motion' => 'cinematic'],
                'tokens' => ['primary' => '#0f2440', 'secondary' => '#f3ecdf', 'accent' => '#c6a15b', 'header' => '#0f2440', 'footer' => '#0a1a30', 'button' => '#c6a15b', 'text' => '#1b2433', 'background' => '#fbf8f2'],
                'presets' => [
                    'Midnight & Champagne' => ['primary' => '#14171f', 'secondary' => '#f2ede4', 'accent' => '#d4b483', 'header' => '#14171f', 'footer' => '#0d0f15', 'button' => '#d4b483', 'text' => '#1d2027', 'background' => '#faf8f4'],
                    'Bordeaux & Rose Gold' => ['primary' => '#4a1626', 'secondary' => '#f6ece8', 'accent' => '#c98f7a', 'header' => '#4a1626', 'footer' => '#33101b', 'button' => '#c98f7a', 'text' => '#2a1a1e', 'background' => '#fdf9f7'],
                    'Deep Emerald & Brass' => ['primary' => '#0f3b34', 'secondary' => '#eff0e6', 'accent' => '#b8975a', 'header' => '#0f3b34', 'footer' => '#0a2823', 'button' => '#b8975a', 'text' => '#1a2a27', 'background' => '#fafaf5'],
                ],
            ],
            [
                'key' => 'nova-travel',
                'name' => 'Nova Travel',
                'style' => 'Modern travel booking platform',
                'description' => 'Clean white and ocean blue, a search-led hero, rounded destination cards and a conversion-focused layout.',
                'ideal_for' => 'General travel agencies and family holiday companies.',
                'fonts' => ['display' => 'Plus Jakarta Sans Variable', 'body' => 'Plus Jakarta Sans Variable'],
                'features' => ['hero' => 'search', 'header' => 'sticky', 'three' => 'none', 'motion' => 'soft'],
                'tokens' => ['primary' => '#0a66c2', 'secondary' => '#e9f3fc', 'accent' => '#ff7a45', 'header' => '#ffffff', 'footer' => '#0b2540', 'button' => '#0a66c2', 'text' => '#12233a', 'background' => '#ffffff'],
                'presets' => [
                    'Lagoon Teal' => ['primary' => '#0b8a8f', 'secondary' => '#e6f6f5', 'accent' => '#ff8c42', 'header' => '#ffffff', 'footer' => '#0a2e33', 'button' => '#0b8a8f', 'text' => '#11292c', 'background' => '#ffffff'],
                    'Sunset Coral' => ['primary' => '#e2553f', 'secondary' => '#fdeeea', 'accent' => '#1f6feb', 'header' => '#ffffff', 'footer' => '#2a1a1a', 'button' => '#e2553f', 'text' => '#2a1f1f', 'background' => '#fffdfc'],
                    'Indigo Sky' => ['primary' => '#3f51d9', 'secondary' => '#eceefd', 'accent' => '#12b886', 'header' => '#ffffff', 'footer' => '#161a3a', 'button' => '#3f51d9', 'text' => '#181c3a', 'background' => '#ffffff'],
                ],
            ],
            [
                'key' => 'explore-wild',
                'name' => 'Explore Wild',
                'style' => 'Adventure and experience-based travel',
                'description' => 'Emerald green, burnt orange and warm neutrals with bold type, asymmetric editorial layouts and scroll-driven storytelling.',
                'ideal_for' => 'Adventure tourism, trekking, nature escapes and experience-based agencies.',
                'fonts' => ['display' => 'Bricolage Grotesque Variable', 'body' => 'DM Sans Variable'],
                'features' => ['hero' => 'immersive', 'header' => 'overlay', 'three' => 'globe', 'motion' => 'storytelling'],
                'tokens' => ['primary' => '#14532d', 'secondary' => '#efe7d8', 'accent' => '#d9622b', 'header' => '#10281c', 'footer' => '#0e2218', 'button' => '#d9622b', 'text' => '#1d2a22', 'background' => '#faf6ee'],
                'presets' => [
                    'Canyon Clay' => ['primary' => '#7a3b1e', 'secondary' => '#f3e6d6', 'accent' => '#e0a030', 'header' => '#3d1f12', 'footer' => '#2e170d', 'button' => '#e0a030', 'text' => '#2c1d15', 'background' => '#fbf5ec'],
                    'Glacier Blue' => ['primary' => '#12425c', 'secondary' => '#e4eef2', 'accent' => '#f26b3a', 'header' => '#0c2c3d', 'footer' => '#09222f', 'button' => '#f26b3a', 'text' => '#16272f', 'background' => '#f6fafb'],
                    'Volcanic Night' => ['primary' => '#23302b', 'secondary' => '#e9e6dc', 'accent' => '#f0b429', 'header' => '#171f1c', 'footer' => '#111715', 'button' => '#f0b429', 'text' => '#1c2421', 'background' => '#f7f5ee'],
                ],
            ],
            [
                'key' => 'atlas-elite',
                'name' => 'Atlas Elite',
                'style' => 'Sophisticated corporate travel',
                'description' => 'Charcoal, teal and ivory on a structured grid with trust-focused content, refined service cards and restrained motion.',
                'ideal_for' => 'Established travel companies, corporate travel services and B2B agencies.',
                'fonts' => ['display' => 'Sora Variable', 'body' => 'Instrument Sans Variable'],
                'features' => ['hero' => 'split', 'header' => 'solid', 'three' => 'none', 'motion' => 'minimal'],
                'tokens' => ['primary' => '#1f2a30', 'secondary' => '#f1eee6', 'accent' => '#0f8b8d', 'header' => '#ffffff', 'footer' => '#161e23', 'button' => '#0f8b8d', 'text' => '#1f2a30', 'background' => '#fbfaf6'],
                'presets' => [
                    'Graphite & Cobalt' => ['primary' => '#20242c', 'secondary' => '#eef0f4', 'accent' => '#2457d6', 'header' => '#ffffff', 'footer' => '#171a20', 'button' => '#2457d6', 'text' => '#20242c', 'background' => '#fafbfc'],
                    'Slate & Copper' => ['primary' => '#2b3238', 'secondary' => '#f3eee8', 'accent' => '#b5622e', 'header' => '#ffffff', 'footer' => '#1e2327', 'button' => '#b5622e', 'text' => '#2b3238', 'background' => '#fcfaf7'],
                    'Navy & Sage' => ['primary' => '#172a45', 'secondary' => '#edf1ea', 'accent' => '#5d8a66', 'header' => '#ffffff', 'footer' => '#101e33', 'button' => '#172a45', 'text' => '#172a45', 'background' => '#fafbf8'],
                ],
            ],
        ];

        foreach ($themes as $order => $definition) {
            $theme = Theme::updateOrCreate(['key' => $definition['key']], [
                'name' => $definition['name'],
                'style' => $definition['style'],
                'description' => $definition['description'],
                'ideal_for' => $definition['ideal_for'],
                'default_tokens' => $definition['tokens'],
                'fonts' => $definition['fonts'],
                'features' => $definition['features'],
                'is_active' => true,
                'sort_order' => $order,
            ]);

            $presets = ['Signature '.$definition['name'] => $definition['tokens']] + $definition['presets'];
            $sort = 0;

            foreach ($presets as $name => $tokens) {
                ThemePreset::updateOrCreate(['theme_id' => $theme->id, 'name' => $name], [
                    'tokens' => $tokens, 'is_system' => true, 'sort_order' => $sort++,
                ]);
            }
        }

        // Brand palettes that work with every theme.
        $universal = [
            'Navy & Gold' => ['primary' => '#10284a', 'secondary' => '#f4eee2', 'accent' => '#c9a227', 'header' => '#10284a', 'footer' => '#0b1c34', 'button' => '#c9a227', 'text' => '#1a2536', 'background' => '#fcfaf5'],
            'Ocean Blue & White' => ['primary' => '#0b63b8', 'secondary' => '#eaf4fd', 'accent' => '#12a4d9', 'header' => '#ffffff', 'footer' => '#0a2744', 'button' => '#0b63b8', 'text' => '#13263c', 'background' => '#ffffff'],
            'Emerald & Orange' => ['primary' => '#0f6b4a', 'secondary' => '#eef4ea', 'accent' => '#f07a1f', 'header' => '#0c3d2c', 'footer' => '#0a2f22', 'button' => '#f07a1f', 'text' => '#182b23', 'background' => '#fbfaf4'],
            'Royal Plum' => ['primary' => '#4b2a63', 'secondary' => '#f3edf7', 'accent' => '#d9a441', 'header' => '#4b2a63', 'footer' => '#331c44', 'button' => '#d9a441', 'text' => '#27192f', 'background' => '#fdfbfe'],
            'Desert Sand' => ['primary' => '#8a5a2b', 'secondary' => '#f6ecdc', 'accent' => '#1f7a8c', 'header' => '#3b2a1a', 'footer' => '#2c1f13', 'button' => '#8a5a2b', 'text' => '#2d2218', 'background' => '#fdf9f2'],
            'Monochrome Ink' => ['primary' => '#111315', 'secondary' => '#f1f1ef', 'accent' => '#e4572e', 'header' => '#ffffff', 'footer' => '#111315', 'button' => '#111315', 'text' => '#17191c', 'background' => '#ffffff'],
        ];

        $sort = 0;
        foreach ($universal as $name => $tokens) {
            ThemePreset::updateOrCreate(['theme_id' => null, 'name' => $name], ['tokens' => $tokens, 'is_system' => true, 'sort_order' => $sort++]);
        }
    }
}
