<?php

declare(strict_types=1);

namespace App\Domain\Farming\Models;

use App\Domain\Processing\Models\DryingBatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HarvestBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_code',
        'field_id',
        'harvest_date',
        'row_start',
        'row_end',
        'wet_weight',
        'received_weight',
        'delivery_date',
        'status',
        'notes',
        'is_dried',
    ];

    protected $casts = [
        'harvest_date' => 'date',
        'delivery_date' => 'date',
        'wet_weight' => 'decimal:2',
        'received_weight' => 'decimal:2',
        'is_dried' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($batch) {
            if (empty($batch->batch_code)) {
                $batch->batch_code = self::generateBatchCode();
            }
        });
    }

    // Farm is accessed through field relationship

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function dryingBatches(): BelongsToMany
    {
        return $this->belongsToMany(DryingBatch::class, 'drying_batch_harvest_batch')
            ->withTimestamps();
    }

    public function markAsDried(): bool
    {
        return $this->update(['is_dried' => true]);
    }

    public static function generateBatchCode(): string
    {
        $date = now()->format('Ymd');
        $sequence = str_pad((string) (self::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
        return "HB-{$date}-{$sequence}";
    }


    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }
}