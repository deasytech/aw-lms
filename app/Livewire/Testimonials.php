<?php

namespace App\Livewire;

use App\Models\Testimonial;
use Livewire\Component;

class Testimonials extends Component
{
  public $limit = 4;
  public $title = 'What Our <span>Clients</span> Says';
  public $subtitle = 'Testimonials';
  public $showControls = true;

  public function mount($limit = 4, $title = null, $subtitle = null, $showControls = true)
  {
    $this->limit = $limit;
    $this->title = $title ?? $this->title;
    $this->subtitle = $subtitle ?? $this->subtitle;
    $this->showControls = $showControls;
  }

  public function getTestimonialsProperty()
  {
    return Testimonial::ordered()->limit($this->limit)->get();
  }

  public function render()
  {
    return view('livewire.testimonials', [
      'testimonials' => $this->testimonials,
    ]);
  }
}
