<?php

namespace App\Livewire\Learning;

use App\Models\Course;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.main')]
class Learning extends Component
{
    protected const CATEGORY_META = [
        'Bespoke Courses' => [
            'title' => 'Explore Bespoke Courses',
            'badge' => 'Bespoke Training',
            'description' => "We understand that every learner's journey is unique. At Albert and Wand Consultancy, we offer specialised programmes in Business Management, Leadership, Administration, Sustainability, Artificial Intelligence, and related disciplines. Our flexible structure allows you to customise your learning pathway, aligning with your professional ambitions, interests, and long-term career objectives. Whether you're advancing your personal skills or driving company goals, we're here to support your growth.",
        ],
        'Online Courses' => [
            'title' => 'Explore Online Courses',
            'badge' => 'Online Courses',
            'description' => 'Our online courses leverage interactive and visual learning, recognising its impact on understanding and retention. We utilise recorded video lectures, carefully crafted visual slides, and structured materials to simplify complex concepts and promote clarity. Each module includes assessments to gauge progress and reinforce learning. By integrating multimedia resources and engaging content, we create a stimulating and accessible learning experience tailored to modern professionals\' needs, enhancing comprehension and knowledge retention.',
        ],
        'Calendar Courses' => [
            'title' => 'Explore Training Calendar/Schedule Courses',
            'badge' => 'Training Calendar/Schedule',
            'description' => 'Our curriculum is rooted in practical application, blending real-world examples, hands-on activities, and case studies that mirror current industry trends and business challenges. This ensures the knowledge and skills gained are not only academically sound but also immediately applicable in professional settings, making them highly valuable for individuals and organisations alike.',
        ],
    ];

    protected function getCourseGroups(): Collection
    {
        return Course::published()
            ->selectRaw('category, sub_category, COUNT(*) as total')
            ->whereNotNull('category')
            ->whereNotNull('sub_category')
            ->groupBy('category', 'sub_category')
            ->orderBy('category')
            ->orderBy('sub_category')
            ->get();
    }

    public function render()
    {
        $courseGroups = $this->getCourseGroups();

        $categoryData = collect(self::CATEGORY_META)
            ->map(function (array $meta, string $category) use ($courseGroups) {
                $subCategories = $courseGroups
                    ->where('category', $category)
                    ->map(fn($courseGroup) => [
                        'name' => $courseGroup->sub_category,
                        'count' => (int) $courseGroup->total,
                    ])
                    ->values();

                return [
                    ...$meta,
                    'name' => $category,
                    'count' => $subCategories->sum('count'),
                    'sub_categories' => $subCategories,
                ];
            })
            ->filter(fn(array $category) => $category['count'] > 0)
            ->values();

        return view('livewire.learning.learning', [
            'categoryData' => $categoryData,
        ]);
    }
}
