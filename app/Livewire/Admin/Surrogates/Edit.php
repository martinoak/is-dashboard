<?php

namespace App\Livewire\Admin\Surrogates;

use App\Actions\InviteSurrogate;
use App\Livewire\Forms\SurrogateForm;
use App\Models\Surrogate;
use Livewire\Component;

class Edit extends Component
{
    public SurrogateForm $form;

    public function mount(?Surrogate $surrogate = null): void
    {
        if ($surrogate?->exists) {
            $this->form->setSurrogate($surrogate);
        }
    }

    public function save(InviteSurrogate $invite): void
    {
        if ($this->form->surrogate) {
            $surrogate = $this->form->save();
            $message = 'Changes saved';
        } else {
            $surrogate = $invite->handle($this->form->validateInvitation());
            $message = $invite->send($surrogate->user)
                ? 'Surrogate added and invitation sent'
                : 'Surrogate added, but the invitation email could not be sent';
        }

        session()->flash('toast', $message);

        $this->redirectRoute('admin.surrogates.show', $surrogate, navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.surrogates.edit')
            ->title($this->form->surrogate ? 'Edit '.$this->form->surrogate->displayName() : 'Add surrogate');
    }
}
