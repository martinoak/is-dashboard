<?php

namespace App\Livewire\Portal;

use App\Models\Appointment;
use App\Models\IntendedParent;
use App\Models\Message;
use App\Models\Surrogate;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Client home: where they are in their journey, their match and what’s next.
 */
#[Title('My journey')]
class Dashboard extends Component
{
    #[Computed]
    public function profile(): Surrogate|IntendedParent
    {
        $profile = auth()->user()->profile();

        abort_if($profile === null, 404);

        return $profile->load($profile instanceof Surrogate ? 'activeJourney.intendedParent' : 'activeJourney.surrogate');
    }

    /**
     * @return Collection<int, Appointment>
     */
    #[Computed]
    public function appointments(): Collection
    {
        return Appointment::query()->forProfile($this->profile)->upcoming()->limit(4)->get();
    }

    #[Computed]
    public function latestMessage(): ?Message
    {
        return auth()->user()->thread()->with('sender')->latest()->first();
    }

    #[Computed]
    public function unreadCount(): int
    {
        return Message::query()->unreadFor(auth()->user())->count();
    }
}
