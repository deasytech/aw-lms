<?php

namespace App\Livewire\Services;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class ServiceDetail extends Component
{
  public Service $service;

  public function mount(Service $service)
  {
    $this->service = $service;
  }

  public function render()
  {
    return view('livewire.services.service-detail', [
      'service' => $this->service
    ]);
  }
}
