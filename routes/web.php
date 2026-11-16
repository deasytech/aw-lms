<?php

use App\Livewire\About\About;
use App\Livewire\Contact\Contact;
use App\Livewire\CourseRegistration;
use App\Livewire\Courses\Course;
use App\Livewire\Courses\Courses;
use App\Livewire\Home\Home;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Services\CertificateService;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\PaystackWebhookController;
use App\Livewire\Learning\Learning;
use App\Livewire\Procurement\Procurement;
use App\Livewire\Services\BespokeLearning;
use App\Livewire\Services\Consultancy;
use App\Livewire\Services\ServiceDetail;
use App\Livewire\Services\ServicesPage;
use App\Livewire\UserDashboard;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\CourseInvoiceController;
use App\Http\Controllers\GoogleCalendarAuthController;
use App\Http\Controllers\LessonSlideshowController;
use App\Http\Controllers\PaymentController;
use App\Models\Course as CourseModel;
use App\Models\Enrollment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

Route::get('/', Home::class)->name('home');
Route::get('about-us', About::class)->name('about');
Route::get('our-services', ServicesPage::class)->name('services');
Route::get('our-services/{service}', ServiceDetail::class)->name('services.show');
Route::get('learning', Learning::class)->name('learning.index');
Route::get('courses', Courses::class)->name('courses.index');
Route::get('courses/{slug}', Course::class)->name('courses.view');
Route::get('courses/{slug}/learn/{lessonId?}', \App\Livewire\Courses\CoursePlayer::class)
    ->middleware(['auth', 'verified'])
    ->name('courses.learn');
Route::get('lessons/{lesson}/slideshow-pdf', [LessonSlideshowController::class, 'download'])
    ->middleware(['auth', 'verified'])
    ->name('lessons.slideshow.pdf');
Route::get('procurements', Procurement::class)->name('procurements.index');
Route::get('bespoke-learning', BespokeLearning::class)->name('learning.index');
Route::get('consultancy', Consultancy::class)->name('consultancy.index');
Route::get('contact-us', Contact::class)->name('contact');
Route::get('terms-and-conditions', \App\Livewire\Legal\Terms::class)->name('terms');
Route::get('privacy-policy', \App\Livewire\Legal\PrivacyPolicy::class)->name('privacy-policy');
Route::get('refund-policy', \App\Livewire\Legal\RefundPolicy::class)->name('refund-policy');
Route::get('register-course', CourseRegistration::class)->name('course.register');

Route::get('live-trainings/{liveTraining}', \App\Livewire\LiveTrainings\LiveTrainingDetail::class)->name('live-trainings.show');

Route::get('dashboard', UserDashboard::class)
    ->middleware(['auth', 'verified', 'pending.enrollment'])
    ->name('dashboard');

Route::get('my-courses', \App\Livewire\MyCourses::class)
    ->middleware(['auth', 'verified'])
    ->name('my-courses');

Route::get('my-invoices', \App\Livewire\MyInvoices::class)
    ->middleware(['auth', 'verified'])
    ->name('my-invoices');

Route::get('my-certificates', \App\Livewire\MyCertificates::class)
    ->middleware(['auth', 'verified'])
    ->name('my-certificates');

Route::get('my-live-trainings', \App\Livewire\MyLiveTrainings::class)
    ->middleware(['auth', 'verified'])
    ->name('my-live-trainings');

Route::get('generate', function () {
    Artisan::call('storage:link');
    echo 'storage generated';
});

Route::get('optimize', function () {
    Artisan::call('optimize:clear');
    echo 'site optimized';
});

Route::get('migrate', function () {
    Artisan::call('migrate');
    echo 'database migrated';
});

Route::get('seed', function () {
    Artisan::call('db:seed --class=NigerianTaxLaw2026Seeder');
    echo 'database seeded';
});

// Google Calendar OAuth connect flow for the admin-only Live Training
// Zoom/Google Meet integration. Only an admin can initiate or complete this.
Route::get('/admin-tools/google/connect', function (\Illuminate\Http\Request $request) {
    abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

    return app(GoogleCalendarAuthController::class)->redirect();
})->name('google-calendar.connect');

Route::get('/admin-tools/google/callback', function (\Illuminate\Http\Request $request) {
    abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

    return app(GoogleCalendarAuthController::class)->callback($request);
})->name('google-calendar.callback');

