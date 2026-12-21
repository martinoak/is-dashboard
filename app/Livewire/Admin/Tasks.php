<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('To-Dos')]
class Tasks extends Component
{
    public function render(): string
    {
        return <<<'BLADE'
            <div class="mx-auto max-w-4xl">
                <x-page-header title="To-Dos" description="Everything your team needs to follow up on." />
                <livewire:shared.task-list />
            </div>
        BLADE;
    }
}
