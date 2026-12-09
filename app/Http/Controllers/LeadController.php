<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryThanks;
use App\Mail\NewEnquiry;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // Back to the page the form was on, but only ever on this site.
        $previous = url()->previous();
        $sameSite = parse_url($previous, PHP_URL_HOST) === $request->getHost();
        $back = $sameSite && $previous !== url()->current() ? $previous : route('home');
        $back = strtok($back, '#') . '#get-started';

        // Honeypot: real people never see or fill the "website" field. Bots do; pretend it worked.
        if (filled($request->input('website'))) {
            return redirect($back)->with('lead_name', 'there')->with('lead_email', (string) $request->input('email'));
        }

        $validator = Validator::make($request->all(), [
            'name'      => ['required', 'string', 'max:120'],
            'email'     => ['required', 'email', 'max:150'],
            'phone'     => ['nullable', 'string', 'max:40', 'regex:/^[0-9 +()\-.]{6,}$/'],
            'company'   => ['nullable', 'string', 'max:150'],
            'role'      => ['required', 'string', 'max:120'],
            'team_size' => ['required', 'in:1,2-5,6+'],
            'message'   => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required'  => 'Please tell us your name.',
            'role.required'  => 'Please choose the role you need.',
            'email.required' => 'Please enter your work email.',
            'email.email'    => 'That email address doesn’t look quite right.',
            'phone.regex'    => 'Please check the phone number.',
        ]);

        // On a mistake, go straight back to the form (not the top of the page) so the messages are in view.
        if ($validator->fails()) {
            return redirect($back)->withErrors($validator)->withInput();
        }
        $data = $validator->validated();

        $lead = Lead::create($data + [
            'page_url'     => Str::limit((string) $request->input('page_url', url()->previous()), 490, ''),
            'referrer'     => Str::limit((string) $request->input('referrer'), 490, '') ?: null,
            'utm_source'   => Str::limit((string) $request->input('utm_source'), 100, '') ?: null,
            'utm_medium'   => Str::limit((string) $request->input('utm_medium'), 100, '') ?: null,
            'utm_campaign' => Str::limit((string) $request->input('utm_campaign'), 150, '') ?: null,
            'ip'           => $request->ip(),
            'user_agent'   => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        $this->sendEmails($lead);

        return redirect($back)
            ->with('lead_name', $lead->first_name)
            ->with('lead_role', $lead->role)
            ->with('lead_email', $lead->email);
    }

    /** Email the team and thank the enquirer. A mail problem must never lose the enquiry, so failures are only logged. */
    private function sendEmails(Lead $lead): void
    {
        $team = array_filter(array_map('trim', explode(',', (string) setting('lead_notify_email'))));

        try {
            if ($team) {
                Mail::to($team)->send(new NewEnquiry($lead));
                $lead->update(['emailed_at' => now()]);
            }
        } catch (Throwable $e) {
            report($e);
        }

        try {
            if (setting_on('lead_autoreply')) {
                Mail::to($lead->email, $lead->name)->send(new EnquiryThanks($lead));
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
