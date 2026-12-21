<?php

namespace App\Livewire\Shared;

use App\Enums\TaskPriority;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * To-do list, either team-wide or scoped to one surrogate / intended parent.
 */
class TaskList extends Component
{
    /** Morph alias of the profile the list is scoped to, e.g. "surrogate". */
    #[Locked]
    public ?string $taskableType = null;

    #[Locked]
    public ?int $taskableId = null;

    #[Locked]
    public int $limit = 0;

    public string $filter = 'open';

    public bool $showForm = false;

    public string $title = '';

    public string $priority = 'normal';

    public ?string $dueOn = null;

    public function mount(): void
    {
        $this->dueOn = today()->toDateString();
    }

    /**
     * @return Collection<int, Task>
     */
    #[Computed]
    public function tasks(): Collection
    {
        return $this->scopedQuery()
            ->with('taskable')
            ->when($this->filter === 'open', fn (Builder $query) => $query->open())
            ->when($this->filter === 'due', fn (Builder $query) => $query->open()->whereDate('due_on', '<=', today()))
            ->when($this->filter === 'done', fn (Builder $query) => $query->whereNotNull('completed_at'))
            ->inWorkOrder()
            ->when($this->limit > 0, fn (Builder $query) => $query->limit($this->limit))
            ->get();
    }

    #[Computed]
    public function openCount(): int
    {
        return $this->scopedQuery()->open()->count();
    }

    public function toggle(int $taskId): void
    {
        $this->scopedQuery()->findOrFail($taskId)->toggle();
    }

    public function delete(int $taskId): void
    {
        $this->scopedQuery()->findOrFail($taskId)->delete();
    }

    public function add(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'dueOn' => ['nullable', 'date'],
        ]);

        Task::create([
            'title' => $validated['title'],
            'priority' => $validated['priority'],
            'due_on' => $validated['dueOn'],
            'taskable_type' => $this->taskableType,
            'taskable_id' => $this->taskableId,
            'created_by' => auth()->id(),
        ]);

        $this->reset('title', 'priority', 'showForm');
        $this->dueOn = today()->toDateString();
        $this->dispatch('toast', message: 'To-do added');
    }

    /**
     * @return Builder<Task>
     */
    private function scopedQuery(): Builder
    {
        return Task::query()->when($this->taskableType, fn (Builder $query) => $query
            ->where('taskable_type', $this->taskableType)
            ->where('taskable_id', $this->taskableId));
    }
}
