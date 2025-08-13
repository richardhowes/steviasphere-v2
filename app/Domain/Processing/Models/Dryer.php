<?php

namespace App\Domain\Processing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dryer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'capacity',
        'status',
        'location',
        'temperature_min',
        'temperature_max',
        'notes',
    ];

    protected $casts = [
        'capacity' => 'decimal:2',
        'temperature_min' => 'decimal:2',
        'temperature_max' => 'decimal:2',
    ];

    public function dryingBatches(): HasMany
    {
        return $this->hasMany(DryingBatch::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active';
    }

    public function getCurrentLoad(): float
    {
        return $this->dryingBatches()
            ->where('stage', 'drying')
            ->sum('total_wet_weight');
    }

    public function getRemainingCapacity(): float
    {
        return max(0, $this->capacity - $this->getCurrentLoad());
    }

    public function canAccommodateWeight(float $weight): bool
    {
        return $this->isAvailable() && $this->getRemainingCapacity() >= $weight;
    }
}