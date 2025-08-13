<?php

namespace App\Domain\Processing\DTOs;

use Carbon\Carbon;

class DeleafingBatchData
{
    public function __construct(
        public ?int $id = null,
        public ?string $batch_number = null,
        public ?Carbon $processed_date = null,
        public ?float $input_weight = 0,
        public ?float $output_weight = 0,
        public ?float $leaf_weight = 0,
        public ?float $waste_weight = 0,
        public ?string $stage = 'created',
        public ?int $user_id = null,
        public ?string $notes = null,
        public ?Carbon $started_at = null,
        public ?Carbon $deleafing_completed_at = null,
        public ?Carbon $baling_completed_at = null,
        public array $dried_bag_ids = [],
        public array $bales = [],
    ) {
        $this->processed_date = $this->processed_date ?? now();
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            batch_number: $data['batch_number'] ?? null,
            processed_date: isset($data['processed_date']) ? Carbon::parse($data['processed_date']) : null,
            input_weight: $data['input_weight'] ?? 0,
            output_weight: $data['output_weight'] ?? 0,
            leaf_weight: $data['leaf_weight'] ?? 0,
            waste_weight: $data['waste_weight'] ?? 0,
            stage: $data['stage'] ?? 'created',
            user_id: $data['user_id'] ?? null,
            notes: $data['notes'] ?? null,
            started_at: isset($data['started_at']) ? Carbon::parse($data['started_at']) : null,
            deleafing_completed_at: isset($data['deleafing_completed_at']) ? Carbon::parse($data['deleafing_completed_at']) : null,
            baling_completed_at: isset($data['baling_completed_at']) ? Carbon::parse($data['baling_completed_at']) : null,
            dried_bag_ids: $data['dried_bag_ids'] ?? [],
            bales: $data['bales'] ?? [],
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'batch_number' => $this->batch_number,
            'processed_date' => $this->processed_date?->format('Y-m-d'),
            'input_weight' => $this->input_weight,
            'output_weight' => $this->output_weight,
            'leaf_weight' => $this->leaf_weight,
            'waste_weight' => $this->waste_weight,
            'stage' => $this->stage,
            'user_id' => $this->user_id,
            'notes' => $this->notes,
            'started_at' => $this->started_at?->toISOString(),
            'deleafing_completed_at' => $this->deleafing_completed_at?->toISOString(),
            'baling_completed_at' => $this->baling_completed_at?->toISOString(),
            'dried_bag_ids' => $this->dried_bag_ids,
            'bales' => $this->bales,
        ], fn($value) => !is_null($value));
    }
}