<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Models\ThemeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DesignSystemController extends Controller
{
    public function index()
    {
        $themes = Theme::all();
        $isDefault = ThemeSetting::where('key', 'is_default')->value('value') ?? '1';
        $activeThemeId = ThemeSetting::where('key', 'active_theme_id')->value('value');
        $activeTheme = Theme::find($activeThemeId) ?? Theme::where('is_system_default', true)->first();

        $themeSettings = [
            'primary_color'         => $activeTheme->primary_color ?? '#1E3A8A',
            'secondary_color'       => $activeTheme->secondary_color ?? '#1D4ED8',
            'btn_hover_color'       => $activeTheme->btn_hover_color ?? '#1D4ED8',
            'secondary_hover_color' => $activeTheme->secondary_hover_color ?? '#1E40AF',
            'input_focus_color'     => $activeTheme->input_focus_color ?? '#2563EB',
            'body_bg_color'         => $activeTheme->body_bg_color ?? '#F1F5F9',
            'card_bg_color'         => $activeTheme->card_bg_color ?? '#FFFFFF',
            'border_radius'         => $activeTheme->border_radius ?? '0.375rem',
            'border_width'          => $activeTheme->border_width ?? '1px',
        ];

        return view('admin.design-system.index', compact('themes', 'isDefault', 'activeTheme', 'themeSettings'));
    }

    public function update(Request $request)
    {
        if ($request->has('toggle_default')) {
            $isDefault = $request->input('is_default', '0');
            ThemeSetting::updateOrCreate(['key' => 'is_default'], ['value' => $isDefault]);
            return redirect()->back()->with('success', 'Matagumpay na nabago ang Official Default Theme mode!');
        }

        if ($request->has('select_preset')) {
            $themeId = $request->input('preset_theme_id');
            ThemeSetting::updateOrCreate(['key' => 'active_theme_id'], ['value' => $themeId]);
            ThemeSetting::updateOrCreate(['key' => 'is_default'], ['value' => '0']);
            return redirect()->back()->with('success', 'Na-apply na ang napiling Theme Preset!');
        }

        $activeThemeId = ThemeSetting::where('key', 'active_theme_id')->value('value');
        $activeTheme = Theme::find($activeThemeId) ?? Theme::where('is_system_default', true)->first();

        if ($activeTheme) {
            $data = [
                'primary_color'     => $request->input('primary_color'),
                'secondary_color'   => $request->input('secondary_color'),
                'btn_hover_color'   => $request->input('btn_hover_color'),
                'input_focus_color' => $request->input('input_focus_color'),
                'body_bg_color'     => $request->input('body_bg_color'),
                'card_bg_color'     => $request->input('card_bg_color'),
                'border_radius'     => $request->input('border_radius'),
            ];

            // Dynamic Schema checks para sa mga bagong columns
            if (Schema::hasColumn('themes', 'secondary_hover_color')) {
                $data['secondary_hover_color'] = $request->input('secondary_hover_color');
            }

            if (Schema::hasColumn('themes', 'border_width')) {
                $data['border_width'] = $request->input('border_width');
            }

            // Tanggalin ang mga null fields
            $updateData = array_filter($data, function ($value) {
                return !is_null($value);
            });

            if (!empty($updateData)) {
                $activeTheme->update($updateData);
            }
        }

        return redirect()->back()->with('success', 'Matagumpay na na-save ang iyong mga pagbabago sa Design System!');
    }
}
