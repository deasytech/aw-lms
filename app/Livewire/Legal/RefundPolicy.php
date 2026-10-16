<?php

namespace App\Livewire\Legal;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.main')]
#[Title('Refund Policy')]
class RefundPolicy extends Component
{
    public function render()
    {
        return view('livewire.legal.refund-policy');
    }
}
