<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent from Settings to check the mail setup works. */
class TestMail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Test email from your ' . setting('site_name') . ' website');
    }

    public function content(): Content
    {
        return new Content(htmlString: '<p style="font-family:Arial,sans-serif;font-size:15px">If you can read this, enquiry emails from the website will reach this inbox.</p>');
    }
}
