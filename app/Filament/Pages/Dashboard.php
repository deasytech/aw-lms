<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\TotalUsers;
use App\Filament\Widgets\RevenueWidget;
use App\Filament\Widgets\CoursesWidget;
use App\Filament\Widgets\StudentRegistrationChart;
use App\Filament\Widgets\LatestCoursesChart;

class Dashboard extends BaseDashboard
{
    protected function getFilters(): array
    {
        return [
            'period' => [
                'all' => 'All time',
                'month' => 'This month',
            ],
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TotalUsers::class,
            RevenueWidget::class,
            CoursesWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            StudentRegistrationChart::class,
            LatestCoursesChart::class,
        ];
    }
}
