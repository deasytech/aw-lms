<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Material;
use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CoursesWidget extends BaseWidget
{
  use InteractsWithPageFilters;

  protected static ?int $sort = 2;

  protected function getStats(): array
  {
    $period = $this->filters['period'] ?? 'all';

    $fromDate = $period === 'month'
      ? Carbon::now()->startOfMonth()
      : null;

    $coursesQuery = Course::query();
    $lessonsQuery = Lesson::query();
    $materialsQuery = Material::query();
    $enrollmentsQuery = Enrollment::query();

    if ($fromDate) {
      $coursesQuery->where('created_at', '>=', $fromDate);
      $lessonsQuery->where('created_at', '>=', $fromDate);
      $materialsQuery->where('created_at', '>=', $fromDate);
      $enrollmentsQuery->where('created_at', '>=', $fromDate);
    }

    return [
      Stat::make('Courses', $coursesQuery->count())
        ->description($period === 'month' ? 'Courses created this month' : 'Total published courses')
        ->icon('heroicon-o-academic-cap')
        ->color('primary')
        ->url(route('filament.admin.resources.courses.index'))
        ->chart($this->monthlyTrend(Course::class)),

      Stat::make('Lessons', $lessonsQuery->count())
        ->description($period === 'month' ? 'Lessons added this month' : 'All course lessons')
        ->icon('heroicon-o-book-open')
        ->color('info')
        ->url(route('filament.admin.resources.lessons.index'))
        ->chart($this->monthlyTrend(Lesson::class)),

      Stat::make('Materials', $materialsQuery->count())
        ->description($period === 'month' ? 'Materials uploaded this month' : 'Uploaded learning resources')
        ->icon('heroicon-o-paper-clip')
        ->color('warning')
        ->url(route('filament.admin.resources.materials.index'))
        ->chart($this->monthlyTrend(Material::class)),

      Stat::make('Enrollments', $enrollmentsQuery->count())
        ->description($period === 'month' ? 'Enrollments this month' : 'Active student enrollments')
        ->icon('heroicon-o-user-group')
        ->color('success')
        ->url(route('filament.admin.resources.enrollments.index'))
        ->chart($this->monthlyTrend(Enrollment::class)),
    ];
  }

  protected function monthlyTrend(string $modelClass): array
  {
    $data = [];

    for ($i = 5; $i >= 0; $i--) {
      $start = now()->subMonths($i)->startOfMonth();
      $end = now()->subMonths($i)->endOfMonth();

      $data[] = $modelClass::whereBetween('created_at', [$start, $end])->count();
    }

    return $data;
  }

  protected function getColumns(): int
  {
    return 4;
  }
}
