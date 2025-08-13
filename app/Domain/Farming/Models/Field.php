<?php

declare(strict_types=1);

namespace App\Domain\Farming\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Field extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id',
        'name',
        'code',
        'area',
        'planting_date',
        'expected_harvest_date',
        'soil_type',
        'irrigation_type',
        'plant_count',
        'plant_spacing',
        'row_spacing',
        'status',
        'notes',
    ];

    protected $casts = [
        'area' => 'float',
        'planting_date' => 'date',
        'expected_harvest_date' => 'date',
        'plant_count' => 'integer',
        'plant_spacing' => 'float',
        'row_spacing' => 'float',
    ];

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(HarvestBatch::class);
    }

    public function getPlantDensityAttribute(): float
    {
        if ($this->area == 0) {
            return 0;
        }
        return round($this->plant_count / $this->area, 2);
    }

    public function getAgeInDaysAttribute(): int
    {
        return $this->planting_date ? now()->diffInDays($this->planting_date) : 0;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeReadyForHarvest($query)
    {
        return $query->where('expected_harvest_date', '<=', now())
            ->where('status', 'active');
    }
}