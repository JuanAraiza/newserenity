<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        $subject = 'Nuevo contacto desde sitio';

        if ($this->inquiry->property?->name) {
            $subject .= ': ' . $this->inquiry->property->name;
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry-received',
            with: ['inquiry' => $this->inquiry],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
