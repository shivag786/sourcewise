<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Mail\TestMail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SettingController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        return view('admin.settings.edit', [
            'groups' => config('settings.groups'),
            'fonts'  => array_keys(config('settings.fonts')),
            'values' => Setting::pluck('value', 'key')->all() + Setting::defaults(),
        ]);
    }

    public function update(Request $request)
    {
        $fields = collect(config('settings.groups'))->collapse();
        $fonts = array_keys(config('settings.fonts'));

        $rules = [];
        foreach ($fields as $key => [$label, $type]) {
            $rules[$key] = match (true) {
                $type === 'image'               => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,svg,ico,jfif|max:4096',
                $type === 'toggle'              => 'nullable|boolean',
                str_starts_with($type, 'select') => ['required', 'in:' . implode(',', $fonts)],
                $type === 'textarea'            => 'nullable|string|max:2000',
                default                         => 'nullable|string|max:255',
            };
        }
        $rules['email'] = 'nullable|email|max:255';
        $rules['calendly_url'] = 'nullable|url|max:255';
        $rules['linkedin_url'] = 'nullable|url|max:255';
        $rules['lead_notify_email'] = ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
            foreach (array_filter(array_map('trim', explode(',', (string) $value))) as $address) {
                if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
                    $fail("“{$address}” isn’t a valid email address.");
                }
            }
        }];

        $request->validate($rules, [], $fields->map(fn ($f) => $f[0])->all());

        foreach ($fields as $key => [$label, $type]) {
            if ($type === 'image') {
                $current = Setting::find($key)?->value;
                $value = $request->boolean("remove_$key") ? null : $this->uploadImage($request, $key, $current);
            } elseif ($type === 'toggle') {
                $value = $request->boolean($key) ? '1' : '0';
            } else {
                $value = trim((string) $request->input($key));
            }

            // The column is NOT NULL; an empty value means "use the default".
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        Setting::forgetCache();

        return back()->with('success', 'Settings saved.');
    }

    /** Sends a test email to the enquiry address so the mail setup can be checked. */
    public function testMail()
    {
        $to = array_filter(array_map('trim', explode(',', (string) setting('lead_notify_email'))));

        if (! $to) {
            return back()->withErrors(['lead_notify_email' => 'Add an address under “Send new enquiries to” first.']);
        }

        try {
            Mail::to($to)->send(new TestMail());
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['lead_notify_email' => 'The email couldn’t be sent: ' . $e->getMessage()]);
        }

        $note = config('mail.default') === 'log'
            ? ' Note: the server is set to MAIL_MAILER=log, so it was written to the log file instead of being delivered.'
            : '';

        return back()->with('success', 'Test email sent to ' . implode(', ', $to) . '.' . $note);
    }
}
