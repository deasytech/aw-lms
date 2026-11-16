<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use App\Services\CourseInvoiceService;
use App\Services\PaystackService;
use App\Mail\CourseInvoiceMail;
use App\Mail\NewRegistrationAdminMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class CourseRegistration extends Component
{
    // Personal Information
    public $full_name = '';
    public $email = '';
    public $phone = '';

    // Training Details
    public $organization = '';
    public $job_title = '';
    public $preferred_training_date = '';
    public $training_needs = '';

    // Payment & Consent
    public $payment_method = 'paystack';
    public $consent = false;

    // Course Selection
    public $course_id = '';

    public $courses = null;
    public $showSuccessModal = false;
    public $registeredUserName = '';
    public $registeredUserEmail = '';

    // Payment handling
    public $showInvoiceModal = false;
    public $generatedInvoice = null;
    public $invoiceHtml = '';

    protected PaystackService $paystackService;

    public function boot(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    protected function rules()
    {
        // Check if user exists with this email
        $existingUser = User::where('email', $this->email)->first();

        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email' . ($existingUser ? '' : '|unique:users,email'),
            'phone' => 'required|string|max:20',
            'organization' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'preferred_training_date' => 'required|date',
            'training_needs' => 'nullable|string|max:2000',
            'payment_method' => 'required|in:paystack,invoice',
            'consent' => 'accepted',
        ];
    }

    protected function messages()
    {
        return [
            'course_id.required' => 'Please select a training program.',
            'course_id.exists' => 'Please select a valid training program.',
            'preferred_training_date.required' => 'Please select a preferred training date.',
            'consent.accepted' => 'You must agree to be contacted regarding this training program.',
        ];
    }

    public function mount()
    {
        $this->courses = Course::where('status', 'published')
            ->where('category', 'Calendar Courses')
            ->whereNotNull('course_date')
            ->orderBy('category')
            ->orderBy('course_date')
            ->orderBy('title')
            ->get();

        // Pre-select course from URL query parameter
        $courseId = request()->query('course');
        if ($courseId) {
            $this->course_id = (int) $courseId;

            $selectedCourse = $this->courses->firstWhere('id', (int) $courseId);
            if ($selectedCourse && $selectedCourse->course_date) {
                $this->preferred_training_date = $selectedCourse->course_date->format('Y-m-d');
            }
        }
    }

    // No need for course selection methods since we're using a single dropdown

    public function getAvailableTrainingDatesProperty()
    {
        $selectedCourse = $this->courses->firstWhere('id', $this->course_id);
        if ($selectedCourse && $selectedCourse->course_date) {
            return [
                [
                    'value' => $selectedCourse->course_date->format('Y-m-d'),
                    'label' => $selectedCourse->course_date->format('M d, Y'),
                ]
            ];
        }

        // Return empty array if no course date available
        return [];
    }

    public function updatedPaymentMethod($value)
    {
        if ($value === 'invoice') {
            $this->showInvoiceModal = true;
        }
    }

    public function closeInvoiceModal()
    {
        $this->showInvoiceModal = false;
        $this->generatedInvoice = null;
        $this->invoiceHtml = '';
    }

    public function proceedWithInvoice()
    {
        $this->closeInvoiceModal();
        // Continue with invoice processing in the register method
    }

    public function register()
    {
        try {
            $this->validate();

            [$firstName, $lastName] = array_pad(preg_split('/\s+/', trim($this->full_name), 2), 2, '');

            // Check if user already exists
            $existingUser = User::where('email', $this->email)->first();

            if ($existingUser) {
                // Update existing user information
                $existingUser->update([
                    'name' => trim($this->full_name),
                    'phone' => $this->phone,
                ]);

                // Find or create student profile
                $student = Student::where('user_id', $existingUser->id)->first();
                if ($student) {
                    $student->update([
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'organization' => $this->organization,
                        'job_title' => $this->job_title,
                        'bio' => $this->training_needs,
                    ]);
                } else {
                    Student::create([
                        'user_id' => $existingUser->id,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'organization' => $this->organization,
                        'job_title' => $this->job_title,
                        'bio' => $this->training_needs,
                        'registered_at' => now(),
                    ]);
                }

                $user = $existingUser;
            } else {
                // Create new user
                $user = User::create([
                    'name' => trim($this->full_name),
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'password' => Hash::make('aw-' . now()->format('YmdHis')),
                    'role' => 'student',
                ]);

                // Create the student profile
                Student::create([
                    'user_id' => $user->id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'organization' => $this->organization,
                    'job_title' => $this->job_title,
                    'bio' => $this->training_needs,
                    'registered_at' => now(),
                ]);
            }

            $course = Course::find($this->course_id);

            if ($this->payment_method === 'invoice') {
                // Generate invoice for course registration
                if ($course) {
                    $registrationData = [
                        'company' => $this->organization,
                        'address' => '', // Could add address field if needed
                        'phone' => $this->phone,
                        'payment_method' => 'bank_transfer',
                    ];

                    $result = CourseInvoiceService::generateCourseInvoice($user, $course, $registrationData);

                    if ($result['status']) {
                        // Redirect to standalone invoice page instead of showing modal
                        return redirect()->route('course.invoice.payment-options', ['invoiceNumber' => $result['invoice']->invoice_number])
                            ->with('success', 'Course registration invoice generated successfully. Please proceed with payment.');
                    } else {
                        $this->addError('registration', 'Failed to generate invoice: ' . $result['message']);
                        return;
                    }
                }
            }

            if ($this->payment_method === 'paystack' && $course) {
                $result = $this->paystackService->initializePayment(
                    $user,
                    $course,
                    $course->price,
                    [
                        'course_title' => $course->title,
                        'course_id' => $course->id,
                    ]
                );

                if ($result['status']) {
                    return redirect()->away($result['authorization_url']);
                }

                $this->addError('registration', $result['message'] ?? 'Payment initialization failed. Please try again.');
                return;
            }

            // Check if already enrolled in this course
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $this->course_id)
                ->first();

            if (!$existingEnrollment) {
                // Enroll the user in the selected course
                Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $this->course_id,
                    'progress' => 0,
                ]);
            }

            // Show success modal
            $this->showSuccessModal = true;
            $this->registeredUserName = $user->name;
            $this->registeredUserEmail = $user->email;
        } catch (\Exception $e) {
            $this->addError('registration', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.course-registration', [
            'availableTrainingDates' => $this->availableTrainingDates,
            'generatedInvoice' => $this->generatedInvoice,
            'invoiceHtml' => $this->invoiceHtml,
        ]);
    }
}
