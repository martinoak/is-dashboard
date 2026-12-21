<?php

namespace App\Livewire\Admin\Surrogates;

use App\Enums\SurrogateStage;
use App\Models\Surrogate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Surrogates')]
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
     * @return LengthAwarePaginator<int, Surrogate>
     */
    #[Computed]
    public function surrogates(): LengthAwarePaginator
    {
        return Surrogate::query()
            ->search($this->search)
            ->when(SurrogateStage::tryFrom($this->stage), fn (Builder $query, SurrogateStage $stage) => $query->where('stage', $stage))
            ->orderBy('first_name')
            ->paginate(12);
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function stageCounts(): array
    {
        return Surrogate::query()->toBase()->selectRaw('stage, count(*) as aggregate')->groupBy('stage')->pluck('aggregate', 'stage')->all();
    }

    public function render(): mixed
    {
        return view('livewire.admin.surrogates.index');
    }
}
