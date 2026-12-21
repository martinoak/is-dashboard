<?php

namespace App\Models;

use App\Enums\ParentStage;
use App\Models\Concerns\IsClientProfile;
use Database\Factories\IntendedParentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['user_id', 'first_name', 'last_name', 'partner_name', 'email', 'phone', 'city', 'country', 'embryos_ready', 'stage', 'bio'])]
class IntendedParent extends Model
{
    /** @use HasFactory<IntendedParentFactory> */
    use HasFactory, IsClientProfile;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'embryos_ready' => 'boolean',
            'stage' => ParentStage::class,
        ];
    }

    /**
     * Couple-aware name, e.g. "James & Maria Lopez".
     */
    public function displayName(): string
    {
        return $this->partner_name
            ? "{$this->first_name} & {$this->partner_name} {$this->last_name}"
            : $this->fullName();
    }

    /**
     * Surrogate profiles the parents expressed interest in from the portal.
     *
     * @return BelongsToMany<Surrogate, $this>
     */
    public function interestedIn(): BelongsToMany
    {
        return $this->belongsToMany(Surrogate::class, 'surrogate_interests')->withTimestamps();
    }

    public function adminUrl(): string
    {
        return route('admin.parents.show', $this);
    }

    public function typeLabel(): string
    {
        return 'Intended Parent';
    }

    public function location(): string
    {
        return collect([$this->city, $this->country])->filter()->implode(', ');
    }
}
