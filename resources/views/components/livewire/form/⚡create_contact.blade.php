<?php

use App\Livewire\Forms\CreateContact;
use App\Models\Jiri;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {

    use WithFileUploads;

    public CreateContact $form;

    public Jiri $jiri;


    public ?string $jiriId = null;


    public function mount(?Jiri $jiri = null)
    {
        $this->form->jiri = $jiri;
    }

    public function save(): void
    {
        $this->form->store();
        $this->form->reset(['name', 'email', 'photo', 'role']);

        $this->dispatch('close-contact');
        $this->dispatch('close-drawer');
        $this->dispatch('data-created');
        $this->dispatch('data-added');

    }
};
?>

<div>
    <form wire:submit.prevent="save" class="form">
        <x-form.title_subtitle title="Création d'un contact"
                               subtitle="Créer votre premier contact pour gérer votre jury"></x-form.title_subtitle>
        <x-form.input label="Nom Complet" name="project" type="text" placeHolder="John Dupont"
                      model="form.name"></x-form.input>
        <x-form.input label="Email" name="desc" type="text" model="form.email"></x-form.input>

        @if($jiriId)
            <x-form.select label_name="role" for_label="role" name="role" id="role"
                           :options="\App\Enums\ContactRole::cases()" wire:model="form.role"></x-form.select>
        @endif

        <x-form.input label="Photo" name="photo" type="file" model="form.photo"></x-form.input>
        @if($this->form->photo)
            <img src="{{$this->form->photo->temporaryUrl()}}" alt="pas dispos" class="w-52 h-52">
        @endif

        <div class="grid mt-4">
            <x-button name="Créer le Contact"></x-button>
        </div>
    </form>
</div>
