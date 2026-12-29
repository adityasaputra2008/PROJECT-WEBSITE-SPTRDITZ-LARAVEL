<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.index', [
            'presets' => SiteSetting::THEME_PRESETS,
            'currentTheme' => SiteSetting::backgroundTheme(),
        ]);
    }

    public function update(AdminSettingRequest $request): RedirectResponse
    {
        $theme = (string) $request->validated('background_theme');

        SiteSetting::setValue('background_theme', $theme);

        $label = SiteSetting::THEME_PRESETS[$theme]['label'] ?? $theme;

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', "Preset tema background berhasil diubah ke \"{$label}\".");
    }
}
