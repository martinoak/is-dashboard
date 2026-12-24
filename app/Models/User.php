<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Mail\ResetPasswordMail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passkeys\Contracts\PasskeyUser;
use Laravel\Passkeys\PasskeyAuthenticatable;

#[Fillable(['name', 'email', 'password', 'role', 'phone'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * @return HasOne<Surrogate, $this>
     */
    public function surrogate(): HasOne
    {
        return $this->hasOne(Surrogate::class);
    }

    /**
     * @return HasOne<IntendedParent, $this>
     */
    public function intendedParent(): HasOne
    {
        return $this->hasOne(IntendedParent::class);
    }

    /**
     * Messages in this client's thread with the agency.
     *
     * @return HasMany<Message, $this>
     */
    public function thread(): HasMany
    {
        return $this->hasMany(Message::class, 'client_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSurrogate(): bool
    {
        return $this->role === UserRole::Surrogate;
    }

    public function isParent(): bool
    {
        return $this->role === UserRole::Parent;
    }

    /**
     * The surrogate or intended-parent profile belonging to a client account.
     */
    public function profile(): Surrogate|IntendedParent|null
    {
        return match ($this->role) {
            UserRole::Surrogate => $this->surrogate,
            UserRole::Parent => $this->intendedParent,
            default => null,
        };
    }

    /**
     * Send the reset link as a Markdown Mailable instead of the framework's default notification.
     *
     * @param  string  $token
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        Mail::to($this)->send(new ResetPasswordMail($this, $token));
    }

    public function initials(): string
    {
        return Str::of($this->name)->explode(' ')->take(2)->map(fn (string $part): string => Str::substr($part, 0, 1))->implode('');
    }
}
