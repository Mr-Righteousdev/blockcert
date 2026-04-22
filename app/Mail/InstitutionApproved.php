<?php

namespace App\Mail;

use App\Models\Institution;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstitutionApproved extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Institution $institution,
        public string $passwordResetUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Institution Has Been Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.institution.approved',
        );
    }
}
