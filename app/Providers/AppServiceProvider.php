<?php

namespace App\Providers;

use App\Models\Theme;
use App\Models\ThemeSetting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Explicitly register custom Blade Layout Components para madaling mahanap ni Laravel
        Blade::component('layouts.public', 'layouts.public');
        Blade::component('layouts.authenticated', 'layouts.authenticated');

        // 2. Dynamic Theme Global View Injector Engine
        if (Schema::hasTable('themes') && Schema::hasTable('theme_settings')) {
            $isDefault = ThemeSetting::where('key', 'is_default')->value('value') ?? '1';
            $activeThemeId = ThemeSetting::where('key', 'active_theme_id')->value('value');

            // Kung naka-ON ang System Default toggle, kukunin ang Official Default Theme
            if ($isDefault === '1') {
                $activeTheme = Theme::where('is_system_default', true)->first();
            } else {
                $activeTheme = Theme::find($activeThemeId) ?? Theme::where('is_system_default', true)->first();
            }

            // Kapag may active theme, i-se-share ang mga kulay at states sa LAHAT ng Blade views
            if ($activeTheme) {
                View::share('themeSettings', [
                    'primary_color'     => $activeTheme->primary_color,
                    'secondary_color'   => $activeTheme->secondary_color,
                    'accent_color'      => $activeTheme->accent_color,
                    'btn_hover_color'   => $activeTheme->btn_hover_color ?? '#1D4ED8',
                    'input_focus_color' => $activeTheme->input_focus_color ?? '#2563EB',
                    'body_bg_color'     => $activeTheme->body_bg_color,
                    'card_bg_color'     => $activeTheme->card_bg_color,
                    'border_radius'     => $activeTheme->border_radius,
                ]);
            }
        }
    }
}
