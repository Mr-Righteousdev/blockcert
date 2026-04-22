<?php

namespace App\Mail;

use App\Models\CertificateBatch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BatchApprovalRequested extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public CertificateBatch $batch
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Batch #{$this->batch->batch_number}: {$this->batch->total_count} certificates pending your approval",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.institution.batch-approval-requested',
        );
    }
}
