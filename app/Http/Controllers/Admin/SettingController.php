<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        // ['price' => '£[PRICE]', 'img_hero' => '9.jfif', ...]
        $settings = Setting::orderBy('key')->pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings'   => 'array',
            'settings.*' => 'nullable|string|max:255',
            'images'     => 'array',
            'images.*'   => 'image|max:4096',
        ]);

        // Text settings, e.g. settings[price]
        foreach ($request->input('settings', []) as $key => $value) {
            if (! str_starts_with($key, 'img_')) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
            }
        }

        // Image settings, e.g. images[img_hero]
        foreach (Setting::where('key', 'like', 'img\_%')->get() as $setting) {
            $setting->update([
                'value' => $this->uploadImage($request, "images.{$setting->key}", $setting->value),
            ]);
        }

        return back()->with('success', 'Settings saved.');
    }
}
