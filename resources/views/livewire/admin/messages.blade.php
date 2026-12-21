<div>
    <x-page-header title="Messages" description="Conversations with surrogates and intended parents." class="hidden sm:flex" />

    <div class="flex h-[calc(100dvh-7.5rem)] overflow-hidden rounded-2xl border border-line bg-surface shadow-xs sm:h-[calc(100dvh-13rem)] lg:h-[calc(100dvh-12rem)]">
        {{-- Thread list (hidden on phones while a thread is open) --}}
        <aside @class(['w-full flex-col border-line md:flex md:w-80 md:border-r', 'hidden' => $clientId, 'flex' => ! $clientId])>
            <div class="border-b border-line p-3">
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-faint" />
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search clients…" aria-label="Search clients"
                           class="h-9 w-full rounded-lg border border-line bg-muted pl-9 pr-3 text-sm text-ink placeholder:text-ink-faint focus:border-brand-500 focus:outline-none">
                </div>
            </div>
            <ul class="flex-1 overflow-y-auto">
                @forelse ($this->threads as $client)
                    @php($lastMessage = $this->lastMessage($client))
                    <li wire:key="thread-{{ $client->id }}">
                        <button type="button" wire:click="open({{ $client->id }})" @class([
                            'flex w-full items-center gap-3 px-4 py-3 text-left transition',
                            'bg-brand-50 dark:bg-brand-500/10' => $clientId === $client->id,
                            'hover:bg-muted/60' => $clientId !== $client->id,
                        ])>
                            <x-avatar :initials="$client->initials()" />
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-2">
                                    <span @class(['truncate text-sm text-ink', 'font-semibold' => $client->unread_count, 'font-medium' => ! $client->unread_count])>{{ $client->name }}</span>
                                    @if ($lastMessage)
                                        <span class="shrink-0 text-[11px] text-ink-faint">{{ $lastMessage->created_at->isToday() ? $lastMessage->created_at->format('g:i A') : $lastMessage->created_at->format('M j') }}</span>
                                    @endif
                                </span>
                                <span class="flex items-center justify-between gap-2">
                                    <span class="truncate text-xs text-ink-faint">{{ $lastMessage ? \Illuminate\Support\Str::limit($lastMessage->body, 48) : $client->role->label() }}</span>
                                    @if ($client->unread_count)
                                        <span class="grid size-5 shrink-0 place-items-center rounded-full bg-brand-600 text-[10px] font-semibold text-white">{{ $client->unread_count }}</span>
                                    @endif
                                </span>
                            </span>
                        </button>
                    </li>
                @empty
                    <li><x-empty-state icon="chat" title="No clients with portal access" description="Grant portal access from a profile to start messaging." /></li>
                @endforelse
            </ul>
        </aside>

        {{-- Conversation --}}
        <section @class(['min-w-0 flex-1 flex-col', 'flex' => $clientId, 'hidden md:flex' => ! $clientId])>
            @if ($this->selectedClient)
                <header class="flex items-center gap-3 border-b border-line px-3 py-3 sm:px-5">
                    <button type="button" wire:click="close" class="rounded-lg p-1.5 text-ink-soft hover:bg-muted md:hidden" aria-label="Back to conversations"><x-icon name="arrow-left" /></button>
                    <x-avatar :initials="$this->selectedClient->initials()" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ $this->selectedClient->name }}</p>
                        <p class="text-xs text-ink-faint">{{ $this->selectedClient->role->label() }}</p>
                    </div>
                </header>
                <div class="min-h-0 flex-1">
                    <livewire:shared.chat :client-id="$this->selectedClient->id" :key="'chat-'.$this->selectedClient->id" />
                </div>
            @else
                <div class="grid flex-1 place-items-center">
                    <x-empty-state icon="chat" title="Select a conversation" description="Pick a client on the left to read and reply." />
                </div>
            @endif
        </section>
    </div>
</div>
