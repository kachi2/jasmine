<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Base for all site emails: one sender, and a $data array passed to the view.
 */
abstract class SiteMailable extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(protected array $data) {}

    abstract protected function subjectLine(): string;

    abstract protected function viewName(): string;

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('info@greatjasmine.com.ng', 'Great Jasmine'),
            subject: $this->subjectLine(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->viewName(),
            with: ['data' => $this->data],
        );
    }
}
