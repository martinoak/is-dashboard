<?php

namespace App\Livewire\Admin\Parents;

use App\Enums\ParentStage;
use App\Models\IntendedParent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Intended Parents')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $stage = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStage(): void
    {
        $this->resetPage();
    }

    /**
     * @return LengthAwarePaginator<int, IntendedParent>
     */
    #[Computed]
    public function parents(): LengthAwarePaginator
    {
        return IntendedParent::query()
            ->search($this->search)
            ->when(ParentStage::tryFrom($this->stage), fn (Builder $query, ParentStage $stage) => $query->where('stage', $stage))
            ->orderBy('first_name')
            ->paginate(12);
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function stageCounts(): array
    {
        return IntendedParent::query()->toBase()->selectRaw('stage, count(*) as aggregate')->groupBy('stage')->pluck('aggregate', 'stage')->all();
    }

    public function render(): mixed
    {
        return view('livewire.admin.parents.index');
    }
}
