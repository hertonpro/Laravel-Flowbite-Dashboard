<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;

class AuditForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $company;
    public $message;
    public $success = false;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'message' => 'required|min:10',
    ];

    public function save()
    {
        $this->validate();

        $fullMessage = "Demande d'audit gratuit.\n";
        if (!empty($this->company)) {
            $fullMessage .= "Entreprise : " . $this->company . "\n";
        }
        $fullMessage .= "Message : \n" . $this->message;

        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => 'Demande d\'audit gratuit',
            'message' => $fullMessage,
            'status' => 'new'
        ]);

        $this->reset(['name', 'email', 'phone', 'company', 'message']);
        $this->success = true;
    }

    public function render()
    {
        return view('livewire.audit-form');
    }
}
