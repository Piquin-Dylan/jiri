<?php

use App\Livewire\Forms\StudentProjectForm;
use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {

    public StudentProjectForm $form;

    public $jiri;
    public $student;
    public $project;

    public $token;

    public $evaluator;

    public $contact;

    public function mount($jiri, $student, $token): void
    {

        $this->jiri = Jiri::findOrFail($jiri);
        $this->student = Contact::findOrFail($student);
        $this->form->contact = $this->student;

        $this->token = $token;

        $this->evaluator = \Illuminate\Support\Facades\DB::table('contact_jiri')->where('token', $token)->value('id');
        $studentProjectExist = $this->student->jiriProjects->keyBy('id');

        foreach ($this->projects as $p) {
            $jiriProjectId = $p->pivot->id;
            $saved = $studentProjectExist->get($jiriProjectId)?->pivot;

            $this->form->projects[$jiriProjectId] = [
                'selected' => $saved !== null,
                'link_website' => $saved?->link_website,
                'link_github' => $saved?->link_github,
                'note' => $saved?->score,
                'comment' => $saved?->comment,

            ];
        }

        /* foreach ($this->projects as $p) {
             $jiriProjectId = $p->pivot->id;
             $saved = $studentProjectExist->get($jiriProjectId)?->pivot;

             $this->form->projects[$jiriProjectId] = [
                 'note' => $saved?->score,
                 'comment' => $saved?->comment,
             ];
         }*/
    }

    #[Computed]
    public function projects()
    {
        $studentJiriProjectIds = $this->student->jiriProjects->pluck('id');

        return $this->jiri->projects
            ->filter(fn($p) => $studentJiriProjectIds->contains($p->pivot->id));
    }

    public function save()
    {
        $this->form->store();
    }

    public function saveNoteEvaluator()
    {
        foreach ($this->form->projects as $projectId => $data) {
            DB::table('scores')->insert(
                [
                    'contact_project_id' => $projectId,
                    'evaluator_id' => $this->evaluator,
                    'score' => $data['note'],
                    'comment' => $data['comment'],
                ],
            );
        }
    }
};
?>

<div>
    <x-fil-dariane :items="[
        ['name' => 'Listes des élèves', 'link' => route('jiri-evaluator', $token)],
        ['name' => $student->name],
    ]"/>
    <div class="flex flex-col mr-4 mb-8">
        <h2 class="title">{{ $jiri->name_project }}</h2>
        <span
            class="text-xl font-light">{{ $jiri->date_jiri }} - {{ $jiri->hours_start }} - {{ $jiri->hours_end }}</span>
    </div>

    <div class="flex flex-col gap-2">
        <span class="title">Evaluation de {{ $student->name }}</span>
        <span class="text-[18px] font-light">Attribuez une note pour chaques projets ainsi qu'un commentaire</span>
    </div>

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

    <x-form.input model="" name="" label="Commentaire globale pour l'évaluation de  {{$student->name}}"
                  type="text"></x-form.input>

    <form wire:submit="saveNoteEvaluator">

        @forelse($this->projects as $p)
            @php($jiriProjectId = $p->pivot->id)
            <div
                class="flex flex-col gap-4 px-6 py-6 mb-6 mt-6 border border-[#385A87] rounded-2xl">

                <div class="flex flex-row gap-4">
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

                <x-form.input model="form.projects.{{ $jiriProjectId }}.comment"
                              name="comment-{{ $jiriProjectId }}"
                              label="Commentaire pour le {{ $p->name_project }}"
                              type="text"></x-form.input>

                <x-form.input model="form.projects.{{ $jiriProjectId }}.note"
                              name="note-{{ $jiriProjectId }}"
                              label="Note sur 20 pour le {{ $p->name_project }}"
                              type="number"></x-form.input>
            </div>

        @empty
            <p class="mt-6 text-gray-500">Aucun projet n'est associé à {{ $student->name }} pour ce jiri.</p>
        @endforelse

        <div class="grid py-6">
            <x-button name="Enregistrer"></x-button>
        </div>

    </form>
</div>

