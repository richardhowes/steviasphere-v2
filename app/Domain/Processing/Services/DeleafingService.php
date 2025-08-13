<?php

namespace App\Domain\Processing\Services;

use App\Domain\Processing\Models\Bale;
use App\Domain\Processing\Models\DeleafingBatch;
use App\Domain\Processing\Models\DriedBag;
use App\Domain\Shared\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DeleafingService extends BaseService
{
    public function createDeleafingBatch(array $data): DeleafingBatch
    {
        return DB::transaction(function () use ($data) {
            $driedBagIds = $data['dried_bag_ids'] ?? [];
            $driedBags = DriedBag::whereIn('id', $driedBagIds)
                ->where('status', 'stored')
                ->get();

            if ($driedBags->count() !== count($driedBagIds)) {
                throw new \Exception("Some dried bags are not available for processing");
            }

            $totalWeight = $driedBags->sum('weight');
            
            if ($totalWeight < 100) {
                throw new \Exception("Minimum batch size is 100kg. Current: {$totalWeight}kg");
            }

            if ($totalWeight > 500) {
                throw new \Exception("Maximum batch size is 500kg. Current: {$totalWeight}kg");
            }

            $deleafingBatch = DeleafingBatch::create([
                'processed_date' => $data['processed_date'] ?? now(),
                'user_id' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            if (!empty($driedBagIds)) {
                $deleafingBatch->driedBags()->attach($driedBagIds);
            }

            return $deleafingBatch;
        });
    }

    public function startPreparation(DeleafingBatch $batch): DeleafingBatch
    {
        if ($batch->stage !== 'created') {
            throw new \Exception("Batch must be in 'created' stage to start preparation");
        }

        if ($batch->driedBags->isEmpty()) {
            throw new \Exception("Cannot start preparation without dried bags");
        }

        $batch->startPreparation();
        
        return $batch->fresh();
    }

    public function startFeeding(DeleafingBatch $batch): DeleafingBatch
    {
        if ($batch->stage !== 'preparation') {
            throw new \Exception("Batch must be in 'preparation' stage to start feeding");
        }

        $batch->startFeeding();
        
        return $batch->fresh();
    }

    public function startDeleafing(DeleafingBatch $batch): DeleafingBatch
    {
        if ($batch->stage !== 'feeding') {
            throw new \Exception("Batch must be in 'feeding' stage to start deleafing");
        }

        $batch->startDeleafing();
        
        return $batch->fresh();
    }

    public function completeDeleafing(DeleafingBatch $batch, array $data): DeleafingBatch
    {
        if ($batch->stage !== 'deleafing') {
            throw new \Exception("Batch must be in 'deleafing' stage to complete");
        }

        $batch->leaf_weight = $data['leaf_weight'] ?? 0;
        $batch->save();

        $batch->completeDeleafing();

        return $batch->fresh();
    }

    public function createBales(DeleafingBatch $batch, array $bales): Collection
    {
        if (!$batch->canCreateBales()) {
            throw new \Exception("Cannot create bales for batch in stage: {$batch->stage}");
        }

        return DB::transaction(function () use ($batch, $bales) {
            $createdBales = new Collection();

            if ($batch->stage === 'sieving') {
                $batch->startBaling();
            }

            foreach ($bales as $baleData) {
                $weight = $baleData['weight'];
                
                if (!in_array($weight, [100, 150, 200])) {
                    throw new \Exception("Bale weight must be 100kg, 150kg, or 200kg. Given: {$weight}kg");
                }

                $bale = Bale::create([
                    'deleafing_batch_id' => $batch->id,
                    'weight' => $weight,
                    'compression_ratio' => $baleData['compression_ratio'] ?? 3.0,
                    'quality_grade' => $baleData['quality_grade'] ?? 'standard',
                    'storage_location' => $baleData['storage_location'] ?? null,
                    'baled_date' => $baleData['baled_date'] ?? now(),
                    'notes' => $baleData['notes'] ?? null,
                ]);

                $createdBales->push($bale);
            }

            return $createdBales;
        });
    }

    public function completeBaling(DeleafingBatch $batch): DeleafingBatch
    {
        if (!in_array($batch->stage, ['baling', 'sieving'])) {
            throw new \Exception("Cannot complete baling for batch in stage: {$batch->stage}");
        }

        if ($batch->bales->isEmpty()) {
            throw new \Exception("Cannot complete baling without any bales");
        }

        $batch->completeBaling();

        return $batch->fresh();
    }

    public function getDeleafingMetrics(DeleafingBatch $batch): array
    {
        return [
            'input_weight' => $batch->input_weight,
            'output_weight' => $batch->output_weight,
            'leaf_weight' => $batch->leaf_weight,
            'waste_weight' => $batch->waste_weight,
            'yield_ratio' => $batch->calculateYieldRatio(),
            'leaf_percentage' => $batch->calculateLeafPercentage(),
            'duration_hours' => $batch->getTotalDuration(),
            'bale_count' => $batch->bales->count(),
            'bag_count' => $batch->driedBags->count(),
        ];
    }

    public function getAvailableDriedBags(): Collection
    {
        return DriedBag::where('status', 'stored')
            ->with(['dryingBatch', 'harvestBatch.field.farm'])
            ->orderBy('bagged_date')
            ->get()
            ->map(function ($bag) {
                return [
                    'id' => $bag->id,
                    'bag_number' => $bag->bag_number,
                    'weight' => $bag->weight,
                    'moisture_content' => $bag->moisture_content,
                    'bagged_date' => $bag->bagged_date->format('Y-m-d'),
                    'storage_days' => $bag->getStorageDuration(),
                    'is_expiring' => $bag->isExpiringSoon(),
                    'drying_batch' => $bag->dryingBatch ? $bag->dryingBatch->batch_code : null,
                    'origin' => $bag->is_mixed_origin ? 'Mixed' : 
                              ($bag->harvestBatch && $bag->harvestBatch->field ? 
                               $bag->harvestBatch->field->farm->name : 'Unknown'),
                ];
            });
    }

    public function validateBaleCreation(DeleafingBatch $batch, array $baleWeights): void
    {
        $totalBaleWeight = array_sum($baleWeights);
        $expectedOutputWeight = $batch->input_weight * 0.65; // Expected 60-70% yield

        if ($totalBaleWeight > $batch->input_weight) {
            throw new \Exception("Total bale weight ({$totalBaleWeight}kg) cannot exceed input weight ({$batch->input_weight}kg)");
        }

        if ($totalBaleWeight < $expectedOutputWeight * 0.9) {
            throw new \Exception("Total bale weight ({$totalBaleWeight}kg) is too low. Expected at least " . 
                              round($expectedOutputWeight * 0.9, 2) . "kg");
        }
    }

    /**
     * Validate business rules for deleafing operations
     */
    protected function validateBusinessRules(array $data): bool
    {
        // Validate minimum batch size (100kg per business rules)
        if (isset($data['input_weight']) && $data['input_weight'] < 100) {
            throw new \Exception("Minimum batch size is 100kg");
        }

        // Validate maximum batch size (500kg per business rules)
        if (isset($data['input_weight']) && $data['input_weight'] > 500) {
            throw new \Exception("Maximum batch size is 500kg");
        }

        // Validate output ratio (60-70% expected yield)
        if (isset($data['input_weight']) && isset($data['output_weight'])) {
            $ratio = ($data['output_weight'] / $data['input_weight']) * 100;
            if ($ratio < 60 || $ratio > 70) {
                // This is a warning, not a hard stop
                \Log::warning("Unusual deleafing yield ratio: {$ratio}%");
            }
        }

        // Validate bale weights (must be 100, 150, or 200kg)
        if (isset($data['bale_weights'])) {
            foreach ($data['bale_weights'] as $weight) {
                if (!in_array($weight, [100, 150, 200])) {
                    throw new \Exception("Bale weight must be 100kg, 150kg, or 200kg");
                }
            }
        }

        return true;
    }
}