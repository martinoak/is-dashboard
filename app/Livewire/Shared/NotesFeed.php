<?php

namespace App\Livewire\Shared;

use App\Models\Note;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Internal notes, team-wide or attached to a profile / match. Only the author may edit a note.
 */
class NotesFeed extends Component
{
    #[Locked]
    public ?string $notableType = null;

    #[Locked]
    public ?int $notableId = null;

    public string $sort = 'newest';

    public bool $showForm = false;

    #[Validate('required|string|max:5000')]
    public string $body = '';

    #[Locked]
    public ?int $editingId = null;

    public string $editingBody = '';

    /**
     * Notes grouped by the day they were written.
     *
     * @return Collection<string, Collection<int, Note>>
     */
    #[Computed]
    public function notesByDay(): Collection
    {
        return $this->scopedQuery()
            ->with('author')
            ->orderBy('created_at', $this->sort === 'oldest' ? 'asc' : 'desc')
            ->get()
            ->groupBy(fn (Note $note): string => $note->created_at->format('D, M j, Y'));
    }

    public function add(): void
    {
        $this->validateOnly('body');

        Note::create([
            'body' => $this->body,
            'author_id' => auth()->id(),
            'notable_type' => $this->notableType,
            'notable_id' => $this->notableId,
        ]);

        $this->reset('body', 'showForm');
        $this->dispatch('toast', message: 'Note added');
    }

    public function edit(int $noteId): void
    {
        $note = $this->ownedNote($noteId);

        $this->editingId = $note->id;
        $this->editingBody = $note->body;
    }

    public function update(): void
    {
        $this->validate(['editingBody' => 'required|string|max:5000']);

        $this->ownedNote($this->editingId)->update(['body' => $this->editingBody]);

        $this->cancelEdit();
    }

    public function cancelEdit(): void
    {
        $this->reset('editingId', 'editingBody');
    }

    public function delete(int $noteId): void
    {
        $this->ownedNote($noteId)->delete();
    }

    private function ownedNote(?int $noteId): Note
    {
        return $this->scopedQuery()->where('author_id', auth()->id())->findOrFail($noteId);
    }

    /**
     * @return Builder<Note>
     */
    private function scopedQuery(): Builder
    {
        return Note::query()
            ->where('notable_type', $this->notableType)
            ->where('notable_id', $this->notableId);
    }
}
