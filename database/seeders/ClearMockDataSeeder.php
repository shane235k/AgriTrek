<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ClearMockDataSeeder
 *
 * Drops/Truncates all mock/simulated database records for farmers, lands,
 * telemetries, harvest logs, predictions, alerts, and drone uploads.
 * Preserves the essential admin/operator users and standard beneficiary scheme types
 * so the application remains functional but completely fresh.
 */
class ClearMockDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->warn('🧹 Starting database cleanup to remove all static/mock records...');

        // Disable foreign key checks to safely truncate tables
        Schema::disableForeignKeyConstraints();

        // Tables to truncate completely
        $tablesToTruncate = [
            'trajectory_clusters',
            'detected_objects',
            'drone_uploads',
            'farm_alerts',
            'farm_tasks',
            'harvest_logs',
            'land_telemetries',
            'lands',
            'farmer_schemes',
            'farmers',
            'yield_predictions',
            'disease_predictions',
            'ai_recommendations',
            'notifications',
            'failed_login_logs',
            'contact_messages',
            'weather_logs',
            'weather_alerts',
            'activity_log',
        ];

        foreach ($tablesToTruncate as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
                $this->command->info("   ✔️ Truncated table: {$table}");
            }
        }

        // Clean users table: remove all farmer accounts, keep admins and operators
        if (Schema::hasTable('users')) {
            $deletedUsers = DB::table('users')->where('role', 'farmer')->delete();
            $this->command->info("   ✔️ Removed {$deletedUsers} farmer user account(s).");
            
            // Ensure demo admin exists
            DB::table('users')->updateOrInsert(
                ['email' => 'admin@agritrek.com'],
                [
                    'name' => 'Admin User',
                    'password' => bcrypt('password'),
                    'role' => 'admin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Ensure demo operator exists
            DB::table('users')->updateOrInsert(
                ['email' => 'operator@agritrek.com'],
                [
                    'name' => 'Operator User',
                    'password' => bcrypt('password'),
                    'role' => 'operator',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $this->command->info('   ✔️ Admin and Operator accounts verified.');
        }

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();

        $this->command->info('✅ AgriTrek database cleared of all static mock data successfully!');
    }
}
