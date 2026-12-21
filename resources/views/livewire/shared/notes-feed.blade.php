<x-card title="Internal notes" description="Only visible to your team" :padded="false">
    <x-slot:actions>
        <select wire:model.live="sort" class="h-8 rounded-lg border border-line bg-surface px-2 text-xs text-ink-soft focus:outline-none" aria-label="Sort notes">
            <option value="newest">Newest first</option>
            <option value="oldest">Oldest first</option>
        </select>
        <x-button size="sm" variant="secondary" icon="plus" wire:click="$toggle('showForm')">Add note</x-button>
    </x-slot:actions>

    @if ($showForm)
        <form wire:submit="add" class="space-y-3 border-b border-line bg-muted/50 p-4 sm:px-5">
            <x-form.textarea wire:model="body" placeholder="Share an update with the team…" aria-label="Note" autofocus />
            <div class="flex justify-end gap-2">
                <x-button variant="ghost" size="sm" wire:click="$set('showForm', false)">Cancel</x-button>
                <x-button type="submit" size="sm">Post note</x-button>
            </div>
        </form>
    @endif

    <div class="max-h-[28rem] overflow-y-auto px-4 sm:px-5">
        @forelse ($this->notesByDay as $day => $notes)
            <p class="sticky top-0 z-10 bg-surface pb-2 pt-4 text-[11px] font-semibold uppercase tracking-wider text-ink-faint">{{ $day }}</p>
            <ul class="space-y-4 pb-2">
                @foreach ($notes as $note)
                    <li wire:key="note-{{ $note->id }}" class="flex gap-3">
                        <x-avatar :initials="$note->author->initials()" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm">
                                <span class="font-medium text-ink">{{ $note->author->name }}</span>
                                <span class="text-xs text-ink-faint">· {{ $note->created_at->format('g:i A') }}</span>
                            </p>

                            @if ($editingId === $note->id)
                                <form wire:submit="update" class="mt-2 space-y-2">
                                    <x-form.textarea wire:model="editingBody" aria-label="Edit note" />
                                    <div class="flex gap-2">
                                        <x-button type="submit" size="sm">Save</x-button>
                                        <x-button size="sm" variant="ghost" wire:click="cancelEdit">Cancel</x-button>
                                    </div>
                                </form>
                            @else
                                <p class="mt-0.5 whitespace-pre-line text-sm text-ink-soft">{{ $note->body }}</p>
                                @if ($note->author_id === auth()->id())
                                    <div class="mt-1 flex gap-3 text-xs">
                                        <button type="button" wire:click="edit({{ $note->id }})" class="text-ink-faint hover:text-ink">Edit</button>
                                        <button type="button" wire:click="delete({{ $note->id }})" wire:confirm="Delete this note?" class="text-ink-faint hover:text-red-600">Delete</button>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @empty
            <x-empty-state icon="document" title="No notes yet" description="Notes help the whole team stay in the loop." />
        @endforelse
    </div>
</x-card>
