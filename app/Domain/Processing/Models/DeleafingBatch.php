<?php

namespace App\Domain\Processing\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeleafingBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_number',
        'processed_date',
        'input_weight',
        'output_weight',
        'leaf_weight',
        'waste_weight',
        'stage',
        'user_id',
        'notes',
        'started_at',
        'deleafing_completed_at',
        'baling_completed_at',
    ];

    protected $casts = [
        'processed_date' => 'date',
        'input_weight' => 'decimal:2',
        'output_weight' => 'decimal:2',
        'leaf_weight' => 'decimal:2',
        'waste_weight' => 'decimal:2',
        'started_at' => 'datetime',
        'deleafing_completed_at' => 'datetime',
        'baling_completed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->batch_number)) {
                $model->batch_number = self::generateBatchNumber();
            }
        });
    }

    public static function generateBatchNumber(): string
    {
        $date = now()->format('Ymd');
        $latest = self::where('batch_number', 'like', "DLB-{$date}-%")
            ->orderBy('batch_number', 'desc')
            ->first();

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest->batch_number);
            $sequence = intval(end($parts)) + 1;
        }

        return "DLB-{$date}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driedBags(): BelongsToMany
    {
        return $this->belongsToMany(DriedBag::class, 'deleafing_batch_dried_bag')
            ->withTimestamps();
    }

    public function bales(): HasMany
    {
        return $this->hasMany(Bale::class);
    }

    public function calculateInputWeight(): float
    {
        return $this->driedBags()->sum('weight');
    }

    public function calculateOutputWeight(): float
    {
        return $this->bales()->sum('weight');
    }

    public function calculateYieldRatio(): ?float
    {
        if ($this->input_weight > 0 && $this->output_weight > 0) {
            return ($this->output_weight / $this->input_weight) * 100;
        }

        return null;
    }

    public function calculateLeafPercentage(): ?float
    {
        if ($this->input_weight > 0 && $this->leaf_weight > 0) {
            return ($this->leaf_weight / $this->input_weight) * 100;
        }

        return null;
    }

    public function startPreparation(): bool
    {
        return $this->update([
            'stage' => 'preparation',
            'started_at' => now(),
        ]);
    }

    public function startFeeding(): bool
    {
        return $this->update([
            'stage' => 'feeding',
        ]);
    }

    public function startDeleafing(): bool
    {
        foreach ($this->driedBags as $bag) {
            $bag->markAsProcessing();
        }

        return $this->update([
            'stage' => 'deleafing',
            'input_weight' => $this->calculateInputWeight(),
        ]);
    }

    public function completeDeleafing(): bool
    {
        return $this->update([
            'stage' => 'sieving',
            'deleafing_completed_at' => now(),
        ]);
    }

    public function startBaling(): bool
    {
        return $this->update([
            'stage' => 'baling',
        ]);
    }

    public function completeBaling(): bool
    {
        foreach ($this->driedBags as $bag) {
            $bag->markAsDeleafed();
        }

        return $this->update([
            'stage' => 'completed',
            'baling_completed_at' => now(),
            'output_weight' => $this->calculateOutputWeight(),
            'waste_weight' => max(0, $this->input_weight - $this->output_weight - $this->leaf_weight),
        ]);
    }

    public function getDeleafingDuration(): ?float
    {
        if ($this->started_at && $this->deleafing_completed_at) {
            return round($this->started_at->diffInMinutes($this->deleafing_completed_at) / 60, 1);
        }

        return null;
    }

    public function getBalingDuration(): ?float
    {
        if ($this->deleafing_completed_at && $this->baling_completed_at) {
            return round($this->deleafing_completed_at->diffInMinutes($this->baling_completed_at) / 60, 1);
        }

        return null;
    }

    public function getTotalDuration(): ?float
    {
        if ($this->started_at && $this->baling_completed_at) {
            return round($this->started_at->diffInMinutes($this->baling_completed_at) / 60, 1);
        }

        return null;
    }

    public function isInProgress(): bool
    {
        return !in_array($this->stage, ['created', 'completed']);
    }

    public function isCompleted(): bool
    {
        return $this->stage === 'completed';
    }

    public function canAddBags(): bool
    {
        return in_array($this->stage, ['created', 'preparation']);
    }

    public function canCreateBales(): bool
    {
        return in_array($this->stage, ['sieving', 'baling']);
    }
}