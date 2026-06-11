<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class LatestCoursesChart extends ApexChartWidget
{
    protected static ?int $sort = 5;

    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'latestCoursesChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Latest Courses';

    protected static ?string $subheading = 'Latest courses added to the platform';

    /**
     * Get latest courses data
     *
     * @return array
     */
    protected function getLatestCoursesData(): array
    {
        // Get the 10 latest published courses with their prices
        $courses = Course::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['title', 'price', 'is_free']);

        $data = [];
        foreach ($courses as $course) {
            $data[] = [
                'x' => $this->truncateTitle($course->title),
                'y' => $course->is_free ? 0 : (float) $course->price,
            ];
        }

        return $data;
    }

    /**
     * Truncate title for better display
     *
     * @param string $title
     * @return string
     */
    protected function truncateTitle(string $title): string
    {
        return strlen($title) > 20 ? substr($title, 0, 20) . '...' : $title;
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
                'type' => 'bar',
                'height' => 300,
            ],
            'series' => [
                [
                    'name' => 'Course Price ($)',
                    'data' => $this->getLatestCoursesData(),
                ],
            ],
            'xaxis' => [
                'type' => 'category',
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                    'rotate' => -45,
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
                'title' => [
                    'text' => 'Price ($)',
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'horizontal' => false,
                ],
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
