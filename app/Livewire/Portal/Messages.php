<?php

namespace App\Livewire\Portal;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Messages')]
class Messages extends Component
{
    public function render(): string
    {
        return <<<'BLADE'
            <div class="mx-auto max-w-3xl">
                <x-page-header title="Messages" description="Chat with your agency team. We usually reply within a few hours." class="hidden sm:flex" />
                <div class="h-[calc(100dvh-7.5rem)] overflow-hidden rounded-2xl border border-line bg-surface shadow-xs sm:h-[calc(100dvh-13rem)] lg:h-[calc(100dvh-12rem)]">
                    <livewire:shared.chat :client-id="auth()->id()" />
                </div>
            </div>
        BLADE;
    }
}
