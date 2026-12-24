<?php

namespace App\Livewire\Auth;

use App\Livewire\Concerns\ShowsSessionErrors;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::guest')]
#[Title('Confirm your password')]
class ConfirmPassword extends Component
{
    use ShowsSessionErrors;
}
