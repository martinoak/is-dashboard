<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Agency inbox: one thread per client with portal access.
 */
#[Title('Messages')]
class Messages extends Component
{
    #[Url(as: 'client', except: null)]
    public ?int $clientId = null;

    public string $search = '';

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function threads(): Collection
    {
        return User::query()
            ->whereIn('role', [UserRole::Surrogate, UserRole::Parent])
            ->when($this->search !== '', fn (Builder $query) => $query->whereLike('name', "%{$this->search}%"))
            ->withMax('thread as last_message_at', 'created_at')
            ->withCount(['thread as unread_count' => fn (Builder $query) => $query->whereNull('read_at')->whereColumn('sender_id', 'client_id')])
            ->with(['thread' => fn ($query) => $query->latest()->limit(1)])
            ->orderByDesc('last_message_at')
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function selectedClient(): ?User
    {
        return $this->clientId ? User::whereIn('role', [UserRole::Surrogate, UserRole::Parent])->find($this->clientId) : null;
    }

    public function open(int $clientId): void
    {
        $this->clientId = $clientId;
    }

    #[On('thread-read')]
    public function refreshThreads(): void
    {
        unset($this->threads);
    }

    public function close(): void
    {
        $this->clientId = null;
    }

    public function lastMessage(User $client): ?Message
    {
        return $client->thread->first();
    }
}
