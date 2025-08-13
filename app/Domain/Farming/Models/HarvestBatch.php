<?php

declare(strict_types=1);

namespace App\Domain\Farming\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HarvestBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_number',
        'farm_id',
        'field_id',
        'harvest_date',
        'quantity',
        'moisture_content',
        'temperature',
        'quality_grade',
        'harvested_by',
        'received_by',
        'status',
        'notes',
        'qr_code',
    ];

    protected $casts = [
        'harvest_date' => 'datetime',
        'quantity' => 'float',
        'moisture_content' => 'float',
        'temperature' => 'float',
    ];

    protected static function booted()
    {
        static::creating(function ($batch) {
            if (empty($batch->batch_number)) {
                $batch->batch_number = self::generateBatchNumber();
            }
            if (empty($batch->qr_code)) {
                $batch->qr_code = self::generateQRCode($batch->batch_number);
            }
        });
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function harvestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'harvested_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public static function generateBatchNumber(): string
    {
        $date = now()->format('Ymd');
        $sequence = str_pad((string) (self::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
        return "HB-{$date}-{$sequence}";
    }

    public static function generateQRCode(string $batchNumber): string
    {
        return "QR-{$batchNumber}-" . strtoupper(substr(md5($batchNumber), 0, 8));
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }
}