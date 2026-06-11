<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\LiveTraining;
use App\Models\LiveTrainingRegistration;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RevenueWidget extends BaseWidget
{
  protected static ?int $sort = 3;

  protected function getStats(): array
  {
    return [
      Stat::make('Live Training Registrations', LiveTrainingRegistration::count())
        ->description('Total enrolled participants')
        ->icon('heroicon-o-user-plus')
        ->color('info'),

      Stat::make('Total Live Trainings', LiveTraining::count())
        ->description('All created training sessions')
        ->icon('heroicon-o-video-camera')
        ->color('success'),

      Stat::make(
        'Total Revenue',
        '₦' . number_format(Payment::where('status', 'success')->sum('amount'), 2)
      )
        ->description('Successful payments received')
        ->icon('heroicon-o-banknotes')
        ->color('warning'),

      Stat::make('Total Invoices', Invoice::count())
        ->description('Generated billing records')
        ->icon('heroicon-o-document-text')
        ->color('primary'),
    ];
  }

  protected function getColumns(): int
  {
    return 4;
  }
}
