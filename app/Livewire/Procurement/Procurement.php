<?php

namespace App\Livewire\Procurement;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Procurement extends Component
{
    public function render()
    {
        return view('livewire.procurement.procurement');
    }
}
