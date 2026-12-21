<?php

namespace App\Livewire\Shared;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Message thread between one client and the agency team. Admins may open any
 * client's thread; clients only their own.
 */
class Chat extends Component
{
    #[Locked]
    public int $clientId;

    #[Validate('required|string|max:5000')]
    public string $body = '';

    public function mount(int $clientId): void
    {
        $this->clientId = $clientId;
        $this->authorizeThread();
    }

    #[Computed]
    public function client(): User
    {
        return User::findOrFail($this->clientId);
    }

    /**
     * @return Collection<int, Message>
     */
    #[Computed]
    public function messages(): Collection
    {
        return Message::query()
            ->with('sender')
            ->where('client_id', $this->clientId)
            ->latest()
            ->limit(200)
            ->get()
            ->reverse()
            ->values();
    }

    public function send(): void
    {
        $this->authorizeThread();
        $this->validate();

        Message::create([
            'client_id' => $this->clientId,
            'sender_id' => auth()->id(),
            'body' => trim($this->body),
        ]);

        $this->reset('body');
        unset($this->messages);
    }

    /**
     * Marks messages addressed to the current viewer as read; runs on every render (incl. polling).
     */
    public function rendering(): void
    {
        $markedRead = Message::query()
            ->where('client_id', $this->clientId)
            ->unreadFor(auth()->user())
            ->update(['read_at' => now()]);

        if ($markedRead > 0) {
            $this->dispatch('thread-read');
        }
    }

    /**
     * Whether a message appears on the viewer's own (right) side.
     */
    public function isOwn(Message $message): bool
    {
        return auth()->user()->isAdmin() ? ! $message->isFromClient() : $message->isFromClient();
    }

    private function authorizeThread(): void
    {
        $user = auth()->user();

        abort_unless($user->isAdmin() || $user->id === $this->clientId, 403);
    }
}
