<?php

use App\Livewire\Forms\StudentProjectForm;
use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Component;

new class extends Component {

    public StudentProjectForm $form;

    public $jiri;
    public $student;

    public function mount($jiri, $student): void
    {
        $this->jiri = Jiri::findOrFail($jiri);
        $this->student = Contact::findOrFail($student);
        $this->form->contact = $this->student;

        $studentProjectExist = $this->student->jiriProjects->keyBy('id');

        foreach ($this->jiri->projects as $p) {
            $jiriProjectId = $p->pivot->id;
            $saved = $studentProjectExist->get($jiriProjectId)?->pivot;

            $this->form->projects[$jiriProjectId] = [
                'selected' => $saved !== null,
                'link_website' => $saved?->link_website,
                'link_github' => $saved?->link_github,
            ];
        }
    }

    public function save()
    {
        $this->form->store();
    }


    public function saveNoteUser()
    {

    }
};
?>

<div>
    <x-fil-dariane :items="[
        ['name' => 'Jiris', 'link' => route('jiri')],
        ['name' => $jiri->name_project, 'link' => route('jiri-edit', $jiri->id)],
        ['name' =>'Evaluation de ' . $student->name],
    ]"/>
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
        @foreach($jiri->projects as $p)
            @php($jiriProjectId = $p->pivot->id)

            <div
                class="flex flex-col gap-4 px-6 py-6 mb-6 mt-6 border border-[#385A87] rounded-2xl">
                <div class="flex flex-row gap-4">
                    <input class="w-[24px]"
                           wire:model="form.projects.{{ $jiriProjectId }}.selected"
                           type="checkbox">
                    <span class="text-xl font-bold">{{ $p->name_project }}</span> - <a href="{{$p->link}}">Lien du
                        cahier des charges {{$p->link}}</a>
                </div>

                <x-form.input model="form.projects.{{ $jiriProjectId }}.link_website"
                              name="website-{{ $jiriProjectId }}"
                              label="Lien du site" type="text"
                              placeHolder="https://site-client.com"></x-form.input>

                <x-form.input model="form.projects.{{ $jiriProjectId }}.link_github"
                              name="github-{{ $jiriProjectId }}"
                              label="Lien du github" type="text"
                              placeHolder="https://github.com/site-client"></x-form.input>

                @if($jiri->date_jiri->isToday())
                    <x-form.input model="form.projects.{{ $jiriProjectId }}.comment"
                                  name="comment-{{ $jiriProjectId }}"
                                  label="Commentaire pour le {{ $p->name_project }}"
                                  type="text"></x-form.input>

                    <x-form.input model="form.projects.{{ $jiriProjectId }}.note"
                                  name="note-{{ $jiriProjectId }}"
                                  label="Note sur 20 pour le {{ $p->name_project }}"
                                  type="number"></x-form.input>
                @endif
            </div>
        @endforeach

        <div class="grid py-6">
            <x-button name="Enregistrer"></x-button>
        </div>
    </form>
</div>
