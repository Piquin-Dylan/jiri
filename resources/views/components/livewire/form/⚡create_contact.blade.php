<?php

use App\Enums\ContactRole;
use App\Livewire\Forms\CreateContact;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {

    use WithFileUploads;

    public CreateContact $form;

    public ?string $jiriId = null;

    public function save(): void
    {
        $this->form->store();

        $this->dispatch('close-contact');
        $this->dispatch('data-created');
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

                       :options="ContactRole::cases()"></x-form.select>
        @endif

        <x-form.input label="Photo" name="photo" type="file" model="form.photo"></x-form.input>

        <div class="grid mt-4">
            <x-button name="Créer le Contact"></x-button>
        </div>
    </form>
</div>
