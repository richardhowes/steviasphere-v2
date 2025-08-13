<?php

namespace Database\Seeders;

use App\Domain\Farming\Models\Farm;
use App\Domain\Farming\Models\Field;
use App\Domain\Farming\Models\HarvestBatch;
use App\Domain\Processing\Models\Bale;
use App\Domain\Processing\Models\DeleafingBatch;
use App\Domain\Processing\Models\DriedBag;
use App\Domain\Processing\Models\Dryer;
use App\Domain\Processing\Models\DryingBatch;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProcessingSeeder extends Seeder
{
    public function run(): void
    {
        // Create dryers
        $dryers = $this->createDryers();
        
        // Get or create test user
        $user = User::first() ?? User::factory()->create([
            'name' => 'Processing Manager',
            'email' => 'processing@steviasphere.com',
        ]);
        
        // Get harvest batches to process
        $harvestBatches = HarvestBatch::where('status', 'delivered')->get();
        
        if ($harvestBatches->isEmpty()) {
            // Create some harvest batches if none exist
            $this->createTestHarvestBatches();
            $harvestBatches = HarvestBatch::where('status', 'delivered')->get();
        }
        
        // Create drying batches
        $this->createDryingBatches($dryers, $harvestBatches, $user);
        
        // Create deleafing batches
        $this->createDeleafingBatches($user);
    }
    
    private function createDryers(): array
    {
        $dryerData = [
            ['name' => 'Dryer Unit 1', 'code' => 'DRY-001', 'capacity' => 1000, 'location' => 'Warehouse A'],
            ['name' => 'Dryer Unit 2', 'code' => 'DRY-002', 'capacity' => 1500, 'location' => 'Warehouse A'],
            ['name' => 'Dryer Unit 3', 'code' => 'DRY-003', 'capacity' => 800, 'location' => 'Warehouse B'],
            ['name' => 'Mobile Dryer 1', 'code' => 'DRY-M01', 'capacity' => 500, 'location' => 'Field Station'],
        ];
        
        $dryers = [];
        foreach ($dryerData as $data) {
            $dryers[] = Dryer::firstOrCreate(
                ['code' => $data['code']],
                array_merge($data, [
                    'status' => 'active',
                    'temperature_min' => 35,
                    'temperature_max' => 45,
                ])
            );
        }
        
        return $dryers;
    }
    
    private function createTestHarvestBatches(): void
    {
        // Ensure we have farms and fields
        if (Farm::count() === 0) {
            $this->call(FarmSeeder::class);
        }
        
        $fields = Field::inRandomOrder()->take(3)->get();
        
        foreach ($fields as $field) {
            for ($i = 0; $i < rand(2, 4); $i++) {
                HarvestBatch::create([
                    'batch_code' => 'HB-' . now()->format('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                    'field_id' => $field->id,
                    'harvest_date' => now()->subDays(rand(1, 10)),
                    'row_start' => $i * 10 + 1,
                    'row_end' => ($i + 1) * 10,
                    'wet_weight' => rand(200, 500),
                    'status' => 'delivered',
                    'delivery_date' => now()->subDays(rand(0, 5)),
                ]);
            }
        }
    }
    
    private function createDryingBatches(array $dryers, $harvestBatches, User $user): void
    {
        // Create completed drying batches
        for ($i = 0; $i < 3; $i++) {
            $dryer = $dryers[array_rand($dryers)];
            $batchDate = now()->subDays(rand(10, 20));
            
            $dryingBatch = DryingBatch::create([
                'batch_code' => DryingBatch::generateBatchCode(),
                'process_date' => $batchDate,
                'dryer_id' => $dryer->id,
                'user_id' => $user->id,
                'stage' => 'completed',
                'target_temperature' => rand(38, 42),
                'actual_temperature' => rand(37, 43),
                'duration_hours' => rand(48, 72),
                'moisture_content' => rand(8, 12),
                'started_at' => $batchDate->copy()->addHours(2),
                'drying_completed_at' => $batchDate->copy()->addHours(50),
                'bagging_completed_at' => $batchDate->copy()->addHours(52),
            ]);
            
            // Attach harvest batches
            $numBatches = min(rand(2, 4), $harvestBatches->count());
            $selectedBatches = $harvestBatches->random($numBatches);
            $dryingBatch->harvestBatches()->attach($selectedBatches->pluck('id'));
            
            // Calculate weights
            $totalWetWeight = $selectedBatches->sum('wet_weight');
            $totalDryWeight = $totalWetWeight * (rand(15, 20) / 100); // 15-20% of wet weight
            
            $dryingBatch->update([
                'total_wet_weight' => $totalWetWeight,
                'total_dry_weight' => $totalDryWeight,
            ]);
            
            // Create dried bags
            $this->createDriedBags($dryingBatch, $totalDryWeight);
        }
        
        // Create in-progress drying batch
        $dryer = $dryers[array_rand($dryers)];
        $dryingBatch = DryingBatch::create([
            'batch_code' => DryingBatch::generateBatchCode(),
            'process_date' => now(),
            'dryer_id' => $dryer->id,
            'user_id' => $user->id,
            'stage' => 'drying',
            'target_temperature' => 40,
            'started_at' => now()->subHours(24),
        ]);
        
        $numBatches = min(3, $harvestBatches->count());
        $selectedBatches = $harvestBatches->random($numBatches);
        $dryingBatch->harvestBatches()->attach($selectedBatches->pluck('id'));
        $dryingBatch->update(['total_wet_weight' => $selectedBatches->sum('wet_weight')]);
    }
    
    private function createDriedBags(DryingBatch $dryingBatch, float $totalWeight): void
    {
        $remainingWeight = $totalWeight;
        $bagNumber = 1;
        
        while ($remainingWeight > 0) {
            $bagWeight = min($remainingWeight, rand(25, 50)); // 25-50kg bags
            
            DriedBag::create([
                'bag_number' => $dryingBatch->batch_code . '-' . str_pad($bagNumber, 3, '0', STR_PAD_LEFT),
                'drying_batch_id' => $dryingBatch->id,
                'harvest_batch_id' => $dryingBatch->harvestBatches->random()->id ?? null,
                'weight' => $bagWeight,
                'moisture_content' => $dryingBatch->moisture_content ?? rand(8, 12),
                'qr_code' => 'BAG-' . uniqid(),
                'status' => 'stored',
                'storage_location' => 'Warehouse ' . chr(rand(65, 67)) . '-' . rand(1, 10),
                'bagged_date' => $dryingBatch->bagging_completed_at ?? now(),
                'is_mixed_origin' => $dryingBatch->harvestBatches->count() > 1,
            ]);
            
            $remainingWeight -= $bagWeight;
            $bagNumber++;
        }
    }
    
    private function createDeleafingBatches(User $user): void
    {
        $availableBags = DriedBag::where('status', 'stored')->get();
        
        if ($availableBags->count() < 4) {
            return; // Not enough bags to create deleafing batches
        }
        
        // Create completed deleafing batch
        $deleafingBatch = DeleafingBatch::create([
            'batch_number' => DeleafingBatch::generateBatchNumber(),
            'processed_date' => now()->subDays(5),
            'stage' => 'completed',
            'user_id' => $user->id,
            'started_at' => now()->subDays(5)->addHours(8),
            'deleafing_completed_at' => now()->subDays(5)->addHours(12),
            'baling_completed_at' => now()->subDays(5)->addHours(14),
        ]);
        
        // Attach bags
        $selectedBags = $availableBags->random(min(6, $availableBags->count()));
        $deleafingBatch->driedBags()->attach($selectedBags->pluck('id'));
        
        $inputWeight = $selectedBags->sum('weight');
        $outputWeight = $inputWeight * 0.65; // 65% yield
        $leafWeight = $inputWeight * 0.30; // 30% leaves
        $wasteWeight = $inputWeight * 0.05; // 5% waste
        
        $deleafingBatch->update([
            'input_weight' => $inputWeight,
            'output_weight' => $outputWeight,
            'leaf_weight' => $leafWeight,
            'waste_weight' => $wasteWeight,
        ]);
        
        // Mark bags as deleafed
        $selectedBags->each->update(['status' => 'deleafed']);
        
        // Create bales
        $this->createBales($deleafingBatch, $outputWeight);
        
        // Create in-progress deleafing batch if we have more bags
        $availableBags = DriedBag::where('status', 'stored')->get();
        if ($availableBags->count() >= 4) {
            $deleafingBatch = DeleafingBatch::create([
                'batch_number' => DeleafingBatch::generateBatchNumber(),
                'processed_date' => now(),
                'stage' => 'preparation',
                'user_id' => $user->id,
                'started_at' => now()->subHours(2),
            ]);
            
            $selectedBags = $availableBags->random(min(4, $availableBags->count()));
            $deleafingBatch->driedBags()->attach($selectedBags->pluck('id'));
            $deleafingBatch->update(['input_weight' => $selectedBags->sum('weight')]);
        }
    }
    
    private function createBales(DeleafingBatch $deleafingBatch, float $totalWeight): void
    {
        $remainingWeight = $totalWeight;
        $standardWeights = [100, 150, 200];
        
        while ($remainingWeight >= 100) {
            // Choose appropriate bale weight
            $possibleWeights = array_filter($standardWeights, fn($w) => $w <= $remainingWeight);
            if (empty($possibleWeights)) {
                break;
            }
            
            $baleWeight = $possibleWeights[array_rand($possibleWeights)];
            
            Bale::create([
                'bale_code' => Bale::generateBaleCode(),
                'deleafing_batch_id' => $deleafingBatch->id,
                'weight' => $baleWeight,
                'compression_ratio' => 3.0,
                'qr_code' => 'BALE-' . uniqid(),
                'quality_grade' => ['premium', 'standard'][array_rand(['premium', 'standard'])],
                'status' => 'stored',
                'storage_location' => 'Factory Storage ' . rand(1, 5),
                'baled_date' => $deleafingBatch->baling_completed_at ?? now(),
            ]);
            
            $remainingWeight -= $baleWeight;
        }
    }
}