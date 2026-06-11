<?php

namespace App\Livewire\About;

use App\Models\AboutUs;
use App\Models\CourseModuleDetails;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class About extends Component
{
    public function render()
    {
        $aboutData = AboutUs::first();
        $courseModuleDetails = CourseModuleDetails::query()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('livewire.about.about', [
            'aboutData' => $aboutData,
            'courseModuleDetails' => $courseModuleDetails,
        ]);
    }
}
