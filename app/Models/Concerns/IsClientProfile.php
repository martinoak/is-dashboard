<?php

namespace App\Models\Concerns;

use App\Models\Appointment;
use App\Models\Journey;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Shared behaviour of surrogate and intended-parent profiles.
 *
 * @property-read Journey|null $activeJourney
 */
trait IsClientProfile
{
    /**
     * Deleting a profile removes its polymorphic children and its portal login.
     */
    protected static function bootIsClientProfile(): void
    {
        static::deleting(function (self $profile): void {
            $profile->tasks()->delete();
            $profile->notes()->delete();
            $profile->user()->delete();
        });
    }

    /**
     * The portal account, if the client has been given access.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Journey, $this>
     */
    public function journeys(): HasMany
    {
        return $this->hasMany(Journey::class);
    }

    /**
     * @return HasOne<Journey, $this>
     */
    public function activeJourney(): HasOne
    {
        return $this->hasOne(Journey::class)->active()->latestOfMany();
    }

    /**
     * @return HasMany<Appointment, $this>
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * @return MorphMany<Task, $this>
     */
    public function tasks(): MorphMany
    {
        return $this->morphMany(Task::class, 'taskable');
    }

    /**
     * @return MorphMany<Note, $this>
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }

    public function fullName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function initials(): string
    {
        return mb_substr($this->first_name, 0, 1).mb_substr($this->last_name, 0, 1);
    }

    public function hasPortalAccess(): bool
    {
        return $this->user_id !== null;
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeSearch(Builder $query, string $term): void
    {
        $query->when($term !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($term): void {
            $query->whereLike('first_name', "%{$term}%")
                ->orWhereLike('last_name', "%{$term}%")
                ->orWhereLike('email', "%{$term}%")
                ->orWhereLike('city', "%{$term}%");
        }));
    }
}
