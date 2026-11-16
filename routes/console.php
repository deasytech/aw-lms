<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Live training reminders (24h and 1h before start). Needs the standard
// scheduler cron entry: * * * * * php artisan schedule:run
Schedule::command('live-trainings:send-reminders')->everyMinute()->withoutOverlapping();
