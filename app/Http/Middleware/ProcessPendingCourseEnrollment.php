<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Models\User;
use App\Services\CourseInvoiceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ProcessPendingCourseEnrollment
{
    public function handle(Request $request, Closure $next): Response
    {
        $courseId = session()->pull('intended_course_enrollment');

        if (
            Auth::check()
            && $courseId
        ) {

            $course = Course::find($courseId);

            if ($course) {
                /** @var User $user */
                $user = Auth::user();

                $existingEnrollment = $user->enrollments()
                    ->where('course_id', $course->id)
                    ->first();

                if ($existingEnrollment) {
                    session()->flash('enrollment_success', true);
                    session()->flash('success_message', 'You are already enrolled in this course.');

                    return redirect()->route('courses.view', ['slug' => $course->slug]);
                }

                if ($course->is_free) {
                    $user->enrollments()->create([
                        'course_id' => $course->id,
                        'progress' => 0,
                    ]);

                    session()->flash('enrollment_success', true);
                    session()->flash('success_message', "You have successfully enrolled in {$course->title}.");

                    return redirect()->route('courses.view', ['slug' => $course->slug]);
                }

                // Paid course: generate an invoice. Enrollment is granted once
                // the invoice is confirmed paid (see Invoice::enrollIfPaid()),
                // not here.
                $result = CourseInvoiceService::generateCourseInvoice($user, $course, [
                    'company' => '',
                    'address' => '',
                    'phone' => $user->phone ?? '',
                    'payment_method' => 'bank_transfer',
                ]);

                if ($result['status']) {
                    session()->flash('success_message', "Invoice generated for {$course->title}. Please complete payment to activate your enrollment.");

                    return redirect()->route('course.invoice.payment-options', ['invoiceNumber' => $result['invoice']->invoice_number]);
                }

                session()->flash('error', 'Failed to generate invoice: ' . $result['message']);

                return redirect()->route('courses.view', ['slug' => $course->slug]);
            }
        }

        return $next($request);
    }
}
