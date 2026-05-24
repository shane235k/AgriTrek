<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FarmDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $farmers = \App\Models\Farmer::with('lands')->get();

        foreach ($farmers as $farmer) {
            // Seed Tasks for Farmer
            $tasks = [
                ['title' => 'Apply Fertilizer to Corn', 'assigned_to' => 'Lissa Maurina', 'status' => 'cancelled'],
                ['title' => 'Irrigation Pump Overhaul', 'assigned_to' => 'Martin Backenboer', 'status' => 'approved'],
                ['title' => 'Soil Nutrient Testing', 'assigned_to' => 'Self', 'status' => 'pending'],
            ];

            foreach ($tasks as $task) {
                \App\Models\FarmTask::create([
                    'farmer_id' => $farmer->id,
                    'title' => $task['title'],
                    'assigned_to' => $task['assigned_to'],
                    'due_date' => now()->addDays(rand(1, 14)),
                    'status' => $task['status'],
                ]);
            }

            foreach ($farmer->lands as $index => $land) {
                // Seed Telemetry
                \App\Models\LandTelemetry::create([
                    'land_id' => $land->id,
                    'nitrogen_level' => rand(30, 80),
                    'phosphorus_level' => rand(20, 60),
                    'potassium_level' => rand(40, 90),
                    'performance_score' => rand(60, 95),
                    'health_score' => rand(20, 80),
                    'moisture_level' => rand(40, 80),
                    'pesticide_use' => ['Low', 'None', 'High'][rand(0, 2)],
                    'planting_date' => now()->subDays(rand(30, 150)),
                ]);

                // Seed Harvest Logs (historical yield curve)
                for ($i = 1; $i <= 9; $i++) {
                    \App\Models\HarvestLog::create([
                        'land_id' => $land->id,
                        'crop_name' => $land->current_crop ?? ['Wheat', 'Corn', 'Rice'][rand(0, 2)],
                        'tons_harvested' => rand(150, 500),
                        'revenue' => rand(10000, 50000),
                        'harvest_date' => now()->subMonths(9 - $i),
                    ]);
                }

                // Seed Alerts
                if (rand(0, 1)) {
                    \App\Models\FarmAlert::create([
                        'land_id' => $land->id,
                        'type' => 'pathogen',
                        'severity' => 'high',
                        'message' => 'Autonomous Sentinel scans spotted potential blight patterns. Immediate nitrogen treatment recommended.',
                        'latitude' => $land->latitude ?? 0.0,
                        'longitude' => $land->longitude ?? 0.0,
                        'is_resolved' => false,
                    ]);
                }
                if (rand(0, 1)) {
                    \App\Models\FarmAlert::create([
                        'land_id' => $land->id,
                        'type' => 'moisture',
                        'severity' => 'low',
                        'message' => 'Soil moisture holds at optimal levels. Sub-surface clay retains irrigation well. No immediate watering required.',
                        'latitude' => $land->latitude ?? 0.0,
                        'longitude' => $land->longitude ?? 0.0,
                        'is_resolved' => false,
                    ]);
                }
            }
        }
    }
}
