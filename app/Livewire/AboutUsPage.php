<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AboutUs;

class AboutUsPage extends Component
{
    public $aboutUs;

    public function mount()
    {
        $this->aboutUs = AboutUs::first();
    }

    public function render()
    {
        return view('livewire.about.about', [
            'aboutUs' => $this->aboutUs
        ]);
    }
}
