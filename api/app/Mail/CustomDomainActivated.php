<?php

namespace App\Mail;

use App\Models\CustomDomainRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomDomainActivated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public CustomDomainRequest $domainRequest
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Votre domaine personnalisé est actif !',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.custom-domain-activated',
            with: [
                'domain' => $this->domainRequest->domain,
                'userName' => $this->domainRequest->user->name,
                'notes' => $this->domainRequest->notes,
            ],
        );
    }
}
