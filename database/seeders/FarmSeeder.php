<?php

namespace Database\Seeders;

use App\Domain\Farming\Models\Farm;
use App\Domain\Farming\Models\Field;
use App\Domain\Farming\Models\HarvestBatch;
use App\Models\User;
use Illuminate\Database\Seeder;

class FarmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some test users if they don't exist
        $users = [];
        for ($i = 1; $i <= 3; $i++) {
            $users[] = User::firstOrCreate(
                ['email' => "farmer{$i}@example.com"],
                [
                    'name' => "Farmer {$i}",
                    'password' => bcrypt('password'),
                ]
            );
        }

        // Sample farm data
        $farms = [
            [
                'name' => 'Green Valley Farm',
                'code' => 'GVF001',
                'location' => 'Kisumu County, Kenya',
                'latitude' => -0.0917,
                'longitude' => 34.7680,
                'total_area' => 150.50,
                'cultivable_area' => 120.75,
                'contact_person' => 'John Ochieng',
                'contact_phone' => '+254712345678',
                'contact_email' => 'john@greenvalley.farm',
            ],
            [
                'name' => 'Sunrise Stevia Estate',
                'code' => 'SSE002',
                'location' => 'Nakuru County, Kenya',
                'latitude' => -0.3031,
                'longitude' => 36.0800,
                'total_area' => 200.00,
                'cultivable_area' => 180.50,
                'contact_person' => 'Mary Wanjiku',
                'contact_phone' => '+254723456789',
                'contact_email' => 'mary@sunrisestevia.farm',
            ],
            [
                'name' => 'Highland Stevia Farms',
                'code' => 'HSF003',
                'location' => 'Kericho County, Kenya',
                'latitude' => -0.3689,
                'longitude' => 35.2863,
                'total_area' => 300.25,
                'cultivable_area' => 250.00,
                'contact_person' => 'Peter Kipkoech',
                'contact_phone' => '+254734567890',
                'contact_email' => 'peter@highlandstevia.farm',
            ],
        ];

        foreach ($farms as $index => $farmData) {
            $farm = Farm::create(array_merge($farmData, [
                'owner_id' => $users[$index]->id,
                'status' => 'active',
                'established_date' => now()->subYears(rand(1, 5)),
                'notes' => 'Sample farm for development testing',
            ]));

            // Create fields for each farm
            $this->createFieldsForFarm($farm);
            
            // Create some harvest batches
            $this->createHarvestsForFarm($farm, $users);
        }
    }

    private function createFieldsForFarm(Farm $farm): void
    {
        $fieldCount = rand(3, 6);
        
        for ($i = 1; $i <= $fieldCount; $i++) {
            $plantingDate = now()->subMonths(rand(1, 6));
            
            Field::create([
                'farm_id' => $farm->id,
                'name' => "Field {$i}",
                'code' => "{$farm->code}-F{$i}",
                'area' => rand(10, 30) + (rand(0, 99) / 100),
                'planting_date' => $plantingDate,
                'expected_harvest_date' => $plantingDate->copy()->addMonths(4),
                'soil_type' => ['Clay', 'Loam', 'Sandy', 'Silt'][rand(0, 3)],
                'irrigation_type' => ['drip', 'sprinkler', 'rainfed', 'mixed'][rand(0, 3)],
                'plant_count' => rand(5000, 15000),
                'plant_spacing' => rand(30, 50) / 100,
                'row_spacing' => rand(60, 80) / 100,
                'status' => ['active', 'dormant', 'harvesting'][rand(0, 2)],
                'notes' => 'Sample field for testing',
            ]);
        }
    }

    private function createHarvestsForFarm(Farm $farm, array $users): void
    {
        $fields = $farm->fields;
        $harvestCount = rand(5, 15);
        
        for ($i = 1; $i <= $harvestCount; $i++) {
            $field = $fields->random();
            $harvestDate = now()->subDays(rand(1, 60));
            
            HarvestBatch::create([
                'batch_number' => sprintf('HB-%s-%04d', $harvestDate->format('Ymd'), $i),
                'farm_id' => $farm->id,
                'field_id' => $field->id,
                'harvest_date' => $harvestDate,
                'quantity' => rand(50, 500) + (rand(0, 99) / 100),
                'moisture_content' => rand(60, 85) + (rand(0, 99) / 100),
                'temperature' => rand(20, 35) + (rand(0, 99) / 100),
                'quality_grade' => ['A', 'A', 'B', 'B', 'B', 'C'][rand(0, 5)],
                'harvested_by' => $users[rand(0, count($users) - 1)]->id,
                'received_by' => $users[rand(0, count($users) - 1)]->id,
                'status' => ['pending', 'in_transit', 'delivered', 'processing', 'processed'][rand(0, 4)],
                'notes' => 'Sample harvest batch for testing',
                'qr_code' => 'QR-' . strtoupper(uniqid()),
            ]);
        }
    }
}