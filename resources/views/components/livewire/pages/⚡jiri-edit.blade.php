<?php

use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Jiri-edit')] class extends Component {


    public Jiri $jiri;

    public $search_contact = "";
    public $search_project = "";


    #[\Livewire\Attributes\Url]
    public string $filter = 'evaluators';

    public $contact;
    public $evaluator;


    #[On('data-added')]
    public function refresh()
    {
    }

    public function mount($jiri = null, $token = null)
    {

        if ($jiri instanceof Jiri) {
            $this->jiri = $jiri;
        } else {
            $this->jiri = Jiri::findOrFail($jiri);
        }
    }

    #[Computed]
    public function evaluatorCount()
    {
        return $this->jiri->evaluators()->count();
    }

    #[Computed]
    public function evaluatedCount()
    {
        return $this->jiri->evaluated()->count();
    }

    #[Computed]
    public function hasParticipants()
    {
        return ($this->evaluatorCount + $this->evaluatedCount) > 0;
    }


    #[\Livewire\Attributes\Computed]
    public function contacts()
    {
        return $this->jiri->{$this->filter}()
            ->when($this->search_contact, fn($q) => $q->where('contacts.name', 'like', "%{$this->search_contact}%"))
            ->get();
    }

    #[\Livewire\Attributes\Computed]
    public function projects()
    {
        return $this->jiri->projects()->when($this->search_project, fn($q) => $q->where('projects.name_project', 'like', "%{$this->search_project}%"))->get();
    }


    public function deleteContact($contactId): void
    {
        $this->jiri->contacts()->detach($contactId);
    }

    public function deleteProject($projectId): void
    {
        $this->jiri->projects()->detach($projectId);
    }

    #[\Livewire\Attributes\Computed]
    public function evaluators()
    {
        return $this->jiri->evaluators;
    }

    public function sentMail(): void
    {


        $jiri = $this->jiri;

        foreach ($this->evaluators as $evaluator) {
            $token = Str::random(64);

            DB::table('contact_jiri')->where('contact_id', $evaluator->id)->update([
                'token' => $token,
            ]);

            Mail::to($evaluator->email)
                ->send(new \App\Mail\EvaluatorsEmail($evaluator, $jiri, $token));
        }

        $this->dispatch('close-start');
        $this->dispatch('toast', message: 'Les emails ont bien été envoyés aux évaluateurs.');

    }
};
?>

<div>
    <x-fil-dariane :items="[
        ['name' => 'Jiris', 'link' => route('jiri')],
        ['name' => $jiri->name_project],
    ]"/>

    <x-toast></x-toast>
    <div class="flex  mr-4 mt-6 mb-8">
        <dvi class="flex flex-col gap-2 justify-center">
            <h2 class="title">{{ $jiri->name_project }}</h2>
            <div class="flex flex-row gap-2 text-xl font-light">
        <span class="flex items-center gap-2">
        {{ \Carbon\Carbon::parse($jiri->date_jiri)->translatedFormat('l d F Y') }}
        </span>
                <span class="flex items-center gap-2">{{ $jiri->hours_start }} – {{ $jiri->hours_end }}</span>
            </div>
        </dvi>
        <x-modal name="start">
            <div class="mt-8 mb-6 ml-4">
                <x-form.title_subtitle title="Envoi d'email aux évaluateurs"
                                       subtitle="Envoyer un email à tous les évaluateurs en démarrant le jiri"></x-form.title_subtitle>
            </div>

            <x-slot:empty_content>
                <x-empty-state action="Démarrer le jiri" open-event="open-start" :jiri="$jiri"/>
            </x-slot:empty_content>

            @foreach($this->evaluators as $e)
                <x-contact-card name="{{ $e->name }}" email="{{ $e->email }}"/>
            @endforeach

            <div class="grid px-6 py-6">
                <x-button wire:click="sentMail()" name="Envoyer le mail"/>

            </div>
        </x-modal>

    </div>

    <x-modal name="project">
        <x-slot:empty_content>
            <x-empty-state title="Listes des projets du jiri"
                           :information="$this->projects->isEmpty() ? 'Aucun projet pour le moment est associé au jiri' : null"
                           action="Ajouter un Projet"
                           open-event="open-project"
                           :jiri="$jiri"/>
        </x-slot:empty_content>
        <livewire:livewire.form.add_project :jiri="$jiri"/>
    </x-modal>

    <div class="md:flex md:justify-between mb-16 flex-wrap">
        @foreach($this->projects as $p)
            <x-project-card title="{{ $p->name_project }}" content="{{ $p->description }}" link="{{$p->link}}"
                            delete="deleteProject('{{ $p->id }}')"/>
        @endforeach
    </div>

    <x-modal name="contact">
        <x-slot:empty_content>
            <x-empty-state title="Listes des participants du jiri"
                           :information="! $this->hasParticipants ? 'Aucun participant pour le moment est associé au jiri' : null"
                           action="Ajouter un Participant"
                           open-event="open-contact"
                           :jiri="$jiri"/>
        </x-slot:empty_content>
        <livewire:livewire.form.add_contact :jiri="$jiri"/>
    </x-modal>

    <x-search-bar wire:model.live="search_contact" placeHolder="Rechercher un participant"/>

    @if($this->contacts->isEmpty())
        @if($search_contact)
            <p class="text-left text-gray-500 mt-4 font-bold">
                Aucun participant trouvé pour « {{ $search_contact }} ».
            </p>
        @endif
    @endif

    @if($this->hasParticipants)
        <x-change_color_button
            :counts="['evaluators' => $this->evaluatorCount, 'evaluated' => $this->evaluatedCount]"
            :options="['evaluators' => 'Evaluators', 'evaluated' => 'Students']"/>
    @endif

    @foreach($this->contacts as $c)
        <x-contact-card href="{{ route('jiri-student', ['jiri' => $jiri->id, 'student' => $c->id]) }}"
                        role="{{ $c->pivot->role }}"
                        name="{{ $c->name }}"
                        email="{{ $c->email }}"
                        delete="deleteContact('{{ $c->id }}')"/>
    @endforeach
</div>

