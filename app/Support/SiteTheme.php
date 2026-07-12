<?php

namespace App\Support;

class SiteTheme
{
    /**
     * Professional public-site theme presets for non-technical admins.
     * Keys are saved in site_settings.theme_preset.
     *
     * @return array<string, array<string, string>>
     */
    public static function presets(): array
    {
        return [
            'royal_navy_gold' => [
                'name' => 'Royal Navy & Gold',
                'primary' => '#07182f',
                'secondary' => '#0e2a52',
                'accent' => '#b9852b',
                'accent_2' => '#e0b461',
                'ink' => '#172033',
                'muted' => '#64748b',
                'paper' => '#f7f8fb',
                'soft' => '#eef3f9',
                'footer' => '#050b17',
            ],
            'corporate_blue' => [
                'name' => 'Corporate Blue',
                'primary' => '#0b2a4a',
                'secondary' => '#124b7a',
                'accent' => '#2f80ed',
                'accent_2' => '#7bb7ff',
                'ink' => '#142235',
                'muted' => '#607086',
                'paper' => '#f4f8fd',
                'soft' => '#e8f2fc',
                'footer' => '#06111f',
            ],
            'emerald_legal' => [
                'name' => 'Emerald Legal',
                'primary' => '#073b32',
                'secondary' => '#0b5a4d',
                'accent' => '#c59b45',
                'accent_2' => '#e8c36d',
                'ink' => '#142b2a',
                'muted' => '#637a76',
                'paper' => '#f4faf8',
                'soft' => '#e7f3ef',
                'footer' => '#031c18',
            ],
            'maroon_prestige' => [
                'name' => 'Maroon Prestige',
                'primary' => '#4b1020',
                'secondary' => '#751b32',
                'accent' => '#c29a4b',
                'accent_2' => '#e4c172',
                'ink' => '#241821',
                'muted' => '#736574',
                'paper' => '#fbf7f8',
                'soft' => '#f3eaed',
                'footer' => '#19060d',
            ],
            'black_gold' => [
                'name' => 'Black & Gold',
                'primary' => '#111111',
                'secondary' => '#242424',
                'accent' => '#c8a24a',
                'accent_2' => '#e6c96d',
                'ink' => '#181818',
                'muted' => '#686868',
                'paper' => '#f7f6f2',
                'soft' => '#efede6',
                'footer' => '#080808',
            ],
            'minimal_slate' => [
                'name' => 'Minimal White & Slate',
                'primary' => '#1e293b',
                'secondary' => '#334155',
                'accent' => '#a56a2a',
                'accent_2' => '#d9a15a',
                'ink' => '#111827',
                'muted' => '#667085',
                'paper' => '#f8fafc',
                'soft' => '#eef2f7',
                'footer' => '#0f172a',
            ],
            'teal_modern' => [
                'name' => 'Teal Modern',
                'primary' => '#0f3d4a',
                'secondary' => '#126276',
                'accent' => '#d59e31',
                'accent_2' => '#f0c261',
                'ink' => '#13282f',
                'muted' => '#63767c',
                'paper' => '#f3fafb',
                'soft' => '#e6f3f5',
                'footer' => '#061d24',
            ],
            'custom' => [
                'name' => 'Custom Colors',
                'primary' => '#07182f',
                'secondary' => '#0e2a52',
                'accent' => '#b9852b',
                'accent_2' => '#e0b461',
                'ink' => '#172033',
                'muted' => '#64748b',
                'paper' => '#f7f8fb',
                'soft' => '#eef3f9',
                'footer' => '#050b17',
            ],
        ];
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(static::presets())
            ->mapWithKeys(fn (array $theme, string $key): array => [$key => $theme['name']])
            ->all();
    }

    /** @return array<string, string> */
    public static function resolve(?string $preset): array
    {
        $preset = $preset ?: 'royal_navy_gold';

        return static::presets()[$preset] ?? static::presets()['royal_navy_gold'];
    }
}
