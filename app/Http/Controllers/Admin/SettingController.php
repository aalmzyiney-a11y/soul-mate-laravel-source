<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** حقول نصية عادية تُحفظ كما هي. */
    private const TEXT_KEYS = [
        'brand_name', 'brand_sub', 'brand_arabic', 'instagram',
        'currency_symbol', 'notice_text',
        'copy_kicker', 'copy_hero_cta', 'copy_menu_link_label',
        'copy_featured_title', 'copy_featured_sub',
        'copy_drinks_title', 'copy_drinks_sub',
        'copy_menu_title', 'copy_menu_sub',
        'copy_search_placeholder', 'copy_search_empty', 'copy_search_empty_text',
        'copy_footer_note', 'copy_sold_out_badge', 'copy_preview_label',
    ];

    private const COLOR_KEYS = [
        'color_teal', 'color_gold', 'color_deep', 'color_ink', 'color_cream', 'color_ivory',
    ];

    public function index(): View
    {
        $settings = SiteSetting::allValues();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'instagram' => ['nullable', 'url', 'max:255'],
            'currency_placement' => ['required', Rule::in(['before', 'after'])],
            'currency_digits' => ['required', Rule::in(['west', 'arab'])],
            'logo_file' => ['nullable', 'image', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'logo_path' => ['nullable', 'string', 'max:255'],
        ];
        foreach (self::TEXT_KEYS as $key) {
            $rules[$key] = $rules[$key] ?? ['nullable', 'string', 'max:2000'];
        }
        foreach (self::COLOR_KEYS as $key) {
            $rules[$key] = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }

        $data = $request->validate($rules);

        foreach (array_merge(self::TEXT_KEYS, self::COLOR_KEYS, ['currency_placement', 'currency_digits']) as $key) {
            SiteSetting::set($key, $data[$key] ?? '');
        }
        SiteSetting::set('drinks_enabled', $request->boolean('drinks_enabled') ? '1' : '0');

        if ($request->hasFile('logo_file')) {
            ImageUploader::delete(SiteSetting::get('logo_path'));
            SiteSetting::set('logo_path', ImageUploader::store($request->file('logo_file'), 'soul-mate-logo'));
        } elseif ($request->boolean('remove_logo')) {
            ImageUploader::delete(SiteSetting::get('logo_path'));
            SiteSetting::set('logo_path', '');
        } elseif (array_key_exists('logo_path', $data)) {
            SiteSetting::set('logo_path', $data['logo_path'] ?? '');
        }

        return back()->with('success', 'تم حفظ الإعدادات.');
    }
}
