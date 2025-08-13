<?php

namespace App\Domain\Processing\Models;

use App\Domain\Farming\Models\HarvestBatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DryingBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_code',
        'process_date',
        'dryer_id',
        'user_id',
        'stage',
        'target_temperature',
        'actual_temperature',
        'duration_hours',
        'total_wet_weight',
        'total_dry_weight',
        'moisture_content',
        'notes',
        'started_at',
        'drying_completed_at',
        'bagging_completed_at',
    ];

    protected $casts = [
        'process_date' => 'date',
        'target_temperature' => 'decimal:2',
        'actual_temperature' => 'decimal:2',
        'total_wet_weight' => 'decimal:2',
        'total_dry_weight' => 'decimal:2',
        'moisture_content' => 'decimal:2',
        'started_at' => 'datetime',
        'drying_completed_at' => 'datetime',
        'bagging_completed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->batch_code)) {
                $model->batch_code = self::generateBatchCode();
            }
        });
    }

    public static function generateBatchCode(): string
    {
        $date = now()->format('Ymd');
        $latest = self::where('batch_code', 'like', "DB-{$date}-%")
            ->orderBy('batch_code', 'desc')
            ->first();

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest->batch_code);
            $sequence = intval(end($parts)) + 1;
        }

        return "DB-{$date}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dryer(): BelongsTo
    {
        return $this->belongsTo(Dryer::class);
    }

    public function harvestBatches(): BelongsToMany
    {
        return $this->belongsToMany(HarvestBatch::class, 'drying_batch_harvest_batch')
            ->withTimestamps();
    }

    public function driedBags(): HasMany
    {
        return $this->hasMany(DriedBag::class);
    }

    public function calculateWetWeight(): float
    {
        return $this->harvestBatches()->sum('wet_weight');
    }

    public function calculateDryWeight(): float
    {
        return $this->driedBags()->sum('weight');
    }

    public function calculateConversionRatio(): ?float
    {
        $wetWeight = $this->total_wet_weight ?: $this->calculateWetWeight();
        $dryWeight = $this->total_dry_weight ?: $this->calculateDryWeight();

        if ($wetWeight > 0 && $dryWeight > 0) {
            return ($dryWeight / $wetWeight) * 100;
        }

        return null;
    }

    public function startDrying(): bool
    {
        return $this->update([
            'stage' => 'drying',
            'started_at' => now(),
        ]);
    }

    public function completeDrying(): bool
    {
        return $this->update([
            'stage' => 'dried',
            'drying_completed_at' => now(),
            'duration_hours' => $this->started_at ? 
                round($this->started_at->diffInMinutes(now()) / 60, 1) : null,
        ]);
    }

    public function startBagging(): bool
    {
        return $this->update([
            'stage' => 'bagging',
        ]);
    }

    public function completeBagging(): bool
    {
        $result = $this->update([
            'stage' => 'completed',
            'bagging_completed_at' => now(),
            'total_dry_weight' => $this->calculateDryWeight(),
        ]);

        if ($result) {
            foreach ($this->harvestBatches as $batch) {
                $batch->update(['status' => 'processed']);
            }
        }

        return $result;
    }

    public function getDryingDuration(): ?float
    {
        if ($this->started_at && $this->drying_completed_at) {
            return round($this->started_at->diffInMinutes($this->drying_completed_at) / 60, 1);
        }

        return $this->duration_hours;
    }

    public function isInProgress(): bool
    {
        return in_array($this->stage, ['drying', 'dried', 'bagging']);
    }

    public function isCompleted(): bool
    {
        return $this->stage === 'completed';
    }

    public function canAddBags(): bool
    {
        return in_array($this->stage, ['dried', 'bagging']);
    }

    public function getNextBagNumber(): string
    {
        $lastBag = $this->driedBags()
            ->orderBy('bag_number', 'desc')
            ->first();

        if ($lastBag) {
            $matches = [];
            if (preg_match('/^(.+)-(\d{3})$/', $lastBag->bag_number, $matches)) {
                $prefix = $matches[1];
                $sequence = intval($matches[2]) + 1;
                return $prefix . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
            }
        }

        $dateCode = $this->process_date->format('md');
        return "{$this->batch_code}-{$dateCode}-001";
    }
}