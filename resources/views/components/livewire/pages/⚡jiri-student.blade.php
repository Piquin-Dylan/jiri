<?php

use App\Livewire\Forms\StudentProjectForm;
use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Component;

new class extends Component {

    public StudentProjectForm $form;

    public $jiri;
    public $student;
    public $project;


    public $contact;


    public function mount($jiri, $student): void
    {
        $this->jiri = Jiri::findOrFail($jiri);
        $this->student = Contact::findOrFail($student);
        $this->project = $this->jiri->projects;
        $this->form->contact = $this->student;

        $this->contact = $this->student->projects;

        foreach ($this->contact as $c) {
            $this->form->projects[$c->id] = [
                'selected' => true,
                'link_website' => $c->pivot->link_website,
                'link_github' => $c->pivot->link_github,
                'note' => $c->pivot->note,
            ];
        }


    }

    public function save()
    {
        $this->form->store();
    }
};
?>

<div>
    <div class="flex flex-col mr-4 mb-8">
        <h2 class="title">{{ $jiri->name_project }}</h2>
        <span
            class="text-xl font-light">{{ $jiri->date_jiri }} - {{ $jiri->hours_start }} - {{ $jiri->hours_end }}</span>
    </div>

    <div class="flex flex-col gap-2">

        <span class="text-xl font-bold">Fiche d'évaluation de  {{ $student->name }}</span>
        @if($jiri->date_jiri->isToday())
            <span class="text-[18px] font-light">Attribuez une note pour chaques projets ainsi qu'un commentaire</span>
        @else
            <span class="text-[18px] font-light">Cocher tous les projets que l’élève doit réaliser ainsi qu’insérer les URL correspondantes.</span>
        @endif
    </div>

    @if($jiri->date_jiri->isToday())

        <div class="flex justify-center">

            <div class="w-[250px] rounded-2xl bg-white p-6">
                <label class="block text-large text-center mb-2 font-medium text-gray-700">
                    Note globale pour l'évaluation de {{ $student->name }}
                </label>

                <div class="flex items-center bg-[#F9FAFC] rounded-xl p-4">
                    <div class="w-[100px]">
                        <input
                            model=""
                            name=""
                            type="number"
                            step="0.5"
                            min="0"
                            max="20"/>
                    </div>
                    <span class="font-bold text-gray-800 text-lg">/ 20</span>
                </div>
            </div>
        </div>

    @endif


    <form wire:submit="save">
        @foreach($project as $p)
            <div class="flex flex-col gap-4 px-6 py-6 mb-6 mt-6 border  border-[#385A87] rounded-2xl">
                <div class="flex flex-row gap-4 ">
                    <input class="w-[24px]" wire:model="form.projects.{{ $p->id }}.selected" type="checkbox">
                    <span class="text-xl font-bold">{{ $p->name_project }}</span>

                </div>

                <x-form.input model="form.projects.{{ $p->id }}.link_website"
                              name="website-{{ $p->id }}" label="Lien du site" type="text"
                              placeHolder="https://site-client.com"></x-form.input>

                <x-form.input model="form.projects.{{ $p->id }}.link_github"
                              name="github-{{ $p->id }}" label="Lien du github"
                              type="text"
                              placeHolder="https://github.com/site-client"></x-form.input>


                @if($jiri->date_jiri->isToday())

                    <x-form.input model=""
                                  name="" label="Commentaire pour le {{$p->name_project}}" type="text"></x-form.input>
                    <x-form.input model="form.note.{{ $p->id }}.note"
                                  name="note-{{ $p->id }}" label="Note sur 20 pour le {{$p->name_project}}"
                                  type="text"></x-form.input>

                @endif
            </div>
        @endforeach

        <div class="grid py-6">
            <x-button name="Enregistrer"></x-button>
        </div>
    </form>
</div>
