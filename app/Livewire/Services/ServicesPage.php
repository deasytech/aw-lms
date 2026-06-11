<?php

namespace App\Livewire\Services;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class ServicesPage extends Component
{
  public function render()
  {
    $services = Service::where('status', true)
      ->orderBy('order', 'asc')
      ->get();

    return view('livewire.services.services', [
      'services' => $services
    ]);
  }
}
