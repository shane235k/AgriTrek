<?php

namespace App\Mail;

use App\Models\Farmer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * FarmerRegistered Mailable
 * Syllabus: Sending Emails, Laravel Mail
 *
 * Sent when a new farmer is registered in the system.
 */
class FarmerRegistered extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public readonly Farmer $farmer
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🌱 Welcome to AgriTrek — Registration Confirmed!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.farmer-registered',
            with: [
                'farmerName'     => $this->farmer->full_name,
                'farmerId'       => $this->farmer->unique_farmer_id,
                'village'        => $this->farmer->village,
                'district'       => $this->farmer->district,
                'primaryCrop'    => $this->farmer->primary_crop,
                'dashboardUrl'   => url('/dashboard'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
