<?php

namespace App\Livewire\Courses;

use App\Models\Course as CourseModel;
use App\Models\Enrollment;
use App\Services\CourseInvoiceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Course extends Component
{
    public $course;
    public $modules;
    public $isEnrolled = false;
    public $showUnderDevelopmentModal = false;

    public function mount($slug)
    {
        $this->course = CourseModel::where('slug', $slug)
            ->with(['modules.lessons', 'creator'])
            ->firstOrFail();

        $this->modules = $this->course->modules;

        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $this->isEnrolled = $user
                ->enrollments()
                ->where('course_id', $this->course->id)
                ->exists();
        }
    }

    public function goToCourse()
    {
        return $this->redirectRoute('courses.learn', ['slug' => $this->course->slug]);
    }

    public function enrollInCourse($courseId)
    {
        // $this->showUnderDevelopmentModal = true;
        // return;

        Log::info('Course detail enroll button clicked', [
            'course_id' => $courseId,
            'authenticated' => Auth::check(),
            'user_id' => Auth::id(),
        ]);

        if (!Auth::check()) {
            Log::warning('Course detail enroll blocked: user not authenticated', [
                'course_id' => $courseId,
            ]);
            session()->flash('error', 'Please login to enroll in courses.');
            session([
                'intended_course_enrollment' => $courseId,
            ]);

            return $this->redirectRoute('login');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $course = CourseModel::findOrFail($courseId);

        Log::info('Course detail enroll course loaded', [
            'course_id' => $course->id,
            'slug' => $course->slug,
            'is_free' => $course->is_free,
            'price' => $course->price,
            'user_id' => $user->id,
        ]);

        // Check if already enrolled
        $existingEnrollment = $user->enrollments()
            ->where('course_id', $courseId)
            ->first();

        if ($existingEnrollment) {
            $this->isEnrolled = true;
            Log::info('Course detail enroll skipped: existing enrollment found', [
                'course_id' => $courseId,
                'user_id' => $user->id,
                'enrollment_id' => $existingEnrollment->id,
            ]);
            session()->flash('enrollment_success', true);

            session()->flash(
                'success_message',
                'You are already enrolled in this course.'
            );

            return $this->redirectRoute('courses.view', [
                'slug' => $course->slug
            ]);
        }

        // Check if course is free
        if ($course->is_free) {
            Log::info('Course detail enroll processing free enrollment', [
                'course_id' => $courseId,
                'user_id' => $user->id,
            ]);
            // Create enrollment for free course
            $user->enrollments()->create([
                'course_id' => $courseId,
                'progress' => 0,
            ]);

            $this->isEnrolled = true;

            Log::info('Course detail enroll free enrollment created', [
                'course_id' => $courseId,
                'user_id' => $user->id,
            ]);

            session()->flash('enrollment_success', true);

            session()->flash(
                'success_message',
                "You have successfully enrolled in {$course->title}."
            );

            return $this->redirectRoute('courses.view', [
                'slug' => $course->slug
            ]);
        }

        // For paid courses, generate invoice and create enrollment
        Log::info('Course detail enroll generating invoice for paid course', [
            'course_id' => $course->id,
            'user_id' => $user->id,
        ]);

        try {
            $registrationData = [
                'company' => '',
                'address' => '',
                'phone' => $user->phone ?? '',
                'payment_method' => 'bank_transfer',
            ];

            $result = CourseInvoiceService::generateCourseInvoice($user, $course, $registrationData);

            if ($result['status']) {
                // Create enrollment (invoice sent - access granted, payment tracked via invoice)
                $user->enrollments()->create([
                    'course_id' => $course->id,
                    'progress' => 0,
                ]);

                $this->isEnrolled = true;

                Log::info('Course detail enroll invoice generated and enrollment created', [
                    'course_id' => $course->id,
                    'user_id' => $user->id,
                    'invoice_number' => $result['invoice']->invoice_number,
                ]);

                session()->flash('enrollment_success', true);
                session()->flash('success_message', "Invoice generated for {$course->title}. Please complete payment to activate your enrollment.");

                return $this->redirectRoute('course.invoice.show', ['invoiceNumber' => $result['invoice']->invoice_number]);
            } else {
                Log::error('Course detail enroll invoice generation failed', [
                    'course_id' => $course->id,
                    'user_id' => $user->id,
                    'error' => $result['message'],
                ]);
                session()->flash('error', 'Failed to generate invoice: ' . $result['message']);
                return;
            }
        } catch (\Exception $e) {
            Log::error('Course detail enroll invoice generation exception', [
                'course_id' => $course->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('error', 'An error occurred while processing enrollment: ' . $e->getMessage());
            return;
        }
    }

    public function render()
    {
        return view('livewire.courses.course');
    }
}
