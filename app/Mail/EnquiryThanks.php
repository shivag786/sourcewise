<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to the person who enquired, so they know a real person has their request. */
class EnquiryThanks extends Mailable
{
    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        $replyTo = setting('email');

        return new Envelope(
            subject: 'Thanks, ' . $this->lead->first_name . '. We’ve got your request',
            replyTo: $replyTo ? [new Address($replyTo, setting('site_name'))] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.enquiry-thanks');
    }
}
