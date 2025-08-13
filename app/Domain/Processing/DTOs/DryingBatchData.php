<?php

namespace App\Domain\Processing\DTOs;

use Carbon\Carbon;

class DryingBatchData
{
    public function __construct(
        public ?int $id = null,
        public ?string $batch_code = null,
        public ?Carbon $process_date = null,
        public ?int $dryer_id = null,
        public ?int $user_id = null,
        public ?string $stage = 'created',
        public ?float $target_temperature = null,
        public ?float $actual_temperature = null,
        public ?int $duration_hours = null,
        public ?float $total_wet_weight = 0,
        public ?float $total_dry_weight = 0,
        public ?float $moisture_content = null,
        public ?string $notes = null,
        public ?Carbon $started_at = null,
        public ?Carbon $drying_completed_at = null,
        public ?Carbon $bagging_completed_at = null,
        public array $harvest_batch_ids = [],
        public array $dried_bags = [],
    ) {
        $this->process_date = $this->process_date ?? now();
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            batch_code: $data['batch_code'] ?? null,
            process_date: isset($data['process_date']) ? Carbon::parse($data['process_date']) : null,
            dryer_id: $data['dryer_id'] ?? null,
            user_id: $data['user_id'] ?? null,
            stage: $data['stage'] ?? 'created',
            target_temperature: $data['target_temperature'] ?? null,
            actual_temperature: $data['actual_temperature'] ?? null,
            duration_hours: $data['duration_hours'] ?? null,
            total_wet_weight: $data['total_wet_weight'] ?? 0,
            total_dry_weight: $data['total_dry_weight'] ?? 0,
            moisture_content: $data['moisture_content'] ?? null,
            notes: $data['notes'] ?? null,
            started_at: isset($data['started_at']) ? Carbon::parse($data['started_at']) : null,
            drying_completed_at: isset($data['drying_completed_at']) ? Carbon::parse($data['drying_completed_at']) : null,
            bagging_completed_at: isset($data['bagging_completed_at']) ? Carbon::parse($data['bagging_completed_at']) : null,
            harvest_batch_ids: $data['harvest_batch_ids'] ?? [],
            dried_bags: $data['dried_bags'] ?? [],
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'batch_code' => $this->batch_code,
            'process_date' => $this->process_date?->format('Y-m-d'),
            'dryer_id' => $this->dryer_id,
            'user_id' => $this->user_id,
            'stage' => $this->stage,
            'target_temperature' => $this->target_temperature,
            'actual_temperature' => $this->actual_temperature,
            'duration_hours' => $this->duration_hours,
            'total_wet_weight' => $this->total_wet_weight,
            'total_dry_weight' => $this->total_dry_weight,
            'moisture_content' => $this->moisture_content,
            'notes' => $this->notes,
            'started_at' => $this->started_at?->toISOString(),
            'drying_completed_at' => $this->drying_completed_at?->toISOString(),
            'bagging_completed_at' => $this->bagging_completed_at?->toISOString(),
            'harvest_batch_ids' => $this->harvest_batch_ids,
            'dried_bags' => $this->dried_bags,
        ], fn($value) => !is_null($value));
    }
}