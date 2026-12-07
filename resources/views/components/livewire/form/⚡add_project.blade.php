<?php

use App\Livewire\Forms\AddProject;
use App\Models\Jiri;
use App\Models\Project;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public AddProject $form;
    public Jiri $jiri;

    public $search_project;

    #[On('data-created')]
    public function refresh()
    {
    }

    public function mount(Jiri $jiri): void
    {
        $this->form->jiri = $jiri;


        $this->form->project = $this->jiri->projects
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();
    }

    #[\Livewire\Attributes\Computed]
    public function projects()
    {
        return Project::where('projects.name_project', 'like', "%{$this->search_project}%")->get();
    }

    public function save(): void
    {
        $this->form->store();

        $this->dispatch('close-project');
        $this->dispatch('data-added');
    }
};
?>

<div>


    <form class="form" wire:submit.prevent="save">
        <x-form.title_subtitle title="Ajouter un projet"
                               subtitle="Ajouter des projets a votre jiri"></x-form.title_subtitle>
        <x-search-bar wire:model.live="search_project" class="mt-6 mb-6"
                      placeHolder="Rechercher un projet"></x-search-bar>

        @foreach($this->projects as $project)
            <div class="flex row justify-between mb-6">
                <div>
                    <span class="text-[16px] font-bold">{{$project->name_project}}</span>
                    <p class="text-[14px] mt-2">{{$project->description}}</p>
                </div>
                <input value="{{$project->id}}" type="checkbox" wire:model="form.project">
            </div>
        @endforeach


        <div class="grid mt-4">
            <x-button name="Enregistrer le projet au jiri"></x-button>
        </div>
        <div class="flex items-center gap-4 mt-6">
            <div class="flex-1 border-t border-gray-300"></div>
            <span class="text-sm text-gray-500 uppercase">ou</span>
            <div class="flex-1 border-t border-gray-300"></div>
        </div>
    </form>


    <x-drawer event="Créer un projet"
              openEvent="data-created"
              :showButton="true">
        <livewire:livewire.form.create_project></livewire:livewire.form.create_project>
    </x-drawer>
</div>
