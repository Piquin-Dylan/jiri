<?php

namespace App\Livewire\Forms;

use App\Models\Jiri;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CreateProject extends Form
{

    public ?Jiri $jiri = null;
    public Project $project;


    #[Validate('required')]
    public $name_project = '';

    #[Validate('required')]
    public $description = '';

    #[Validate('required')]
    public $link = '';

    #[Validate('required')]
    public $tasks = '';

    public function store(): void
    {
        $this->validate();

        $user = Auth::user()->getAuthIdentifier();

        $project = Project::create([
            'name_project' => $this->name_project,
            'description' => $this->description,
            'link' => $this->link,
            'task' => $this->tasks,
            'user_id' => $user,
        ]);

        if ($this->jiri !== null) {
            $this->jiri->projects()->syncWithoutDetaching($project->id);
        }
    }
}
