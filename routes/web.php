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
use App\Http\Controllers\LessonSlideshowController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Auth;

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
Route::get('register-course', CourseRegistration::class)->name('course.register');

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