// One-off cleanup for the invoice-flow bug where paid courses granted access
// before payment was confirmed. Defaults to a dry run — pass ?confirm=1 to
// actually revoke the unpaid enrollments it finds. Review the dry-run list
// first: it can't distinguish a genuinely unpaid enrollment from one an
// admin granted manually without a payment/invoice record.
Route::get('/admin/backfill-unpaid-course-enrollments', function (\Illuminate\Http\Request $request) {
    abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

    $confirm = $request->boolean('confirm');

    $enrollments = Enrollment::with(['user', 'course'])
        ->whereHas('course', fn($q) => $q->where('is_free', false)->where('price', '>', 0))
        ->get()
        ->filter(fn(Enrollment $enrollment) => $enrollment->user && $enrollment->course);

    $unpaid = $enrollments->reject(function (Enrollment $enrollment) {
        $user = $enrollment->user;
        $course = $enrollment->course;

        $hasSuccessfulPayment = Payment::where('payable_type', CourseModel::class)
            ->where('payable_id', $course->id)
            ->where('user_id', $user->id)
            ->where('status', 'success')
            ->exists();

        if ($hasSuccessfulPayment) {
            return true;
        }

        // Newer invoices are linked directly; older ones (pre-dating the
        // user_id/course_id columns) only matched customer email + course
        // title, so fall back to that for legacy records.
        return Invoice::where('status', 'paid')
            ->where(function ($q) use ($user, $course) {
                $q->where(function ($q2) use ($user, $course) {
                    $q2->where('user_id', $user->id)->where('course_id', $course->id);
                })->orWhere(function ($q2) use ($user, $course) {
                    $q2->whereNull('user_id')
                        ->where('customer_email', $user->email)
                        ->whereHas('items', fn($iq) => $iq->where('description', 'like', $course->title . '%'));
                });
            })
            ->exists();
    });

    if ($confirm) {
        foreach ($unpaid as $enrollment) {
            Log::warning('Revoking unpaid course enrollment (backfill)', [
                'enrollment_id' => $enrollment->id,
                'user_id' => $enrollment->user_id,
                'user_email' => $enrollment->user->email,
                'course_id' => $enrollment->course_id,
                'course_title' => $enrollment->course->title,
                'revoked_by' => Auth::id(),
            ]);
        }

        Enrollment::whereIn('id', $unpaid->pluck('id'))->delete();
    }

    return response()->json([
        'checked' => $enrollments->count(),
        'unpaid_found' => $unpaid->count(),
        'confirmed' => $confirm,
        'action' => $confirm
            ? 'Revoked the enrollments listed below.'
            : 'Dry run only — nothing was changed. Re-run with ?confirm=1 to revoke these enrollments.',
        'enrollments' => $unpaid->map(fn(Enrollment $e) => [
            'enrollment_id' => $e->id,
            'user_id' => $e->user_id,
            'user_name' => $e->user->name,
            'user_email' => $e->user->email,
            'course_id' => $e->course_id,
            'course_title' => $e->course->title,
            'enrolled_at' => $e->created_at->toDateTimeString(),
            'progress' => $e->progress,
        ])->values(),
    ]);
})->middleware(['auth'])->name('admin.backfill-unpaid-enrollments');

