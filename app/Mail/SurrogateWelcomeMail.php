<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Welcomes a newly registered surrogate and links them to the entry questionnaire.
 */
class SurrogateWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to '.config('app.name').': your next step',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.surrogate-welcome',
            with: ['questionnaireUrl' => route('portal.questionnaire')],
        );
    }
}
