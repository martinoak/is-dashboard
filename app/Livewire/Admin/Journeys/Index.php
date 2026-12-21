<?php

namespace App\Livewire\Admin\Journeys;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Matches')]
class Index extends Component
{
    #[Url(except: 'active')]
    public string $filter = 'active';

    public bool $showForm = false;

    #[Url(as: 'surrogate', except: null)]
    public ?int $surrogateId = null;

    #[Url(as: 'parent', except: null)]
    public ?int $parentId = null;

    public string $clinic = '';

    public function mount(): void
    {
        $this->showForm = request()->boolean('create');
    }

    /**
     * @return Collection<int, Journey>
     */
    #[Computed]
    public function journeys(): Collection
    {
        return Journey::query()
            ->with(['surrogate', 'intendedParent'])
            ->when($this->filter === 'active', fn (Builder $query) => $query->active())
            ->latest('matched_on')
            ->get();
    }

    /**
     * Surrogates approved and waiting for a match.
     *
     * @return array<int, string>
     */
    #[Computed]
    public function availableSurrogates(): array
    {
        return Surrogate::where('stage', SurrogateStage::Approved)->orderBy('first_name')->get()
            ->mapWithKeys(fn (Surrogate $surrogate): array => [$surrogate->id => $surrogate->displayName().' · '.$surrogate->location()])
            ->all();
    }

    /**
     * Intended parents in the matching stage.
     *
     * @return array<int, string>
     */
    #[Computed]
    public function availableParents(): array
    {
        return IntendedParent::where('stage', ParentStage::Matching)->orderBy('first_name')->get()
            ->mapWithKeys(fn (IntendedParent $parent): array => [$parent->id => $parent->displayName().' · '.$parent->location()])
            ->all();
    }

    public function create(): void
    {
        $this->validate([
            'surrogateId' => ['required', Rule::exists('surrogates', 'id')->where('stage', SurrogateStage::Approved->value)],
            'parentId' => ['required', Rule::exists('intended_parents', 'id')->where('stage', ParentStage::Matching->value)],
            'clinic' => ['nullable', 'string', 'max:255'],
        ], [
            'surrogateId.exists' => 'Only approved surrogates without a match can be matched.',
            'parentId.exists' => 'Only intended parents in the matching stage can be matched.',
        ]);

        $journey = Journey::start(Surrogate::findOrFail($this->surrogateId), IntendedParent::findOrFail($this->parentId), $this->clinic ?: null);

        session()->flash('toast', 'Match created 🎉');
        $this->redirectRoute('admin.journeys.show', $journey, navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.journeys.index');
    }
}
