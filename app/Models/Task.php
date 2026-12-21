<?php

namespace App\Models;

use App\Enums\TaskPriority;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['title', 'priority', 'due_on', 'completed_at', 'taskable_type', 'taskable_id', 'assignee_id', 'created_by'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority' => TaskPriority::class,
            'due_on' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * The surrogate or intended parent this to-do is about, if any.
     *
     * @return MorphTo<Model, $this>
     */
    public function taskable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    /**
     * Open tasks first, ordered by due date (undated last), then priority.
     *
     * @param  Builder<static>  $query
     */
    public function scopeInWorkOrder(Builder $query): void
    {
        $query->orderByRaw('completed_at is not null')
            ->orderByRaw('due_on is null')
            ->orderBy('due_on')
            ->orderByRaw("priority = 'high' desc")
            ->latest('id');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isCompleted() && $this->due_on !== null && $this->due_on->lt(today());
    }

    public function toggle(): void
    {
        $this->update(['completed_at' => $this->isCompleted() ? null : now()]);
    }

    /**
     * Human-friendly due label such as "Today", "Tomorrow" or "In 3 days".
     */
    public function dueLabel(): ?string
    {
        if ($this->due_on === null) {
            return null;
        }

        $days = (int) today()->diffInDays($this->due_on, false);

        return match (true) {
            $days === 0 => 'Today',
            $days === 1 => 'Tomorrow',
            $days === -1 => 'Yesterday',
            $days < 0 => abs($days).' days overdue',
            $days < 7 => "In {$days} days",
            default => $this->due_on->format('M j'),
        };
    }
}
