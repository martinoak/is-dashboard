<?php

namespace App\Livewire\Admin;

use App\Enums\SurrogateStage;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function greeting(): string
    {
        return match (true) {
            now()->hour < 12 => 'Good morning',
            now()->hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };
    }

    /**
     * @return array{surrogates: int, parents: int, matches: int, tasks: int, applications: int}
     */
    #[Computed]
    public function stats(): array
    {
        return [
            'surrogates' => Surrogate::count(),
            'parents' => IntendedParent::count(),
            'matches' => Journey::query()->active()->count(),
            'tasks' => Task::query()->open()->count(),
            'applications' => Surrogate::where('stage', SurrogateStage::Applied)->count(),
        ];
    }

    /**
     * Surrogate count per pipeline stage, in stage order.
     *
     * @return array<string, array{stage: SurrogateStage, count: int}>
     */
    #[Computed]
    public function pipeline(): array
    {
        $counts = Surrogate::query()->toBase()->selectRaw('stage, count(*) as aggregate')->groupBy('stage')->pluck('aggregate', 'stage');

        return collect(SurrogateStage::cases())
            ->mapWithKeys(fn (SurrogateStage $stage): array => [$stage->value => ['stage' => $stage, 'count' => (int) ($counts[$stage->value] ?? 0)]])
            ->all();
    }

    /**
     * @return Collection<int, Journey>
     */
    #[Computed]
    public function activeJourneys(): Collection
    {
        return Journey::query()->active()->with(['surrogate', 'intendedParent'])->latest('matched_on')->limit(4)->get();
    }
}
