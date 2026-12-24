<?php

namespace App\Models;

use App\Enums\SurrogateStage;
use App\Models\Concerns\IsClientProfile;
use Database\Factories\SurrogateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'phone', 'date_of_birth', 'city', 'state', 'bmi', 'previous_births', 'stage', 'bio', 'questionnaire', 'questionnaire_submitted_at'])]
#[Hidden(['questionnaire'])]
class Surrogate extends Model
{
    /** @use HasFactory<SurrogateFactory> */
    use HasFactory, IsClientProfile;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'bmi' => 'decimal:1',
            'previous_births' => 'integer',
            'stage' => SurrogateStage::class,
            'questionnaire' => 'encrypted:array',
            'questionnaire_submitted_at' => 'datetime',
        ];
    }

    public function displayName(): string
    {
        return $this->fullName();
    }

    /**
     * Intended parents who expressed interest in this profile.
     *
     * @return BelongsToMany<IntendedParent, $this>
     */
    public function interestedParents(): BelongsToMany
    {
        return $this->belongsToMany(IntendedParent::class, 'surrogate_interests')->withTimestamps();
    }

    /**
     * Privacy-friendly name shown to intended parents, e.g. "Sophie B.".
     */
    public function publicName(): string
    {
        return $this->first_name.' '.mb_substr($this->last_name, 0, 1).'.';
    }

    public function adminUrl(): string
    {
        return route('admin.surrogates.show', $this);
    }

    public function typeLabel(): string
    {
        return 'Surrogate';
    }

    public function age(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function location(): string
    {
        return collect([$this->city, $this->state])->filter()->implode(', ');
    }

    public function isAvailableForMatching(): bool
    {
        return $this->stage === SurrogateStage::Approved;
    }
}
