<?php

namespace App\Models;

use App\Enums\AppointmentType;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['title', 'type', 'starts_at', 'duration_minutes', 'surrogate_id', 'intended_parent_id', 'location', 'notes'])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AppointmentType::class,
            'starts_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Surrogate, $this>
     */
    public function surrogate(): BelongsTo
    {
        return $this->belongsTo(Surrogate::class);
    }

    /**
     * @return BelongsTo<IntendedParent, $this>
     */
    public function intendedParent(): BelongsTo
    {
        return $this->belongsTo(IntendedParent::class);
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at');
    }

    /**
     * Appointments visible to a client: those attached to their profile.
     *
     * @param  Builder<static>  $query
     */
    public function scopeForProfile(Builder $query, Surrogate|IntendedParent $profile): void
    {
        $query->where($profile instanceof Surrogate ? 'surrogate_id' : 'intended_parent_id', $profile->id);
    }

    public function endsAt(): Carbon
    {
        return $this->starts_at->copy()->addMinutes($this->duration_minutes);
    }

    /**
     * Names of the clients attending, e.g. "Ava Reyes · James & Maria Lopez".
     */
    public function attendees(): string
    {
        return collect([$this->surrogate?->displayName(), $this->intendedParent?->displayName()])->filter()->implode(' · ');
    }
}
