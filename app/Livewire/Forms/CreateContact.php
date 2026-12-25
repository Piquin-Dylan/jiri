<?php

namespace App\Livewire\Forms;

use App\Jobs\ImageProcessingJob;
use App\Models\Contact;
use App\Models\Jiri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class CreateContact extends Form
{
    public ?Jiri $jiri = null;

    public Contact $contact;

    #[Validate('required')]
    public $name = '';

    #[Validate('required|email|unique:contacts,email')]
    public $email = '';

    #[Validate('required|image|max:2048|mimes:jpeg,png,webp')]
    public ?TemporaryUploadedFile $photo = null;

    public $role = '';

    public function store(): void
    {
        $this->validate();

        $user = Auth::user()->getAuthIdentifier();

        $path = Storage::disk('public')->putFile('photos', $this->photo);


        $contact = Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'photo' => $path,
            'user_id' => $user,
        ]);
        ImageProcessingJob::dispatch($path);

        if ($this->jiri !== null) {
            $this->jiri->contacts()->syncWithoutDetaching([
                $contact->id => ['role' => $this->role, 'token' => null],
            ]);
        }
    }
}
