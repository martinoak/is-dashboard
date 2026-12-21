<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'role', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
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

    public function initials(): string
    {
        return Str::of($this->name)->explode(' ')->take(2)->map(fn (string $part): string => Str::substr($part, 0, 1))->implode('');
    }
}
