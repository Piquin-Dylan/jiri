<?php

use App\Models\Jiri;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Jiri-edit')] class extends Component {


    public Jiri $jiri;

    public $search_contact = "";

    public $token;

    public $contact;
    public $evaluator;


    public function mount($jiri = null, $token = null)
    {
        $this->token = $token;

        if ($token) {
            $this->jiri = Jiri::whereHas('evaluators', function ($query) use ($token) {
                $query->where('contact_jiri.token', $token);
            })->firstOrFail();
        }
        $this->evaluator = $this->jiri->evaluators()
            ->wherePivot('token', $token)
            ->value('contacts.name');

    }


    #[\Livewire\Attributes\Computed]
    public function contacts()
    {
        return $this->jiri->evaluated()
            ->when($this->search_contact, fn($q) => $q->where('contacts.name', 'like', "%{$this->search_contact}%"))
            ->get();
    }

}
?>


<div>
    <div class="flex flex-col gap-2 mr-4 mb-8">
        <h2 class="title">{{ $jiri->name_project }}</h2>
        <div class="flex flex-row gap-2 text-xl font-light">
    <span class="flex items-center gap-2">
        {{ \Carbon\Carbon::parse($jiri->date_jiri)->translatedFormat('l d F Y') }}
    </span>
            <span class="flex items-center gap-2">{{ $jiri->hours_start }} – {{ $jiri->hours_end }}</span>
        </div>
    </div>


    <span class="title py-4">Bonjour {{$this->evaluator}}</span>

    <x-search-bar wire:model.live="search_contact" placeHolder="Rechercher un participant"/>

    @if($this->contacts->isEmpty())
        @if($search_contact)
            <p class="text-left text-gray-500 mt-4 font-bold">
                Aucun participant trouvé pour « {{ $search_contact }} ».
            </p>
        @endif
    @endif

    @foreach($this->contacts as $c)
        <x-contact-card
            href="{{ route('student_evaluation', ['jiri' => $jiri->id, 'student' => $c->id,'token' => $this->token ]) }}"
            role="{{ $c->pivot->role }}"
            name="{{ $c->name }}"
            email="{{ $c->email }}"
        />
    @endforeach
</div>
