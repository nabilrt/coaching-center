<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'settings' => Setting::pluck('value', 'key')->toArray(),
        ]);
    }

    public function updateBranding(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'institute_name' => ['required', 'string', 'max:255'],
            'institute_name_bn' => ['nullable', 'string', 'max:255'],
            'institute_address' => ['nullable', 'string', 'max:500'],
            'institute_phone' => ['nullable', 'string', 'max:50'],
            'theme_color' => ['nullable', 'string', 'max:20'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        foreach (['institute_name', 'institute_name_bn', 'institute_address', 'institute_phone', 'theme_color', 'currency_symbol'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::set($key, $data[$key]);
            }
        }

        // Logo upload / removal.
        if ($request->boolean('remove_logo') && Setting::get('institute_logo')) {
            Storage::disk('public')->delete(Setting::get('institute_logo'));
            Setting::set('institute_logo', null);
        }

        if ($request->hasFile('logo')) {
            if (Setting::get('institute_logo')) {
                Storage::disk('public')->delete(Setting::get('institute_logo'));
            }
            $path = $request->file('logo')->store('branding', 'public');
            Setting::set('institute_logo', $path);
        }

        return back()->with('success', __('Branding updated.'));
    }

    public function updateSms(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sms_token' => ['nullable', 'string', 'max:500'],
            'sms_template_quiz' => ['required', 'string', 'max:1000'],
            'sms_template_fee' => ['required', 'string', 'max:1000'],
            'sms_template_attendance' => ['required', 'string', 'max:1000'],
            'sms_template_payment' => ['required', 'string', 'max:1000'],
            'sms_template_admission' => ['required', 'string', 'max:1000'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        foreach (['quiz', 'fee', 'attendance', 'payment', 'admission'] as $t) {
            Setting::set('sms_enabled_'.$t, $request->boolean('sms_enabled_'.$t) ? '1' : '0');
        }

        return back()->with('success', __('SMS settings updated.'));
    }
}
