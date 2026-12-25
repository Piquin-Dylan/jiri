<?php

use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $query = "";
    public ?string $contactToDelete = null;

    public function updatingQuery(): void
    {
        $this->resetPage();
    }

    #[On('data-created')]
    public function refresh()
    {
    }

    #[Computed]
    public function contacts()
    {
        return Contact::where('user_id', Auth::id())
            ->when($this->query, fn($q) => $q->where('contacts.name', 'like', "%{$this->query}%"))
            ->paginate(5);
    }

    public function deleteContact(): void
    {
        Contact::where('user_id', Auth::id())->findOrFail($this->contactToDelete)->delete();

        $this->contactToDelete = null;
        unset($this->contacts);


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

    @if($this->contacts->isEmpty() && $query)
        <p class="text-left text-gray-500 mt-4 font-bold">
            Aucun contact trouvé pour « {{ $query }} ».
        </p>
    @endif

    @foreach($this->contacts as $contact)
        <x-contact-card wire:key="contact-{{ $contact->id }}"
                        delete="$set('contactToDelete', '{{ $contact->id }}')"
                        name="{{ $contact->name }}"
                        email="{{ $contact->email }}"
                        photo="{{ Storage::url($contact->photo) }}"></x-contact-card>
    @endforeach

    {{ $this->contacts->links('pagination') }}

    @if($contactToDelete)
    <x-confirm_delete_modale></x-confirm_delete_modale>
    @endif
</div>
