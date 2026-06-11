<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Illuminate\Support\Carbon;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class StudentRegistrationChart extends ApexChartWidget
{
    protected static ?int $sort = 4;

    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'studentRegistrationChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Student Registrations';

    protected static ?string $subheading = 'Monthly student registrations for the current year';

    /**
     * Get monthly registration data for learners
     *
     * @return array
     */
    protected function getRegistrationData(): array
    {
        $currentYear = Carbon::now()->year;

        // Get learner registrations grouped by month for current year
        $registrations = User::where('role', 'learner')
            ->whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Initialize array with 0 for all months
        $monthlyData = array_fill(1, 12, 0);

        // Fill in actual registration counts
        foreach ($registrations as $month => $count) {
            $monthlyData[$month] = $count;
        }

        return array_values($monthlyData);
    }

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     *
     * @return array
     */
    protected function getOptions(): array
    {
        return [
            'chart' => [
                'type' => 'area',
                'height' => 300,
            ],
            'series' => [
                [
                    'name' => 'Student Registrations',
                    'data' => $this->getRegistrationData(),
                ],
            ],
            'xaxis' => [
                'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'colors' => ['#f59e0b'],
            'stroke' => [
                'curve' => 'smooth',
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
        ];
    }

    protected function getColumns(): int
    {
        return 1;
    }
}
