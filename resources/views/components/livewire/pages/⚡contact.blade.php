<?php

use App\Models\Contact;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {

    use WithPagination;

    public $query = "";

    #[On('data-created')]
    public function refresh()
    {
    }

    #[\Livewire\Attributes\Computed]
    public function contacts()
    {

        return Contact::where('user_id', Auth::id())
            ->when($this->query, fn($q) => $q->where('contacts.name', 'like', "%{$this->query}%"))->paginate(5);


    }

    public function deleteContact($contactId): void
    {
        $contact = Contact::where('user_id', Auth::id())->findOrFail($contactId);

        $contact->delete();
    }


};
?>

<div>
    <div class="flex justify-between pt-6 pr-4">
        <h2 class="text-xl font-bold flex items-center">Liste des Contacts</h2>
        <x-modal name="contact">
            <x-slot:empty_content>
                <x-empty-state
                    action="Créer un Contact" open-event="open-contact" :can-create="true"></x-empty-state>
            </x-slot:empty_content>
            <livewire:livewire.form.create_contact></livewire:livewire.form.create_contact>
        </x-modal>
    </div>

    <x-search-bar wire:model.live="query" placeHolder="Rechercher un contact"></x-search-bar>
    @if($this->contacts->isEmpty())

        @if($query)
            <p class="text-left text-gray-500 mt-4 font-bold">
                Aucun contact trouvé pour « {{ $query }} ».
            </p>
        @endif
    @endif
    {{--@if($this->contacts->isEmpty())
        <x-modal name="contact">
            <x-slot:empty_content>
                <x-empty-state information="Aucun Contact pour le moment"
                               action="Créer un Contact" open-event="open-contact"></x-empty-state>
            </x-slot:empty_content>
            <livewire:livewire.form.create_contact></livewire:livewire.form.create_contact>
        </x-modal>
    @endif--}}

    @foreach($this->contacts as $contact)
        <x-contact-card delete="deleteContact('{{$contact->id}}')" name="{{$contact->name}}"
                        email="{{$contact->email}}"
                        photo="{{\Illuminate\Support\Facades\Storage::url($contact->photo)}}"></x-contact-card>
    @endforeach


    {{ $this->contacts->links('pagination') }}

</div>
