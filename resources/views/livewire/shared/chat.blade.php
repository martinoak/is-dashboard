<div wire:poll.8s class="flex h-full min-h-0 flex-col">
    <div
        x-data
        x-init="
            const scroll = () => $el.scrollTop = $el.scrollHeight;
            scroll();
            new MutationObserver(scroll).observe($el, { childList: true, subtree: true });
        "
        class="min-h-0 flex-1 space-y-3 overflow-y-auto px-4 py-5 sm:px-6"
    >
        @php($previousDay = null)
        @forelse ($this->messages as $message)
            @php($own = $this->isOwn($message))
            @php($day = $message->created_at->isToday() ? 'Today' : ($message->created_at->isYesterday() ? 'Yesterday' : $message->created_at->format('D, M j')))

            @if ($day !== $previousDay)
                <p class="py-2 text-center text-[11px] font-semibold uppercase tracking-wider text-ink-faint">{{ $day }}</p>
                @php($previousDay = $day)
            @endif

            <div wire:key="message-{{ $message->id }}" @class(['flex gap-2', 'justify-end' => $own])>
                @unless ($own)
                    <x-avatar :initials="$message->sender->initials()" size="sm" class="mt-auto" />
                @endunless
                <div @class(['max-w-[80%] sm:max-w-[70%]'])>
                    <div @class([
                        'rounded-2xl px-3.5 py-2 text-sm whitespace-pre-line break-words',
                        'rounded-br-md bg-brand-600 text-white' => $own,
                        'rounded-bl-md bg-muted text-ink' => ! $own,
                    ])>{{ $message->body }}</div>
                    <p @class(['mt-1 px-1 text-[11px] text-ink-faint', 'text-right' => $own])>
                        @unless ($own) {{ $message->sender->name }} · @endunless
                        {{ $message->created_at->format('g:i A') }}
                        @if ($own && $message->read_at) · Seen @endif
                    </p>
                </div>
            </div>
        @empty
            <x-empty-state icon="chat" title="No messages yet" description="Say hello — replies show up here automatically." />
        @endforelse
    </div>

    <form wire:submit="send" class="flex items-end gap-2 border-t border-line bg-surface p-3 sm:p-4">
        <textarea
            wire:model="body"
            rows="1"
            placeholder="Write a message…"
            aria-label="Message"
            x-data
            x-on:keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); $wire.send() }"
            x-on:input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 160) + 'px'"
            class="block max-h-40 min-h-10 flex-1 resize-none rounded-xl border border-line bg-muted px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-faint focus:border-brand-500 focus:bg-surface focus:ring-3 focus:ring-brand-500/15 focus:outline-none"
        ></textarea>
        <x-button type="submit" class="size-10! px-0!" aria-label="Send" wire:loading.attr="disabled" wire:target="send">
            <x-icon name="send" class="size-[18px]" />
        </x-button>
    </form>
</div>
