<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** A value from the admin Settings page, falling back to the default in config/settings.php. */
    function setting(string $key, mixed $default = null): mixed
    {
        $value = Setting::allCached()[$key] ?? null;

        if ($value === null || $value === '') {
            return $default ?? (Setting::defaults()[$key] ?? null);
        }

        return $value;
    }
}

if (! function_exists('setting_on')) {
    function setting_on(string $key): bool
    {
        return (string) setting($key) === '1';
    }
}

if (! function_exists('setting_image')) {
    /** Public URL of an image setting, or null when none is set. */
    function setting_image(string $key): ?string
    {
        $file = setting($key);

        return $file ? asset(config('admin.image_folder') . '/' . $file) : null;
    }
}

if (! function_exists('site_tel')) {
    /** "tel:" link for the phone number in Settings. */
    function site_tel(): string
    {
        return 'tel:' . preg_replace('/[^\d+]/', '', (string) (setting('phone_intl') ?: setting('phone')));
    }
}

if (! function_exists('site_whatsapp')) {
    /** wa.me link for the WhatsApp number in Settings, with an optional first message. */
    function site_whatsapp(?string $text = null): string
    {
        $number = preg_replace('/\D/', '', (string) setting('whatsapp'));
        $text ??= setting('whatsapp_message');

        return 'https://wa.me/' . $number . ($text ? '?text=' . rawurlencode($text) : '');
    }
}
