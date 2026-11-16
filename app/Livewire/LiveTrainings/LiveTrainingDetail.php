<?php

namespace App\Livewire\LiveTrainings;

use App\Models\LiveTraining;
use App\Models\LiveTrainingRegistration;
use App\Services\LiveTrainingRegistrationService;
use App\Services\InvoiceService;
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

    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $company = '';

    protected PaystackService $paystackService;

    public function boot(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    public function mount(LiveTraining $liveTraining)
    {
        $this->training = $liveTraining;

        if ($user = Auth::user()) {
            $this->name = (string) $user->name;
            $this->email = (string) $user->email;
            $this->phone = (string) ($user->phone ?? '');
            $this->company = (string) ($user->company ?? '');
        }

        $this->refreshRegistration();
    }

    protected function refreshRegistration(): void
    {
        $this->registration = null;

        if (Auth::check()) {
            $this->registration = LiveTrainingRegistration::where('live_training_id', $this->training->id)
                ->where('user_id', Auth::id())
                ->where('attendance_status', '!=', 'cancelled')
                ->first();
        }

        // Guests have no account, so recognise them by the registration made
        // in this browser session.
        if (!$this->registration && ($id = session('live_training_registrations.' . $this->training->id))) {
            $this->registration = LiveTrainingRegistration::where('id', $id)
                ->where('live_training_id', $this->training->id)
                ->where('attendance_status', '!=', 'cancelled')
                ->first();
        }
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
        $details = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $user = Auth::user();

        $this->refreshRegistration();

        $existing = $this->registration
            ?? LiveTrainingRegistrationService::findExisting($this->training, $user?->id, $details['email']);

        if ($existing) {
            $this->registration = $existing;
            session()->flash('info', 'You are already registered for this live training.');
            return;
        }

        if ($this->isFullyBooked) {
            session()->flash('error', 'This live training is fully booked.');
            return;
        }

        if ((float) $this->training->price <= 0) {
            $this->registration = LiveTrainingRegistrationService::register($this->training, $details, $user);
            LiveTrainingRegistrationService::rememberInSession($this->registration);

            session()->flash('success', "You're registered for {$this->training->title}. A confirmation has been sent to {$details['email']}.");
            return;
        }

        // Paid session: raise an invoice, then let the participant pick
        // Paystack or Bank Transfer on the payment options page.
        $invoice = InvoiceService::createForLiveTraining($this->training, $details, $user);

        return $this->redirectRoute('course.invoice.payment-options', ['invoiceNumber' => $invoice->invoice_number]);
    }

    public function render()
    {
        return view('livewire.live-trainings.live-training-detail');
    }
}
