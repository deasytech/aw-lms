<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalUsers extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('All registered users')
                ->icon('heroicon-o-users')
                ->color('info'),

            Stat::make('Total Admins', User::where('role', 'admin')->count())
                ->description('Platform administrators')
                ->icon('heroicon-o-shield-check')
                ->color('danger'),

            Stat::make('Total Students', User::where('role', 'learner')->count())
                ->description('Active learners on the platform')
                ->icon('heroicon-o-academic-cap')
                ->color('success'),

            Stat::make('Total Instructors', User::where('role', 'instructor')->count())
                ->description('Course creators and tutors')
                ->icon('heroicon-o-presentation-chart-line')
                ->color('warning'),
        ];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}
