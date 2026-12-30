<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InternshipApplication extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name: string, email: string, phone: string, study_program: string, internship_domain: string, availability: string, motivation: string}  $applicationData
     */
    public function __construct(
        public array $applicationData,
        public string $cvPath,
        public string $cvName,
        public string $cvMimeType,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->applicationData['email']],
            subject: 'Candidature de stage : '.$this->applicationData['name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.internship-application',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->cvPath)
                ->as($this->cvName)
                ->withMime($this->cvMimeType),
        ];
    }
}
