<?php

namespace App\Livewire\LiveTrainings;

use App\Models\LiveTraining;
use App\Models\LiveTrainingRegistration;
use App\Services\PaystackService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class LiveTrainingDetail extends Component
{
    public LiveTraining $training;
    public ?LiveTrainingRegistration $registration = null;

    protected PaystackService $paystackService;

    public function boot(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    public function mount(LiveTraining $liveTraining)
    {
        $this->training = $liveTraining;
        $this->refreshRegistration();
    }

    protected function refreshRegistration(): void
    {
        if (!Auth::check()) {
            $this->registration = null;
            return;
        }

        $this->registration = LiveTrainingRegistration::where('live_training_id', $this->training->id)
            ->where('user_id', Auth::id())
            ->where('attendance_status', '!=', 'cancelled')
            ->first();
    }

    public function getIsFullyBookedProperty(): bool
    {
        if (!$this->training->max_participants) {
            return false;
        }

        return $this->training->registrations()
            ->where('attendance_status', '!=', 'cancelled')
            ->count() >= $this->training->max_participants;
    }

    public function getCanJoinProperty(): bool
    {
        if (!$this->registration || !$this->training->meeting_link) {
            return false;
        }

        $joinsFrom = $this->training->start_time?->copy()->subMinutes(15);
        $joinsUntil = $this->training->end_time ?? $this->training->start_time?->copy()->addMinutes($this->training->duration ?: 60);

        return $joinsFrom && now()->greaterThanOrEqualTo($joinsFrom)
            && (!$joinsUntil || now()->lessThanOrEqualTo($joinsUntil));
    }

    public function register()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to register for this live training.');
            session(['intended_live_training_registration' => $this->training->id]);

            return $this->redirectRoute('login');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->refreshRegistration();

        if ($this->registration) {
            session()->flash('info', 'You are already registered for this live training.');
            return;
        }

        if ($this->isFullyBooked) {
            session()->flash('error', 'This live training is fully booked.');
            return;
        }

        if ((float) $this->training->price <= 0) {
            $this->registration = LiveTrainingRegistration::create([
                'live_training_id' => $this->training->id,
                'user_id' => $user->id,
                'attendance_status' => 'registered',
            ]);

            session()->flash('success', "You're registered for {$this->training->title}.");
            return;
        }

        Log::info('Live training payment initialization requested', [
            'live_training_id' => $this->training->id,
            'user_id' => $user->id,
        ]);

        $result = $this->paystackService->initializePayment(
            $user,
            $this->training,
            $this->training->price,
            [
                'live_training_title' => $this->training->title,
                'live_training_id' => $this->training->id,
            ]
        );

        if ($result['status']) {
            return redirect()->away($result['authorization_url']);
        }

        session()->flash('error', $result['message'] ?? 'Payment initialization failed. Please try again.');
    }

    public function render()
    {
        return view('livewire.live-trainings.live-training-detail');
    }
}
