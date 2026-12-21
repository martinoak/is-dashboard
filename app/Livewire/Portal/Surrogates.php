<?php

namespace App\Livewire\Portal;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Enums\TaskPriority;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Approved surrogate profiles intended parents may browse while matching.
 */
#[Title('Surrogates')]
class Surrogates extends Component
{
    #[Computed]
    public function parent(): IntendedParent
    {
        return auth()->user()->intendedParent()->firstOrFail();
    }

    #[Computed]
    public function canExpressInterest(): bool
    {
        return $this->parent->stage === ParentStage::Matching;
    }

    /**
     * @return Collection<int, Surrogate>
     */
    #[Computed]
    public function surrogates(): Collection
    {
        return Surrogate::where('stage', SurrogateStage::Approved)->orderBy('first_name')->get();
    }

    /**
     * @return list<int>
     */
    #[Computed]
    public function interestedIds(): array
    {
        return $this->parent->interestedIn()->pluck('surrogates.id')->all();
    }

    public function expressInterest(int $surrogateId): void
    {
        abort_unless($this->canExpressInterest, 403);

        $surrogate = Surrogate::where('stage', SurrogateStage::Approved)->findOrFail($surrogateId);

        if (in_array($surrogate->id, $this->interestedIds, true)) {
            return;
        }

        $this->parent->interestedIn()->attach($surrogate);
        $this->parent->tasks()->create([
            'title' => "{$this->parent->displayName()} would like to meet {$surrogate->fullName()}",
            'priority' => TaskPriority::High,
            'due_on' => today()->addDay(),
        ]);

        unset($this->interestedIds);
        $this->dispatch('toast', message: "We’ll be in touch about {$surrogate->first_name}");
    }
}
