<?php

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Services\CourseInvoiceService;
use App\Services\PaystackService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Courses extends Component
{
    use WithPagination;

    public const DELIVERY_TYPE_OPTIONS = [
        'In house' => 'In house',
        'E Learning' => 'E Learning',
        'Public Course' => 'Public Course',
    ];

    public $showUnderDevelopmentModal = false;

    // Tab management
    #[Url(as: 'tab', keep: true)]
    public $activeTab = 'online-courses';

    // Search and filter properties
    #[Url(as: 'search', keep: true)]
    public $search = '';

    #[Url(as: 'category', keep: true, history: true)]
    public $selectedCategory = '';

    #[Url(as: 'delivery_type', keep: true, history: true)]
    public $selectedDeliveryType = '';

    #[Url(as: 'sub_category', keep: true, history: true)]
    public $selectedSubCategory = '';

    public $selectedLevel = '';
    public $selectedLanguage = '';
    public $priceMin = 0;
    public $priceMax = 500000;
    public $sortBy = 'alphabetical';

    // Categories and filters for UI
    public $categories = [];
    public $subCategories = [];
    public $levels = [];
    public $languages = [];

    // Course categories for the categories tab
    public $courseCategories = [];

    // Paystack payment amount
    public const ENROLLMENT_AMOUNT = 350000;

    protected $paystackService;

    public function boot(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    public function mount()
    {
        // Initialize filter options from database
        $this->categories = Course::published()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values()
            ->toArray();

        if (\App\Models\LiveTraining::whereIn('status', ['upcoming', 'in_progress'])->exists()) {
            $this->categories[] = 'Live Training';
        }

        $this->courseCategories = Course::published()
            ->select('category', 'sub_category')
            ->whereNotNull('category')
            ->whereNotNull('sub_category')
            ->get()
            ->groupBy('category')
            ->map(function ($courses, $category) {
                return [
                    'name' => $category,
                    'sub_categories' => $courses
                        ->groupBy('sub_category')
                        ->map(function ($subCategoryCourses, $subCategory) {
                            return [
                                'name' => $subCategory,
                                'count' => $subCategoryCourses->count(),
                            ];
                        })
                        ->values()
                        ->toArray(),
                ];
            })
            ->values()
            ->toArray();

        $this->levels = Course::published()
            ->select('level')
            ->distinct()
            ->pluck('level')
            ->filter()
            ->values()
            ->toArray();

        $this->languages = Course::published()
            ->select('language')
            ->distinct()
            ->pluck('language')
            ->filter()
            ->values()
            ->toArray();

        $this->subCategories = Course::published()
            ->select('sub_category')
            ->distinct()
            ->whereNotNull('sub_category')
            ->pluck('sub_category')
            ->filter()
            ->values()
            ->toArray();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedSubCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedDeliveryType()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory($value)
    {
        if (!empty($value)) {
            $this->resetOtherFilters('selectedCategory');
        }
    }

    public function updatedSelectedDeliveryType($value)
    {
        if (!empty($value)) {
            $this->resetOtherFilters('selectedDeliveryType');
        }
    }

    public function updatedSelectedSubCategory($value)
    {
        if (!empty($value)) {
            $this->resetOtherFilters('selectedSubCategory');
        }
    }

    public function updatingSelectedLevel()
    {
        $this->resetPage();
    }

    public function updatedSelectedLevel($value)
    {
        if (!empty($value)) {
            $this->resetOtherFilters('selectedLevel');
        }
    }

    public function updatingSelectedLanguage()
    {
        $this->resetPage();
    }

    public function updatedSelectedLanguage($value)
    {
        if (!empty($value)) {
            $this->resetOtherFilters('selectedLanguage');
        }
    }

    /**
     * Reset every side filter group back to "All" except the one just selected,
     * so only one filter group is active at a time.
     */
    private function resetOtherFilters(string $except)
    {
        $filters = [
            'selectedCategory',
            'selectedDeliveryType',
            'selectedSubCategory',
            'selectedLevel',
            'selectedLanguage',
        ];

        foreach ($filters as $filter) {
            if ($filter !== $except) {
                $this->$filter = '';
            }
        }
    }

    public function resetFilters()
    {
        $this->reset([
            'search',
            'selectedCategory',
            'selectedDeliveryType',
            'selectedSubCategory',
            'selectedLevel',
            'selectedLanguage',
            'priceMin',
            'priceMax',
            'sortBy'
        ]);
        $this->resetPage();
    }

    public function getCoursesProperty()
    {
        $query = Course::published()
            ->with(['creator', 'enrollments']);

        // Apply search filter
        if (!empty($this->search)) {
            $query->search($this->search);
        }

        // Apply category filter
        if (!empty($this->selectedCategory)) {
            $query->where('category', $this->selectedCategory);
        }

        // Apply delivery type filter
        if (!empty($this->selectedDeliveryType)) {
            $query->where('delivery_type', $this->selectedDeliveryType);
        }

        // Apply sub category filter
        if (!empty($this->selectedSubCategory)) {
            $query->where('sub_category', $this->selectedSubCategory);
        }

        // Apply level filter
        if (!empty($this->selectedLevel)) {
            $query->byLevel($this->selectedLevel);
        }

        // Apply language filter
        if (!empty($this->selectedLanguage)) {
            $query->byLanguage($this->selectedLanguage);
        }

        // Apply price range filter
        if ($this->priceMax == 0) {
            // Show only free courses
            $query->where('is_free', true);
        } else {
            // Show courses that are either:
            // 1. Free courses (regardless of price value), OR
            // 2. Within the selected price range
            $query->where(function ($q) {
                $q->where('is_free', true)
                    ->orWhereBetween('price', [$this->priceMin, $this->priceMax]);
            });
        }

        // Apply sorting
        switch ($this->sortBy) {
            case 'alphabetical':
                $query->orderBy('title', 'asc');
                break;
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
                $query->orderBy('students_count', 'desc');
                break;
            default: // latest
                $query->latest();
                break;
        }

        return $query->paginate(9);
    }

    /**
     * Live Trainings shown alongside courses, gated by the same category
     * filter: visible by default (no filter applied) or when "Live Training"
     * is the selected category.
     */
    public function getLiveTrainingsProperty()
    {
        if (!empty($this->selectedCategory) && $this->selectedCategory !== 'Live Training') {
            return collect();
        }

        $query = \App\Models\LiveTraining::whereIn('status', ['upcoming', 'in_progress']);

        if (!empty($this->search)) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        return $query->orderBy('start_time')->get();
    }

    public function enrollInCourse($courseId)
    {
        // $this->showUnderDevelopmentModal = true;
        // return;

        Log::info('Courses list enroll button clicked', [
            'course_id' => $courseId,
            'authenticated' => Auth::check(),
            'user_id' => Auth::id(),
        ]);

        if (!Auth::check()) {
            Log::warning('Courses list enroll blocked: user not authenticated', [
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
        $course = Course::findOrFail($courseId);

        Log::info('Courses list enroll course loaded', [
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
            Log::info('Courses list enroll skipped: existing enrollment found', [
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
            Log::info('Courses list enroll processing free enrollment', [
                'course_id' => $courseId,
                'user_id' => $user->id,
            ]);
            // Create enrollment for free course
            $user->enrollments()->create([
                'course_id' => $courseId,
                'progress' => 0,
            ]);

            Log::info('Courses list enroll free enrollment created', [
                'course_id' => $courseId,
                'user_id' => $user->id,
            ]);

            session()->flash('enrollment_success', true);

            session()->flash(
                'success_message',
                "You have successfully enrolled in {$course->title}."
            );

            return $this->redirectRoute('courses.view', ['slug' => $course->slug]);
        }

        // For paid courses, generate invoice and create enrollment
        Log::info('Courses list enroll generating invoice for paid course', [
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
                // Enrollment is granted once the invoice is confirmed paid
                // (see Invoice::enrollIfPaid()), not at invoice generation time.
                Log::info('Courses list enroll invoice generated', [
                    'course_id' => $course->id,
                    'user_id' => $user->id,
                    'invoice_number' => $result['invoice']->invoice_number,
                ]);

                session()->flash('enrollment_success', true);
                session()->flash('success_message', "Invoice generated for {$course->title}. Please complete payment to activate your enrollment.");

                return $this->redirectRoute('course.invoice.payment-options', ['invoiceNumber' => $result['invoice']->invoice_number]);
            } else {
                Log::error('Courses list enroll invoice generation failed', [
                    'course_id' => $course->id,
                    'user_id' => $user->id,
                    'error' => $result['message'],
                ]);
                session()->flash('error', 'Failed to generate invoice: ' . $result['message']);
                return;
            }
        } catch (\Exception $e) {
            Log::error('Courses list enroll invoice generation exception', [
                'course_id' => $course->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('error', 'An error occurred while processing enrollment: ' . $e->getMessage());
            return;
        }
    }

    /**
     * Handle enrollment via Paystack for Online Courses and Training Schedule
     */
    public function enrollViaPaystack($type = 'online-courses')
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to enroll.');
            return redirect()->route('login');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Determine the payment description based on type
        $description = $type === 'online-courses'
            ? 'Online Courses Enrollment'
            : 'Training Schedule/Calendar Enrollment';

        // Create a generic payable model for this type of payment
        // We'll use a dummy Course model or create a custom approach
        $payable = new \App\Models\Course([
            'id' => 0,
            'title' => $description,
        ]);

        // Initialize Paystack payment using the service
        $result = $this->paystackService->initializePayment(
            $user,
            $payable,
            self::ENROLLMENT_AMOUNT,
            [
                'currency' => 'NGN',
                'type' => $type,
                'description' => $description,
            ]
        );

        if ($result['status']) {
            // Redirect to Paystack
            return redirect()->away($result['authorization_url']);
        }

        session()->flash('error', $result['message'] ?? 'Payment initialization failed. Please try again.');
        return;
    }

    /**
     * Set active tab
     */
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.courses.courses', [
            'courses' => $this->courses,
            'liveTrainings' => $this->liveTrainings,
            'totalCourses' => Course::published()->count(),
        ]);
    }
}
