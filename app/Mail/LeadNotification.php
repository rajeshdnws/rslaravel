<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class LeadNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;

    /**
     * Create a new message instance.
     */
    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $prefix = match ($this->lead->type) {
            'quote' => 'New Quote Request: ',
            'agency' => 'New Agency Partnership Inquiry: ',
            'chatbot' => 'New Chatbot Inquiry: ',
            'google_ads_lp' => 'New Project Consultation Request: ',
            default => 'New Contact Inquiry: ',
        };

        return new Envelope(
            subject: $prefix . $this->lead->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.lead-notification',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $path = $this->lead->document_path;
        if (! $path) {
            return [];
        }

        if (Storage::disk('local')->exists($path)) {
            return [Attachment::fromStorageDisk('local', $path)];
        }

        if (Storage::disk('public')->exists($path)) {
            return [Attachment::fromStorageDisk('public', $path)];
        }

        return [];
    }
}
