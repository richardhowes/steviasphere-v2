<?php

namespace App\Domain\Processing\Services;

use App\Domain\Farming\Models\HarvestBatch;
use App\Domain\Processing\Models\DriedBag;
use App\Domain\Processing\Models\Dryer;
use App\Domain\Processing\Models\DryingBatch;
use App\Domain\Shared\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DryingService extends BaseService
{
    public function createDryingBatch(array $data): DryingBatch
    {
        return DB::transaction(function () use ($data) {
            $dryer = Dryer::findOrFail($data['dryer_id']);
            
            if (!$dryer->isAvailable()) {
                throw new \Exception("Dryer {$dryer->name} is not available");
            }

            $harvestBatchIds = $data['harvest_batch_ids'] ?? [];
            $harvestBatches = HarvestBatch::whereIn('id', $harvestBatchIds)->get();
            
            $totalWetWeight = $harvestBatches->sum('wet_weight');
            
            if (!$dryer->canAccommodateWeight($totalWetWeight)) {
                throw new \Exception("Dryer capacity exceeded. Available: {$dryer->getRemainingCapacity()}kg, Required: {$totalWetWeight}kg");
            }

            $dryingBatch = DryingBatch::create([
                'process_date' => $data['process_date'] ?? now(),
                'dryer_id' => $dryer->id,
                'user_id' => auth()->id(),
                'target_temperature' => $data['target_temperature'] ?? 40,
                'total_wet_weight' => $totalWetWeight,
                'notes' => $data['notes'] ?? null,
            ]);

            if (!empty($harvestBatchIds)) {
                $dryingBatch->harvestBatches()->attach($harvestBatchIds);
                
                HarvestBatch::whereIn('id', $harvestBatchIds)
                    ->update(['status' => 'processing']);
            }

            return $dryingBatch;
        });
    }

    public function startDrying(DryingBatch $dryingBatch): DryingBatch
    {
        if ($dryingBatch->stage !== 'created') {
            throw new \Exception("Drying batch must be in 'created' stage to start drying");
        }

        if ($dryingBatch->harvestBatches->isEmpty()) {
            throw new \Exception("Cannot start drying without harvest batches");
        }

        $dryingBatch->startDrying();
        
        return $dryingBatch->fresh();
    }

    public function completeDrying(DryingBatch $dryingBatch, array $data = []): DryingBatch
    {
        if ($dryingBatch->stage !== 'drying') {
            throw new \Exception("Drying batch must be in 'drying' stage to complete");
        }

        $dryingBatch->actual_temperature = $data['actual_temperature'] ?? $dryingBatch->target_temperature;
        $dryingBatch->moisture_content = $data['moisture_content'] ?? null;
        $dryingBatch->save();

        $dryingBatch->completeDrying();

        return $dryingBatch->fresh();
    }

    public function createDriedBags(DryingBatch $dryingBatch, array $bags): Collection
    {
        if (!$dryingBatch->canAddBags()) {
            throw new \Exception("Cannot add bags to drying batch in stage: {$dryingBatch->stage}");
        }

        return DB::transaction(function () use ($dryingBatch, $bags) {
            $createdBags = new Collection();

            if ($dryingBatch->stage === 'dried') {
                $dryingBatch->startBagging();
            }

            foreach ($bags as $bagData) {
                $bagNumber = $bagData['bag_number'] ?? $dryingBatch->getNextBagNumber();
                
                $driedBag = DriedBag::create([
                    'bag_number' => $bagNumber,
                    'drying_batch_id' => $dryingBatch->id,
                    'harvest_batch_id' => $bagData['harvest_batch_id'] ?? null,
                    'weight' => $bagData['weight'],
                    'moisture_content' => $bagData['moisture_content'] ?? $dryingBatch->moisture_content,
                    'storage_location' => $bagData['storage_location'] ?? null,
                    'bagged_date' => $bagData['bagged_date'] ?? now(),
                    'is_mixed_origin' => !isset($bagData['harvest_batch_id']) || 
                                       $dryingBatch->harvestBatches->count() > 1,
                    'notes' => $bagData['notes'] ?? null,
                ]);

                $createdBags->push($driedBag);
            }

            $dryingBatch->update([
                'total_dry_weight' => $dryingBatch->calculateDryWeight()
            ]);

            return $createdBags;
        });
    }

    public function completeBagging(DryingBatch $dryingBatch): DryingBatch
    {
        if (!in_array($dryingBatch->stage, ['bagging', 'dried'])) {
            throw new \Exception("Cannot complete bagging for drying batch in stage: {$dryingBatch->stage}");
        }

        if ($dryingBatch->driedBags->isEmpty()) {
            throw new \Exception("Cannot complete bagging without any dried bags");
        }

        $dryingBatch->completeBagging();

        return $dryingBatch->fresh();
    }

    public function getDryingMetrics(DryingBatch $dryingBatch): array
    {
        return [
            'wet_weight' => $dryingBatch->total_wet_weight,
            'dry_weight' => $dryingBatch->total_dry_weight,
            'conversion_ratio' => $dryingBatch->calculateConversionRatio(),
            'moisture_content' => $dryingBatch->moisture_content,
            'duration_hours' => $dryingBatch->getDryingDuration(),
            'bag_count' => $dryingBatch->driedBags->count(),
            'average_bag_weight' => $dryingBatch->driedBags->avg('weight'),
        ];
    }

    public function getAvailableDryers(): Collection
    {
        return Dryer::where('status', 'active')
            ->get()
            ->map(function ($dryer) {
                return [
                    'id' => $dryer->id,
                    'name' => $dryer->name,
                    'code' => $dryer->code,
                    'capacity' => $dryer->capacity,
                    'current_load' => $dryer->getCurrentLoad(),
                    'remaining_capacity' => $dryer->getRemainingCapacity(),
                    'temperature_range' => "{$dryer->temperature_min}°C - {$dryer->temperature_max}°C",
                ];
            });
    }

    /**
     * Validate business rules for drying operations
     */
    protected function validateBusinessRules(array $data): bool
    {
        // Validate temperature range (35-45°C per business rules)
        if (isset($data['target_temperature'])) {
            if ($data['target_temperature'] < 35 || $data['target_temperature'] > 45) {
                throw new \Exception("Temperature must be between 35°C and 45°C");
            }
        }

        // Validate moisture content target (< 12%)
        if (isset($data['moisture_content']) && $data['moisture_content'] > 12) {
            throw new \Exception("Moisture content must be less than 12%");
        }

        // Validate drying duration (48-72 hours standard)
        if (isset($data['duration_hours'])) {
            if ($data['duration_hours'] < 48 || $data['duration_hours'] > 96) {
                throw new \Exception("Drying duration should be between 48-96 hours");
            }
        }

        return true;
    }
}