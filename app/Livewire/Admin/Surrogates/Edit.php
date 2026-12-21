<?php

namespace App\Livewire\Admin\Surrogates;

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

    public function save(): void
    {
        $isNew = $this->form->surrogate === null;
        $surrogate = $this->form->save();

        session()->flash('toast', $isNew ? 'Surrogate added' : 'Changes saved');

        $this->redirectRoute('admin.surrogates.show', $surrogate, navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.surrogates.edit')
            ->title($this->form->surrogate ? 'Edit '.$this->form->surrogate->displayName() : 'Add surrogate');
    }
}
