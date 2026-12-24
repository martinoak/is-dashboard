<?php

namespace App\Livewire\Auth;

use App\Livewire\Concerns\ShowsSessionErrors;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Second sign-in step for accounts with two-factor authentication.
 */
#[Layout('layouts::guest')]
#[Title('Two-factor code')]
class TwoFactorChallenge extends Component
{
    use ShowsSessionErrors;

    public bool $useRecoveryCode = false;

    public function mount(): void
    {
        if (! session()->has('login.id')) {
            $this->redirectRoute('login');
        }
    }
}
