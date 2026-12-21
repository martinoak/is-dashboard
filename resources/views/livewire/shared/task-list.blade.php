<x-card title="To-Dos" :padded="false">
    <x-slot:actions>
        <x-badge tone="brand">{{ $this->openCount }} open</x-badge>
        <x-button size="sm" variant="secondary" icon="plus" wire:click="$toggle('showForm')">Add</x-button>
    </x-slot:actions>

    @if ($showForm)
        <form wire:submit="add" class="grid gap-3 border-b border-line bg-muted/50 p-4 sm:grid-cols-[1fr_auto_auto_auto] sm:items-end sm:px-5">
            <x-form.input wire:model="title" placeholder="What needs doing?" aria-label="Title" autofocus />
            <x-form.select wire:model="priority" :options="['normal' => 'Normal', 'high' => 'High priority']" aria-label="Priority" />
            <x-form.input type="date" wire:model="dueOn" aria-label="Due date" />
            <x-button type="submit">Save</x-button>
        </form>
    @endif

    @if ($limit === 0)
        <div class="flex gap-1 overflow-x-auto border-b border-line px-4 py-2 sm:px-5">
            @foreach (['open' => 'Open', 'due' => 'Due today', 'done' => 'Completed', 'all' => 'All'] as $value => $label)
                <button type="button" wire:click="$set('filter', '{{ $value }}')" @class([
                    'whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition',
                    'bg-muted text-ink' => $filter === $value,
                    'text-ink-soft hover:text-ink' => $filter !== $value,
                ])>{{ $label }}</button>
            @endforeach
        </div>
    @endif

    <ul class="divide-y divide-line" wire:loading.class="opacity-60" wire:target="filter">
        @forelse ($this->tasks as $task)
            <li wire:key="task-{{ $task->id }}" class="group flex items-start gap-3 px-4 py-3 sm:px-5">
                <button
                    type="button"
                    wire:click="toggle({{ $task->id }})"
                    @class([
                        'mt-0.5 grid size-5 shrink-0 place-items-center rounded-full border-2 transition',
                        'border-brand-600 bg-brand-600 text-white' => $task->isCompleted(),
                        'border-zinc-300 hover:border-brand-500 dark:border-zinc-600 dark:hover:border-brand-400/70' => ! $task->isCompleted(),
                    ])
                    aria-label="{{ $task->isCompleted() ? 'Mark as open' : 'Mark as done' }}"
                >
                    @if ($task->isCompleted())
                        <x-icon name="check" class="size-3" stroke-width="3" />
                    @endif
                </button>

                <div class="min-w-0 flex-1">
                    <p @class(['text-sm', 'text-ink-faint line-through' => $task->isCompleted(), 'font-medium text-ink' => ! $task->isCompleted()])>
                        {{ $task->title }}
                        @if ($task->priority === \App\Enums\TaskPriority::High && ! $task->isCompleted())
                            <x-badge tone="red" class="ml-1 align-middle">High</x-badge>
                        @endif
                    </p>
                    <p class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-ink-faint">
                        <span>Added {{ $task->created_at->format('M j') }}</span>
                        @if ($task->taskable && ! $taskableType)
                            <span aria-hidden="true">·</span>
                            <a href="{{ $task->taskable->adminUrl() }}" wire:navigate class="text-ink-soft hover:text-brand-600 dark:hover:text-brand-300">
                                {{ $task->taskable->typeLabel() }}: <span class="font-medium">{{ $task->taskable->displayName() }}</span> →
                            </a>
                        @endif
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-1">
                    @if ($task->dueLabel())
                        <span @class([
                            'text-xs font-medium whitespace-nowrap',
                            'text-red-600 dark:text-red-400' => $task->isOverdue(),
                            'text-amber-600 dark:text-amber-400' => ! $task->isOverdue() && ! $task->isCompleted() && $task->due_on->isToday(),
                            'text-ink-faint' => $task->isCompleted() || (! $task->isOverdue() && ! $task->due_on->isToday()),
                        ])>{{ $task->dueLabel() }}</span>
                    @endif
                    <button type="button" wire:click="delete({{ $task->id }})" wire:confirm="Delete this to-do?" class="rounded-md p-1 text-ink-faint opacity-100 transition hover:text-red-600 sm:opacity-0 sm:group-hover:opacity-100" aria-label="Delete">
                        <x-icon name="trash" class="size-4" />
                    </button>
                </div>
            </li>
        @empty
            <li><x-empty-state icon="check-circle" title="All caught up" description="No to-dos here. Enjoy the calm." /></li>
        @endforelse
    </ul>

    @if ($limit > 0 && $this->openCount > $limit)
        <a href="{{ route('admin.tasks') }}" wire:navigate class="block border-t border-line px-5 py-3 text-center text-sm font-medium text-brand-600 hover:bg-muted dark:text-brand-400">
            View all {{ $this->openCount }} to-dos
        </a>
    @endif
</x-card>
