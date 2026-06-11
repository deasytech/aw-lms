<?php

namespace App\Livewire\Home;

use Carbon\Carbon;
use App\Models\Course;
use App\Models\HomeHero;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Home extends Component
{
    public $popularCourses;
    public $calendarReminderCourses;
    public $search = '';
    public $selectedCategory = '';
    public $heroBanner;
    public $showUnderDevelopmentModal = false;

    public function mount()
    {
        $this->heroBanner = HomeHero::query()
            ->where('is_active', true)
            ->latest()
            ->first();

        $this->loadCourses();
        $this->loadCalendarReminderCourses();
    }

    public function loadCourses()
    {
        $query = Course::published()
            ->orderBy('students_count', 'desc')
            ->orderBy('rating', 'desc');

        // Apply search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Apply category filter
        if (!empty($this->selectedCategory)) {
            $query->where('sub_category', $this->selectedCategory);
        }

        $this->popularCourses = $query->take(6)->get();
    }

    public function updatedSearch()
    {
        $this->loadCourses();
    }

    public function updatedSelectedCategory()
    {
        $this->loadCourses();
    }

    public function searchCourses()
    {
        $this->loadCourses();
    }

    public function enrollInCourse($courseId)
    {
        $this->showUnderDevelopmentModal = true;
    }

    public function loadCalendarReminderCourses()
    {
        $now = now();

        $this->calendarReminderCourses = Course::published()
            ->where('category', 'Calendar Courses')
            ->whereNotNull('course_date')
            ->orderBy('course_date')
            ->get()
            ->filter(function (Course $course) use ($now) {
                $courseDate = Carbon::parse($course->course_date)->startOfDay();
                $displayStartsAt = $courseDate->copy()->subWeeks(6);
                $expiresAt = $courseDate->copy()->subDay();

                return $now->betweenIncluded($displayStartsAt, $expiresAt);
            })
            ->values();
    }

    public function getCategoriesProperty()
    {
        return [
            'Administrative Course',
            'Leadership Course',
            'Oil and Gas Course',
        ];
    }

    public function getCategoryCourseCount($category)
    {
        return Course::published()
            ->where('sub_category', $category)
            ->count();
    }

    public function getOnlineCourseCount()
    {
        return Course::published()
            ->where('category', 'Online Courses')
            ->count();
    }

    public function render()
    {
        $categories = [
            'Leadership Course',
            'Oil and Gas Course',
            'Administrative Course',
            'Online Course',
        ];

        $categoryData = [];
        foreach ($categories as $category) {
            if ($category === 'Online Course') {
                $categoryData[$category] = [
                    'count' => $this->getOnlineCourseCount(),
                ];
            } else {
                $categoryData[$category] = [
                    'count' => $this->getCategoryCourseCount($category),
                ];
            }
        }

        return view('livewire.home.home', [
            'categoryData' => $categoryData,
            'calendarReminderCourses' => $this->calendarReminderCourses,
        ]);
    }
}
