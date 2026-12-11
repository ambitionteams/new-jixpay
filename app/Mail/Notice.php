<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * One branded email used for every message the site sends:
 * a heading, short paragraphs, optional detail rows and an optional button.
 */
class Notice extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, string>  $lines  paragraphs (plain text)
     * @param  array<string, string>  $rows  label => value table
     */
    public function __construct(
        public string $subjectLine,
        public string $heading,
        public array $lines = [],
        public array $rows = [],
        public ?string $actionText = null,
        public ?string $actionUrl = null,
        public ?string $replyToAddress = null,
        public ?string $code = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
            replyTo: $this->replyToAddress ? [$this->replyToAddress] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notice');
    }
}
