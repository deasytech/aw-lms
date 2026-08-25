<?php

namespace App\Livewire;

use App\Models\LiveTrainingRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class MyLiveTrainings extends Component
{
    use WithPagination;

    public function getUser()
    {
        return Auth::user();
    }

    /**
     * @return LengthAwarePaginator<LiveTrainingRegistration>
     */
    public function getRegistrationsProperty(): LengthAwarePaginator
    {
        $user = $this->getUser();

        if (!$user) {
            return new LengthAwarePaginator([], 0, 9);
        }

        return $user
            ->liveTrainingRegistrations()
            ->where('attendance_status', '!=', 'cancelled')
            ->with('liveTraining')
            ->whereHas('liveTraining')
            ->latest()
            ->paginate(9);
    }

    public function canJoin(LiveTrainingRegistration $registration): bool
    {
        $training = $registration->liveTraining;

        if (!$training || !$training->meeting_link) {
            return false;
        }

        $joinsFrom = $training->start_time?->copy()->subMinutes(15);
        $joinsUntil = $training->end_time ?? $training->start_time?->copy()->addMinutes($training->duration ?: 60);

        return $joinsFrom && now()->greaterThanOrEqualTo($joinsFrom)
            && (!$joinsUntil || now()->lessThanOrEqualTo($joinsUntil));
    }

    public function render()
    {
        /** @var \Illuminate\View\View $view */
        $view = view('my-live-trainings');
        return $view->layout('components.layouts.app');
    }
}
