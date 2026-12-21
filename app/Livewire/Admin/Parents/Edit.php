<?php

namespace App\Livewire\Admin\Parents;

use App\Livewire\Forms\ParentForm;
use App\Models\IntendedParent;
use Livewire\Component;

class Edit extends Component
{
    public ParentForm $form;

    public function mount(?IntendedParent $parent = null): void
    {
        if ($parent?->exists) {
            $this->form->setParent($parent);
        }
    }

    public function save(): void
    {
        $isNew = $this->form->parent === null;
        $parent = $this->form->save();

        session()->flash('toast', $isNew ? 'Intended parents added' : 'Changes saved');

        $this->redirectRoute('admin.parents.show', $parent, navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.parents.edit')
            ->title($this->form->parent ? 'Edit '.$this->form->parent->displayName() : 'Add intended parents');
    }
}
