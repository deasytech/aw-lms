<?php

namespace App\Livewire\Contact;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Contact extends Component
{
    public function render()
    {
        return view('livewire.contact.contact');
    }
}
