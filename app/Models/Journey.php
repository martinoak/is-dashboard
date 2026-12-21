<?php

namespace App\Models;

use App\Enums\JourneyStatus;
use Database\Factories\JourneyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

/**
 * A match between a surrogate and intended parents ("Match" is a reserved word in PHP).
 */
#[Fillable(['surrogate_id', 'intended_parent_id', 'status', 'clinic', 'matched_on', 'transfer_on', 'due_on'])]
class Journey extends Model
{
    /** @use HasFactory<JourneyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => JourneyStatus::class,
            'matched_on' => 'date',
            'transfer_on' => 'date',
            'due_on' => 'date',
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
     * @return MorphMany<Note, $this>
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNotIn('status', [JourneyStatus::Delivered, JourneyStatus::Cancelled]);
    }

    /**
     * Create a match and move both profiles to their matched stage.
     */
    public static function start(Surrogate $surrogate, IntendedParent $parent, ?string $clinic = null): self
    {
        return DB::transaction(function () use ($surrogate, $parent, $clinic): self {
            $journey = self::create([
                'surrogate_id' => $surrogate->id,
                'intended_parent_id' => $parent->id,
                'status' => JourneyStatus::Proposed,
                'clinic' => $clinic,
                'matched_on' => today(),
            ]);

            $journey->syncProfileStages();

            return $journey;
        });
    }

    /**
     * Change the status and keep both profiles' pipeline stages in step.
     */
    public function moveTo(JourneyStatus $status): void
    {
        DB::transaction(function () use ($status): void {
            $this->update(['status' => $status]);
            $this->syncProfileStages();
        });
    }

    public function syncProfileStages(): void
    {
        $this->surrogate->update(['stage' => $this->status->surrogateStage()]);
        $this->intendedParent->update(['stage' => $this->status->parentStage()]);
    }

    /**
     * Progress through the non-cancelled steps, as a percentage.
     */
    public function progress(): int
    {
        $steps = JourneyStatus::steps();
        $index = array_search($this->status, $steps, true);

        if ($index === false) {
            return 0;
        }

        return (int) round($index / (count($steps) - 1) * 100);
    }
}
