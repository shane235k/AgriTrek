<?php

namespace App\Console\Commands;

use App\Services\WeatherService;
use Illuminate\Console\Command;

class SyncWeatherCommand extends Command
{
    protected $signature = 'weather:sync {--force : Force refresh bypassing cache}';
    protected $description = 'Sync weather data for all tracked districts from OpenWeather API';

    public function handle(WeatherService $weatherService): int
    {
        $this->info('Starting weather intelligence sync...');
        $count = $weatherService->syncAllDistricts($this->option('force'));
        $this->info("Synced {$count} districts successfully.");
        return self::SUCCESS;
    }
}
