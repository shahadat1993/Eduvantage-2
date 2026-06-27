<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // Keys that are checkboxes — must be explicitly handled because
    // unchecked checkboxes are NOT submitted in the request at all.
    private array $booleanKeys = [
        'stripe_enabled', 'bkash_enabled', 'nagad_enabled',
        'maintenance_mode', 'allow_registration', 'show_instructor_page',
        'seo_index',
    ];

    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            // General / CMS
            'site_name'            => 'required|string|max:100',
            'site_tagline'         => 'nullable|string|max:255',
            'site_email'           => 'required|email',
            'site_phone'           => 'nullable|string|max:30',
            'site_address'         => 'nullable|string|max:255',
            'footer_tagline'       => 'nullable|string|max:255',
            'allow_registration'   => 'nullable',
            'show_instructor_page' => 'nullable',
            'maintenance_mode'     => 'nullable',
            'maintenance_message'  => 'nullable|string|max:500',

            // SEO
            'seo_title'         => 'nullable|string|max:70',
            'seo_description'   => 'nullable|string|max:160',
            'seo_keywords'      => 'nullable|string|max:255',
            'seo_index'         => 'nullable',
            'google_analytics_id' => 'nullable|string|max:50',
            'google_search_console' => 'nullable|string|max:255',
            'og_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Payment
            'currency'        => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:5',
            'stripe_enabled'  => 'nullable',
            'bkash_enabled'   => 'nullable',
            'nagad_enabled'   => 'nullable',
            'bkash_number'    => 'nullable|string|max:20',
            'nagad_number'    => 'nullable|string|max:20',

            // Social
            'facebook_url'  => 'nullable|url',
            'twitter_url'   => 'nullable|url',
            'youtube_url'   => 'nullable|url',
            'linkedin_url'  => 'nullable|url',
            'instagram_url' => 'nullable|url',

            // Branding
            'logo'    => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,ico|max:512',
        ]);

        // Save every checkbox explicitly (checked = '1', unchecked = '0')
        foreach ($this->booleanKeys as $key) {
            Setting::set($key, $request->has($key) ? '1' : '0', $this->groupFor($key));
        }

        foreach ($data as $key => $value) {
            if (in_array($key, ['logo', 'favicon', 'og_image']) || in_array($key, $this->booleanKeys)) {
                continue;
            }
            Setting::set($key, $value ?? '', $this->groupFor($key));
        }

        if ($request->hasFile('logo')) {
            $old = Setting::get('logo');
            if ($old) FileUploadService::delete($old, 'settings');
            Setting::set('logo', FileUploadService::store($request->file('logo'), 'settings'), 'general');
        }

        if ($request->hasFile('favicon')) {
            $old = Setting::get('favicon');
            if ($old) FileUploadService::delete($old, 'settings');
            Setting::set('favicon', FileUploadService::store($request->file('favicon'), 'settings'), 'general');
        }

        if ($request->hasFile('og_image')) {
            $old = Setting::get('og_image');
            if ($old) FileUploadService::delete($old, 'settings');
            Setting::set('og_image', FileUploadService::store($request->file('og_image'), 'settings'), 'seo');
        }

        return back()->with('success', 'Settings saved! Changes are now live across the site.');
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'seo_')
                || in_array($key, ['google_analytics_id', 'google_search_console']) => 'seo',
            str_starts_with($key, 'site_')
                || in_array($key, ['footer_tagline', 'allow_registration', 'show_instructor_page', 'maintenance_mode', 'maintenance_message']) => 'general',
            str_contains($key, 'currency') || str_contains($key, 'stripe')
                || str_contains($key, 'bkash') || str_contains($key, 'nagad') => 'payment',
            str_ends_with($key, '_url')   => 'social',
            default                        => 'general',
        };
    }
}
