<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use App\Models\DroneUpload;
use App\Models\DetectedObject;
use App\Models\TrajectoryCluster;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * Syllabus: Seeding, Migrations, Eloquent ORM
 *
 * Seeds: Admin user, Farmer user, Schemes, Farmers, Lands, Drone Uploads, Detections, Clusters
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. USERS ─────────────────────────────────────────────────────
        // Admin (Syllabus: Seeding)
        $admin = User::firstOrCreate(
            ['email' => 'admin@agritrek.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Legacy admin (from previous seeder, keep working)
        User::firstOrCreate(
            ['email' => 'hrithiksingh050@gmail.com'],
            [
                'name'     => 'Hrithik Singh',
                'password' => Hash::make('raj'),
                'role'     => 'admin',
            ]
        );

        // Farmer user
        $farmerUser = User::firstOrCreate(
            ['email' => 'farmer@agritrek.com'],
            [
                'name'     => 'Demo Farmer',
                'password' => Hash::make('password'),
                'role'     => 'farmer',
            ]
        );

        // Operator
        User::firstOrCreate(
            ['email' => 'operator@agritrek.com'],
            [
                'name'     => 'Operator User',
                'password' => Hash::make('password'),
                'role'     => 'operator',
            ]
        );

        // ── 2. BENEFICIARY SCHEMES ────────────────────────────────────────
        // Syllabus: Eloquent ORM CRUD (create)
        $schemesData = [
            [
                'scheme_name'          => 'PM-KISAN (PM Kisan Samman Nidhi)',
                'description'          => 'Direct income support of ₹6000/year to small and marginal farmers.',
                'eligibility_criteria' => 'Small and marginal farmers with less than 2 hectares of land.',
                'amount'               => 6000,
                'subsidy_amount'       => 6000,
                'last_date'            => now()->addMonths(3)->toDateString(),
                'is_active'            => true,
            ],
            [
                'scheme_name'          => 'Pradhan Mantri Fasal Bima Yojana (PMFBY)',
                'description'          => 'Crop insurance scheme providing financial support against crop failure.',
                'eligibility_criteria' => 'All farmers growing notified crops in notified areas.',
                'amount'               => 15000,
                'subsidy_amount'       => 15000,
                'last_date'            => now()->addMonths(2)->toDateString(),
                'is_active'            => true,
            ],
            [
                'scheme_name'          => 'Kisan Credit Card (KCC)',
                'description'          => 'Short-term credit for purchase of inputs, maintenance, etc.',
                'eligibility_criteria' => 'Farmers, tenant farmers, and SHG members.',
                'amount'               => 50000,
                'subsidy_amount'       => 50000,
                'last_date'            => now()->addMonths(6)->toDateString(),
                'is_active'            => true,
            ],
            [
                'scheme_name'          => 'Soil Health Card Scheme',
                'description'          => 'Provides soil health cards with crop-wise nutrient recommendations.',
                'eligibility_criteria' => 'All farmers. Free of cost.',
                'amount'               => 0,
                'subsidy_amount'       => 0,
                'last_date'            => now()->addMonths(12)->toDateString(),
                'is_active'            => true,
            ],
            [
                'scheme_name'          => 'Drip Irrigation Subsidy (PMKSY)',
                'description'          => 'Subsidy on drip and sprinkler irrigation systems.',
                'eligibility_criteria' => 'Farmers with own land. Higher subsidy for SC/ST.',
                'amount'               => 80000,
                'subsidy_amount'       => 80000,
                'last_date'            => now()->addMonths(4)->toDateString(),
                'is_active'            => true,
            ],
        ];

        $schemes = [];
        foreach ($schemesData as $data) {
            $schemes[] = BeneficiaryScheme::firstOrCreate(
                ['scheme_name' => $data['scheme_name']],
                $data
            );
        }

        // ── 3. SAMPLE FARMERS + LANDS + ENROLLMENTS ───────────────────────
        $villages  = ['Palampur', 'Baijnath', 'Dharamshala', 'Kangra', 'Nurpur', 'Hamirpur', 'Una'];
        $crops     = ['Wheat', 'Rice', 'Maize', 'Potato', 'Tomato', 'Apple', 'Sugarcane'];
        $soilTypes = ['Loamy', 'Sandy', 'Clay', 'Silty', 'Peaty'];
        $statuses  = ['applied', 'approved', 'rejected', 'disbursed'];

        $farmers = [];
        for ($i = 1; $i <= 12; $i++) {
            $farmer = Farmer::firstOrCreate(
                ['phone' => '98765' . str_pad($i, 6, '0', STR_PAD_LEFT)],
                [
                    'unique_farmer_id'    => 'AGT-2024-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'full_name'           => 'Farmer ' . $i . ' Kumar',
                    'father_name'         => 'Father of Farmer ' . $i,
                    'email'               => 'farmer' . $i . '@example.com',
                    'gender'              => $i % 2 === 0 ? 'Male' : 'Female',
                    'date_of_birth'       => now()->subYears(rand(30, 65))->toDateString(),
                    'aadhaar_number'      => '3456' . str_pad($i * 100, 8, '0', STR_PAD_LEFT),
                    'address'             => 'House No ' . ($i * 10) . ', Village Road',
                    'village'             => $villages[array_rand($villages)],
                    'district'            => 'Kangra',
                    'state'               => 'Himachal Pradesh',
                    'pincode'             => '176' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'farming_experience'  => rand(2, 30),
                    'primary_crop'        => $crops[array_rand($crops)],
                    'farming_type'        => rand(0, 1) ? 'Organic' : 'Conventional',
                    'annual_income'       => rand(60000, 500000),
                    'registration_status' => 'completed',
                    'verification_status' => ['unverified', 'pending', 'verified'][rand(0, 2)],
                    'sustainability_score'=> rand(55, 98),
                ]
            );
            $farmers[] = $farmer;

            // Land record
            $land = Land::firstOrCreate(
                ['farmer_id' => $farmer->id, 'khasra_number' => 'K-' . rand(100, 999)],
                [
                    'area_in_acres'    => round(rand(10, 100) / 10, 1),
                    'land_type'        => rand(0, 1) ? 'irrigated' : 'non-irrigated',
                    'survey_number'    => 'SUR-' . rand(1000, 9999),
                    'soil_type'        => $soilTypes[array_rand($soilTypes)],
                    'irrigation_type'  => ['Canal', 'Borewell', 'Drip', 'Sprinkler', 'Rainfed'][rand(0, 4)],
                    'current_crop'     => $crops[array_rand($crops)],
                    'longitude'        => 76.5 + (rand(1, 200) / 1000),
                    'latitude'         => 32.1 + (rand(1, 200) / 1000),
                ]
            );

            // Scheme enrollment
            $randomScheme = $schemes[array_rand($schemes)];
            if (!$farmer->schemes()->where('scheme_id', $randomScheme->id)->exists()) {
                $farmer->schemes()->attach($randomScheme->id, [
                    'status'        => $statuses[array_rand($statuses)],
                    'applied_date'  => now()->subMonths(rand(1, 8)),
                    'approved_date' => now()->subDays(rand(1, 60)),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            // Drone upload + detections + clusters
            $upload = DroneUpload::create([
                'farmer_id'         => $farmer->id,
                'land_id'           => $land->id,
                'file_path'         => 'drone-uploads/sample_' . $i . '.jpg',
                'file_type'         => 'image',
                'original_filename' => 'aerial_field_' . $i . '.jpg',
                'file_size'         => rand(500000, 5000000),
                'notes'             => 'Simulated drone survey for testing purposes.',
                'status'            => 'analyzed',
            ]);

            $objectTypes = ['Crop Zone', 'Pest Area', 'Waterlogged Area', 'Dry Patch', 'Tractor', 'Animal', 'Worker'];
            $clusterTypes = ['Pest Hotspot', 'Irrigation Hotspot', 'Repeated Tractor Route', 'Animal Intrusion Zone'];
            $directions   = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];

            foreach (array_rand($objectTypes, 3) as $idx) {
                $obj = DetectedObject::create([
                    'drone_upload_id' => $upload->id,
                    'object_type'     => $objectTypes[$idx],
                    'confidence_score'=> round(rand(60, 99) + rand(0, 9) / 10, 1),
                    'coord_x'         => rand(10, 780),
                    'coord_y'         => rand(10, 580),
                    'width'           => rand(20, 200),
                    'height'          => rand(20, 200),
                    'metadata'        => ['simulated' => true],
                ]);

                // Trajectory cluster
                TrajectoryCluster::create([
                    'detected_object_id' => $obj->id,
                    'object_type'        => $objectTypes[$idx],
                    'trajectory_path'    => json_encode([
                        ['lat' => $land->latitude + 0.001, 'lng' => $land->longitude + 0.001],
                        ['lat' => $land->latitude + 0.002, 'lng' => $land->longitude + 0.002],
                        ['lat' => $land->latitude + 0.003, 'lng' => $land->longitude + 0.001],
                    ]),
                    'speed'       => round(rand(5, 50) + rand(0, 9) / 10, 1),
                    'direction'   => $directions[array_rand($directions)],
                    'cluster_id'  => rand(1, 5),
                    'cluster_type'=> $clusterTypes[array_rand($clusterTypes)],
                    'center_lat'  => $land->latitude ?? 32.1,
                    'center_lng'  => $land->longitude ?? 76.5,
                    'point_count' => rand(3, 20),
                    'notes'       => 'Auto-generated cluster from seeder.',
                ]);
            }
        }

        // Link farmer@agritrek.com to first seeded farmer record
        if ($farmerUser && isset($farmers[0])) {
            $farmers[0]->update(['email' => 'farmer@agritrek.com']);
        }

        $this->command->info('✅ AgriTrek database seeded successfully!');
        $this->command->info('   Admin: admin@agritrek.com / password');
        $this->command->info('   Farmer: farmer@agritrek.com / password');
    }
}
