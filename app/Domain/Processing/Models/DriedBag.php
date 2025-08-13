<?php

namespace App\Domain\Processing\Models;

use App\Domain\Farming\Models\HarvestBatch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DriedBag extends Model
{
    use HasFactory;

    protected $fillable = [
        'bag_number',
        'drying_batch_id',
        'harvest_batch_id',
        'weight',
        'moisture_content',
        'qr_code',
        'status',
        'storage_location',
        'bagged_date',
        'notes',
        'is_mixed_origin',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'moisture_content' => 'decimal:2',
        'bagged_date' => 'date',
        'is_mixed_origin' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->qr_code)) {
                $model->qr_code = self::generateQrCode($model->bag_number);
            }
        });
    }

    public static function generateQrCode(string $bagNumber): string
    {
        return 'BAG-' . $bagNumber . '-' . strtoupper(uniqid());
    }

    public function dryingBatch(): BelongsTo
    {
        return $this->belongsTo(DryingBatch::class);
    }

    public function harvestBatch(): BelongsTo
    {
        return $this->belongsTo(HarvestBatch::class);
    }

    public function deleafingBatches(): BelongsToMany
    {
        return $this->belongsToMany(DeleafingBatch::class, 'deleafing_batch_dried_bag')
            ->withTimestamps();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'stored';
    }

    public function markAsProcessing(): bool
    {
        return $this->update(['status' => 'processing']);
    }

    public function markAsDeleafed(): bool
    {
        return $this->update(['status' => 'deleafed']);
    }

    public function markAsDamaged(?string $notes = null): bool
    {
        $data = ['status' => 'damaged'];
        if ($notes) {
            $data['notes'] = $this->notes . "\nDamage: " . $notes;
        }
        return $this->update($data);
    }

    public function getStorageDuration(): int
    {
        return $this->bagged_date->diffInDays(now());
    }

    public function isExpiringSoon(int $maxStorageDays = 180): bool
    {
        return $this->getStorageDuration() > ($maxStorageDays - 30);
    }

    public function isExpired(int $maxStorageDays = 180): bool
    {
        return $this->getStorageDuration() > $maxStorageDays;
    }

    public function getTraceabilityData(): array
    {
        $data = [
            'bag_number' => $this->bag_number,
            'weight' => $this->weight,
            'bagged_date' => $this->bagged_date->format('Y-m-d'),
            'moisture_content' => $this->moisture_content,
            'storage_location' => $this->storage_location,
        ];

        if ($this->dryingBatch) {
            $data['drying_batch'] = $this->dryingBatch->batch_code;
            $data['drying_date'] = $this->dryingBatch->process_date->format('Y-m-d');
        }

        if (!$this->is_mixed_origin && $this->harvestBatch) {
            $data['harvest_batch'] = $this->harvestBatch->batch_code;
            $data['harvest_date'] = $this->harvestBatch->harvest_date->format('Y-m-d');
            
            if ($this->harvestBatch->field) {
                $data['field'] = $this->harvestBatch->field->code;
                $data['farm'] = $this->harvestBatch->field->farm->name;
            }
        }

        return $data;
    }
}