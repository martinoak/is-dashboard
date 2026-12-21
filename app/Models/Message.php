<?php

namespace App\Models;

use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A message in the thread between one client (surrogate or parent) and the agency team.
 */
#[Fillable(['client_id', 'sender_id', 'body', 'read_at'])]
class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isFromClient(): bool
    {
        return $this->sender_id === $this->client_id;
    }

    /**
     * Unread messages addressed to the given user: agency replies for a client,
     * client messages for an admin.
     *
     * @param  Builder<static>  $query
     */
    public function scopeUnreadFor(Builder $query, User $user): void
    {
        $query->whereNull('read_at');

        if ($user->isAdmin()) {
            $query->whereColumn('sender_id', 'client_id');
        } else {
            $query->where('client_id', $user->id)->whereColumn('sender_id', '!=', 'client_id');
        }
    }
}