// Companion cleanup: some invoice-registration flows (CourseRegistration and
// CourseInvoiceController::handleInvoiceRegistration) never created an
// Enrollment even after the invoice was confirmed paid — Invoice::enrollIfPaid()
// only fires on new status changes, so invoices already marked paid before
// that hook existed were never backfilled. This grants the missing
// enrollment for every invoice that is status=paid but has no matching
// enrollment, and links legacy invoices (user_id/course_id NULL) so future
// status changes work through the normal hook. Defaults to a dry run — pass
// ?confirm=1 to actually create the enrollments it finds.
Route::get('/admin/backfill-paid-course-enrollments', function (\Illuminate\Http\Request $request) {
    abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);

    $confirm = $request->boolean('confirm');

    $paidInvoices = Invoice::where('status', 'paid')->with('items')->get();

    $missing = collect();

    foreach ($paidInvoices as $invoice) {
        $user = $invoice->user_id
            ? User::find($invoice->user_id)
            : User::where('email', $invoice->customer_email)->first();

        if (!$user) {
            continue;
        }

        $course = $invoice->course_id ? CourseModel::find($invoice->course_id) : null;

        if (!$course) {
            $firstItem = $invoice->items->first();
            if ($firstItem && str_contains($firstItem->description, ' - ')) {
                $title = explode(' - ', $firstItem->description)[0];
                $course = CourseModel::where('title', $title)->first();
            }
        }

        if (!$course) {
            continue;
        }

        $alreadyEnrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            continue;
        }

        $missing->push(['invoice' => $invoice, 'user' => $user, 'course' => $course]);
    }

    if ($confirm) {
        foreach ($missing as $row) {
            Enrollment::firstOrCreate([
                'user_id' => $row['user']->id,
                'course_id' => $row['course']->id,
            ], ['progress' => 0]);

            if (!$row['invoice']->user_id || !$row['invoice']->course_id) {
                $row['invoice']->forceFill([
                    'user_id' => $row['user']->id,
                    'course_id' => $row['course']->id,
                ])->saveQuietly();
            }

            Log::info('Granting missing course enrollment for paid invoice (backfill)', [
                'invoice_id' => $row['invoice']->id,
                'user_id' => $row['user']->id,
                'course_id' => $row['course']->id,
                'granted_by' => Auth::id(),
            ]);
        }
    }

    return response()->json([
        'checked_paid_invoices' => $paidInvoices->count(),
        'missing_found' => $missing->count(),
        'confirmed' => $confirm,
        'action' => $confirm
            ? 'Created the missing enrollments listed below.'
            : 'Dry run only — nothing was changed. Re-run with ?confirm=1 to create these enrollments.',
        'enrollments' => $missing->map(fn(array $row) => [
            'invoice_id' => $row['invoice']->id,
            'invoice_number' => $row['invoice']->invoice_number,
            'user_id' => $row['user']->id,
            'user_email' => $row['user']->email,
            'course_id' => $row['course']->id,
            'course_title' => $row['course']->title,
        ])->values(),
    ]);
})->middleware(['auth'])->name('admin.backfill-paid-enrollments');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::get('/certificates/verify/{code}', function ($code) {
    $cert = CertificateService::verify($code);

    if (!$cert) {
        return response()->json(['valid' => false]);
    }

    return response()->json([
        'valid' => true,
        'user' => $cert->user->name,
        'course' => $cert->course->title,
        'issued_at' => $cert->issued_at,
    ]);
});

Route::get('/certificates/download/{code}', function ($code) {
    $cert = CertificateService::verify($code);

    if (!$cert) {
        abort(404);
    }

    // Check if user owns this certificate
    if ($cert->user_id !== Auth::id()) {
        abort(403);
    }

    // Return certificate view for printing/saving as PDF
    return view('certificates.template', ['certificate' => $cert]);
})->middleware(['auth'])->name('certificates.download');

Route::post('/webhooks/paystack', [PaystackWebhookController::class, 'handle']);

// Course Registration Invoice Routes
Route::prefix('courses')->group(function () {
    Route::post('/{course}/invoice/generate', [CourseInvoiceController::class, 'generateInvoice'])
        ->name('course.invoice.generate');

    Route::get('/invoice/{invoiceNumber}', [CourseInvoiceController::class, 'showInvoice'])
        ->name('course.invoice.show');

    Route::post('/{course}/invoice/register', [CourseInvoiceController::class, 'handleInvoiceRegistration'])
        ->name('course.invoice.register');

    Route::get('/invoice/{invoiceNumber}/payment-options', [\App\Http\Controllers\InvoicePaymentController::class, 'options'])
        ->name('course.invoice.payment-options');

    Route::post('/invoice/{invoiceNumber}/receipt', [\App\Http\Controllers\InvoicePaymentController::class, 'uploadReceipt'])
        ->name('course.invoice.receipt.upload');

    Route::get('/invoice/{invoiceNumber}/receipt', [\App\Http\Controllers\InvoicePaymentController::class, 'showReceipt'])
        ->name('course.invoice.receipt.show');

    Route::get('/invoice/{invoiceNumber}/pay', [PaymentController::class, 'initializeInvoicePayment'])
        ->name('course.invoice.pay');
});

// Existing Payment Routes
Route::prefix('courses')->group(function () {
    Route::get('/{course}/payment/initialize', [PaymentController::class, 'initializeCoursePayment'])
        ->name('course.payment.initialize');

    Route::get('/payment/callback/{reference}', [PaymentController::class, 'handlePaymentCallback'])
        ->name('payment.callback');
});

// Include payment routes
require __DIR__ . '/payment.php';
