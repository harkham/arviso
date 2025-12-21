<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProductQuestion extends Mailable
{
    use Queueable, SerializesModels;

    public $questionData;
    public $product;
    public $showroomOwner;

    /**
     * Create a new message instance.
     */
    public function __construct(array $questionData, $product, $showroomOwner)
    {
        $this->questionData = $questionData;
        $this->product = $product;
        $this->showroomOwner = $showroomOwner;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nouvelle question sur {$this->product->name} - ARVISO",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.product-question',
        );
    }
}
