<?php

namespace App\Livewire\Legal;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.main')]
#[Title('Terms & Conditions')]
class Terms extends Component
{
    public function render()
    {
        return view('livewire.legal.terms');
    }
}
