<?php

namespace App\Mail;

use App\Models\Institution;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstitutionApplicationReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Institution $institution
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Institution Registration Application',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.institution.application-received',
        );
    }
}
