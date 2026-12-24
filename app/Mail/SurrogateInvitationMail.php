<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

/**
 * Invites a surrogate the agency added to choose a password and fill in the questionnaire.
 */
class SurrogateInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public const VALID_DAYS = 7;

    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.config('app.name').' questionnaire',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.surrogate-invitation',
            with: ['invitationUrl' => $this->invitationUrl(), 'validDays' => self::VALID_DAYS],
        );
    }

    public function invitationUrl(): string
    {
        return URL::temporarySignedRoute('invitation.accept', now()->addDays(self::VALID_DAYS), ['user' => $this->user->id]);
    }
}
