<?php

namespace App\Livewire;

use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class MyCourses extends Component
{
    use WithPagination;

    public function getUser()
    {
        return Auth::user();
    }

    /**
     * Get user enrollments
     *
     * @return LengthAwarePaginator<Enrollment>
     */
    public function getEnrollmentsProperty(): LengthAwarePaginator
    {
        $user = $this->getUser();

        if (!$user) {
            return new LengthAwarePaginator([], 0, 9);
        }

        return $user
            ->enrollments()
            ->with('course')
            ->latest()
            ->paginate(9, pageName: 'enrollments_page');
    }

    /**
     * Render the component
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var \Illuminate\View\View $view */
        $view = view('my-courses');
        return $view->layout('components.layouts.app');
    }
}