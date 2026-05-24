<?php

namespace App\Mail;

use App\Models\Farmer;
use App\Models\BeneficiaryScheme;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * ApplicationStatusChanged Mailable
 * Syllabus: Sending Emails, Laravel Mail
 *
 * Sent when a scheme application status changes (approved/rejected/disbursed).
 */
class ApplicationStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Farmer $farmer,
        public readonly BeneficiaryScheme $scheme,
        public readonly string $status,
        public readonly ?string $remarks = null
    ) {}

    public function envelope(): Envelope
    {
        $emoji = match ($this->status) {
            'approved'  => '✅',
            'rejected'  => '❌',
            'disbursed' => '💰',
            default     => '📋',
        };

        return new Envelope(
            subject: "{$emoji} AgriTrek: Your application for {$this->scheme->scheme_name} has been {$this->status}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status',
            with: [
                'farmerName'  => $this->farmer->full_name,
                'schemeName'  => $this->scheme->scheme_name,
                'status'      => $this->status,
                'remarks'     => $this->remarks,
                'dashboardUrl'=> url('/dashboard'),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
