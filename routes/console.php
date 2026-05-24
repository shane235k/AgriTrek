<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;
use App\Jobs\SendScheduledAlerts;
use App\Jobs\SyncWeatherDataJob;

Schedule::job(new SendScheduledAlerts)->dailyAt('08:00');
Schedule::job(new SendScheduledAlerts)->hourly();

Schedule::job(new SyncWeatherDataJob)->hourly()->withoutOverlapping();
