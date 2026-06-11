<?php

namespace App\Livewire\Services;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Consultancy extends Component
{
    public function render()
    {
        return view('livewire.services.consultancy');
    }
}
