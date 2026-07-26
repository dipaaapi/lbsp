<?php

namespace Database\Seeders;

use App\Models\ThemeSetting;
use Illuminate\Database\Seeder;

class ThemeSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'active_preset'    => 'default',
            'primary_color'    => '#1E3A8A', // Municipal Blue
            'secondary_color'  => '#1D4ED8',
            'accent_color'     => '#F59E0B', // Gold
            'body_bg_color'    => '#F1F5F9', // Light Slate
            'card_bg_color'    => '#FFFFFF',
            'text_color'       => '#0F172A',
            'border_radius'    => '0.375rem',
            'season_banner'    => '',        // Optional image URL
        ];

        foreach ($defaults as $key => $value) {
            ThemeSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
