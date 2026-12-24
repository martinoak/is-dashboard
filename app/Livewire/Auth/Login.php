<?php

namespace App\Livewire\Auth;

use App\Livewire\Concerns\ShowsSessionErrors;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The sign-in page. The form posts to Fortify, which handles throttling,
 * "keep me signed in" and the two-factor challenge.
 */
#[Layout('layouts::guest')]
#[Title('Sign in')]
class Login extends Component
{
    use ShowsSessionErrors;

    public string $email = '';

    public string $password = '';

    public function mount(): void
    {
        $this->email = (string) old('email', '');
    }

    /**
     * Demo shortcut shown on the sign-in page outside production.
     */
    public function fillDemo(string $email): void
    {
        abort_if(app()->isProduction(), 404);

        $this->email = $email;
        $this->password = 'password';
    }
}
