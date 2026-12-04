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


    public function mount($jiri, $student)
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
    <div class="flex justify-between mr-4 mb-8">
        <h2 class="title">{{ $jiri->name_project }}</h2>
        <span class="title">{{ $jiri->date_jiri }} - {{ $jiri->hours_start }} - {{ $jiri->hours_end }}</span>
    </div>

    <span class="title">Fiche de {{ $student->name }}</span>


        @foreach($project as $p)
            <div class="flex flex-col gap-4 px-6 py-6 mb-6 mt-6 border  border-[#385A87] rounded-2xl">
                <div class="flex flex-col gap-4 ">
                    <div>
                    <span class="text-xl font-bold">{{ $p->name_project }}</span>
                    <span> Lien du site : {{$form->projects[$p->id]['link_website'] ?? ''}}</span>
                    </div>
                    <span class="text-xl font-bold">{{ $p->description }}</span>
                </div>
            </div>
        @endforeach
</div>
