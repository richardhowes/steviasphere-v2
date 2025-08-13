<?php

declare(strict_types=1);

namespace App\Domain\Farming\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Farm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'owner_id',
        'location',
        'latitude',
        'longitude',
        'total_area',
        'cultivable_area',
        'status',
        'established_date',
        'contact_person',
        'contact_phone',
        'contact_email',
        'notes',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'total_area' => 'float',
        'cultivable_area' => 'float',
        'established_date' => 'date',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }

    public function harvests(): HasManyThrough
    {
        return $this->hasManyThrough(HarvestBatch::class, Field::class);
    }

    public function getActiveFieldsAttribute(): int
    {
        return $this->fields()->where('status', 'active')->count();
    }

    public function getTotalProductionAttribute(): float
    {
        return $this->harvests()->sum('wet_weight');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeWithStats($query)
    {
        return $query->withCount(['fields', 'harvests'])
            ->withSum('harvests', 'wet_weight');
    }
}