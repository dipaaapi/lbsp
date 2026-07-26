<?php

namespace Database\Seeders;

use App\Models\Theme;
use App\Models\ThemeSetting;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Lumikha ng Official System Default Theme
        $defaultTheme = Theme::updateOrCreate(
            ['name' => 'Official LBSP Municipal'],
            [
                'icon'              => '🏛️',
                'primary_color'     => '#1E3A8A',
                'secondary_color'   => '#1D4ED8',
                'accent_color'      => '#F59E0B',
                'body_bg_color'     => '#F1F5F9',
                'card_bg_color'     => '#FFFFFF',
                'border_radius'     => '0.375rem',
                'is_system_default' => true,
            ]
        );

        // 2. Mag-seed ng paunang sample event themes
        Theme::updateOrCreate(
            ['name' => 'Christmas Season'],
            [
                'icon'            => '🎄',
                'primary_color'   => '#064E3B',
                'secondary_color' => '#991B1B',
                'accent_color'    => '#F59E0B',
                'body_bg_color'   => '#FEF2F2',
                'card_bg_color'   => '#FFFFFF',
                'border_radius'   => '0.75rem',
            ]
        );

        Theme::updateOrCreate(
            ['name' => 'Undas / All Saints'],
            [
                'icon'            => '🕯️',
                'primary_color'   => '#312E81',
                'secondary_color' => '#1E293B',
                'accent_color'    => '#A855F7',
                'body_bg_color'   => '#0F172A',
                'card_bg_color'   => '#1E293B',
                'border_radius'   => '0.25rem',
            ]
        );

        // Naka-set sa Official Default Theme ang active setting sa umpisa
        ThemeSetting::updateOrCreate(['key' => 'active_theme_id'], ['value' => $defaultTheme->id]);
        ThemeSetting::updateOrCreate(['key' => 'is_default'], ['value' => '1']);
    }
}
