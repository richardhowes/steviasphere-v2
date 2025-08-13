<?php

namespace App\Domain\Processing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bale extends Model
{
    use HasFactory;

    protected $fillable = [
        'bale_code',
        'deleafing_batch_id',
        'weight',
        'compression_ratio',
        'qr_code',
        'quality_grade',
        'status',
        'storage_location',
        'baled_date',
        'notes',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'compression_ratio' => 'decimal:2',
        'baled_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->bale_code)) {
                $model->bale_code = self::generateBaleCode();
            }
            if (empty($model->qr_code)) {
                $model->qr_code = self::generateQrCode($model->bale_code);
            }
        });
    }

    public static function generateBaleCode(): string
    {
        $date = now()->format('Ymd');
        $latest = self::where('bale_code', 'like', "BALE-{$date}-%")
            ->orderBy('bale_code', 'desc')
            ->first();

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest->bale_code);
            $sequence = intval(end($parts)) + 1;
        }

        return "BALE-{$date}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public static function generateQrCode(string $baleCode): string
    {
        return 'BALE-QR-' . $baleCode . '-' . strtoupper(uniqid());
    }

    public function deleafingBatch(): BelongsTo
    {
        return $this->belongsTo(DeleafingBatch::class);
    }

    public function isStandardWeight(): bool
    {
        $standardWeights = [100, 150, 200];
        return in_array(round($this->weight), $standardWeights);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'stored';
    }

    public function allocate(): bool
    {
        return $this->update(['status' => 'allocated']);
    }

    public function ship(): bool
    {
        return $this->update(['status' => 'shipped']);
    }

    public function markAsDamaged(?string $notes = null): bool
    {
        $data = ['status' => 'damaged'];
        if ($notes) {
            $data['notes'] = $this->notes . "\nDamage: " . $notes;
        }
        return $this->update($data);
    }

    public function reject(string $reason): bool
    {
        return $this->update([
            'status' => 'rejected',
            'quality_grade' => 'reject',
            'notes' => $this->notes . "\nRejection reason: " . $reason,
        ]);
    }

    public function getStorageDuration(): int
    {
        return $this->baled_date->diffInDays(now());
    }

    public function isExpiringSoon(int $maxStorageDays = 365): bool
    {
        return $this->getStorageDuration() > ($maxStorageDays - 30);
    }

    public function isExpired(int $maxStorageDays = 365): bool
    {
        return $this->getStorageDuration() > $maxStorageDays;
    }

    public function getUncompressedVolume(): float
    {
        return $this->weight * $this->compression_ratio;
    }

    public function getTraceabilityData(): array
    {
        $data = [
            'bale_code' => $this->bale_code,
            'weight' => $this->weight,
            'quality_grade' => $this->quality_grade,
            'baled_date' => $this->baled_date->format('Y-m-d'),
            'storage_location' => $this->storage_location,
        ];

        if ($this->deleafingBatch) {
            $data['deleafing_batch'] = $this->deleafingBatch->batch_number;
            $data['processed_date'] = $this->deleafingBatch->processed_date->format('Y-m-d');

            $traceability = [];
            foreach ($this->deleafingBatch->driedBags as $bag) {
                if (!$bag->is_mixed_origin && $bag->harvestBatch) {
                    $harvest = $bag->harvestBatch;
                    $field = $harvest->field;
                    $farm = $field ? $field->farm : null;

                    $key = $farm ? $farm->code : 'unknown';
                    if (!isset($traceability[$key])) {
                        $traceability[$key] = [
                            'farm' => $farm ? $farm->name : 'Unknown',
                            'fields' => [],
                            'harvest_dates' => [],
                        ];
                    }

                    if ($field) {
                        $traceability[$key]['fields'][] = $field->code;
                    }
                    $traceability[$key]['harvest_dates'][] = $harvest->harvest_date->format('Y-m-d');
                }
            }

            foreach ($traceability as &$trace) {
                $trace['fields'] = array_unique($trace['fields']);
                $trace['harvest_dates'] = array_unique($trace['harvest_dates']);
            }

            $data['origin'] = $traceability;
        }

        return $data;
    }
}