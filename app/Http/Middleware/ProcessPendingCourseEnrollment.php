<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Models\User;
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

                $user->enrollments()->firstOrCreate(
                    ['course_id' => $course->id],
                    [
                        'status' => 'active',
                        'progress' => 0,
                    ]
                );

                session()->flash('enrollment_success', true);

                session()->flash(
                    'success_message',
                    "You have successfully enrolled in {$course->title}."
                );

                return redirect()->route(
                    'courses.view',
                    ['slug' => $course->slug]
                );
            }
        }

        return $next($request);
    }
}
