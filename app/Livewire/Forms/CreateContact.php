<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use App\Models\Jiri;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CreateContact extends Form
{

    public ?Jiri $jiri = null;
    public Contact $contact;

    #[Validate('required')]
    public $name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $photo = '';

    public $role = '';


    public function store(): void
    {
        $this->validate();

        $user = Auth::user()->getAuthIdentifier();

        $contact = Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'photo' => $this->photo,
            'user_id' => $user,
        ]);

        if ($this->jiri !== null) {
            $this->jiri->contacts()->syncWithoutDetaching([
                $contact->id => ['role' => $this->role, 'token' => null],
            ]);
        }
    }
}
