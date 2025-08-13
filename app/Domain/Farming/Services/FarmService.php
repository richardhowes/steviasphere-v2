<?php

declare(strict_types=1);

namespace App\Domain\Farming\Services;

use App\Domain\Farming\DTOs\FarmData;
use App\Domain\Farming\Events\FarmCreated;
use App\Domain\Farming\Events\HarvestCreated;
use App\Domain\Farming\Models\Farm;
use App\Domain\Farming\Models\HarvestBatch;
use App\Domain\Shared\Services\BaseService;
use App\Infrastructure\Repositories\Contracts\FarmRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;

class FarmService extends BaseService
{
    public function __construct(
        private FarmRepositoryInterface $farmRepository
    ) {}

    /**
     * Get all farms with statistics for dashboard
     */
    public function getFarmsWithStats(array $filters = []): array
    {
        $query = $this->farmRepository->with(['owner', 'fields']);

        if (isset($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $farms = $query->withCount('fields')
            ->withCount('harvests')
            ->paginate(15);

        return $this->formatForInertia($farms);
    }

    /**
     * Get a single farm with detailed information
     */
    public function getFarmDetails(int $farmId): array
    {
        $farm = $this->farmRepository
            ->with(['owner', 'fields', 'harvests'])
            ->findOrFail($farmId);

        $stats = [
            'total_fields' => $farm->fields->count(),
            'active_fields' => $farm->fields->where('status', 'active')->count(),
            'total_production' => $farm->harvests->sum('quantity'),
            'average_moisture' => $farm->harvests->avg('moisture_content'),
            'recent_harvests' => $farm->harvests()->latest()->limit(5)->get(),
        ];

        return [
            'farm' => $farm->toArray(),
            'stats' => $stats,
        ];
    }

    /**
     * Create a new farm
     */
    public function createFarm(array $data): Farm
    {
        $this->validateBusinessRules($data);

        return $this->transaction(function () use ($data) {
            $farm = $this->farmRepository->create($data);
            
            Event::dispatch(new FarmCreated($farm));
            
            $this->logActivity('farm_created', [
                'farm_id' => $farm->id,
                'farm_name' => $farm->name,
            ]);

            return $farm;
        });
    }

    /**
     * Update farm information
     */
    public function updateFarm(int $farmId, array $data): bool
    {
        $this->validateBusinessRules($data);

        return $this->transaction(function () use ($farmId, $data) {
            $result = $this->farmRepository->update($farmId, $data);
            
            $this->logActivity('farm_updated', [
                'farm_id' => $farmId,
                'changes' => array_keys($data),
            ]);

            return $result;
        });
    }

    /**
     * Record a new harvest
     */
    public function recordHarvest(array $data): HarvestBatch
    {
        return $this->transaction(function () use ($data) {
            $harvest = HarvestBatch::create($data);
            
            Event::dispatch(new HarvestCreated($harvest));
            
            $this->logActivity('harvest_recorded', [
                'batch_number' => $harvest->batch_number,
                'farm_id' => $harvest->farm_id,
                'quantity' => $harvest->quantity,
            ]);

            return $harvest;
        });
    }

    /**
     * Get harvest history for a farm
     */
    public function getHarvestHistory(int $farmId, array $filters = []): array
    {
        $query = HarvestBatch::where('farm_id', $farmId)
            ->with(['field', 'harvestedBy', 'receivedBy']);

        if (isset($filters['date_from'])) {
            $query->whereDate('harvest_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('harvest_date', '<=', $filters['date_to']);
        }

        $harvests = $query->latest('harvest_date')->paginate(20);

        return $this->formatForInertia($harvests);
    }

    /**
     * Calculate farm productivity metrics
     */
    public function calculateProductivityMetrics(int $farmId, string $period = 'month'): array
    {
        $farm = $this->farmRepository->findOrFail($farmId);
        
        $startDate = match($period) {
            'week' => now()->subWeek(),
            'month' => now()->subMonth(),
            'quarter' => now()->subQuarter(),
            'year' => now()->subYear(),
            default => now()->subMonth(),
        };

        $harvests = HarvestBatch::where('farm_id', $farmId)
            ->where('harvest_date', '>=', $startDate)
            ->get();

        return [
            'total_quantity' => $harvests->sum('quantity'),
            'average_moisture' => round($harvests->avg('moisture_content'), 2),
            'harvest_count' => $harvests->count(),
            'quality_distribution' => $harvests->groupBy('quality_grade')->map->count(),
            'yield_per_hectare' => $farm->cultivable_area > 0 
                ? round($harvests->sum('quantity') / $farm->cultivable_area, 2)
                : 0,
        ];
    }

    /**
     * Validate business rules for farm operations
     */
    protected function validateBusinessRules(array $data): bool
    {
        // Check if farm code is unique
        if (isset($data['code'])) {
            $exists = $this->farmRepository->where('code', $data['code'])->exists();
            if ($exists) {
                throw new \InvalidArgumentException('Farm code already exists');
            }
        }

        // Validate area constraints
        if (isset($data['cultivable_area']) && isset($data['total_area'])) {
            if ($data['cultivable_area'] > $data['total_area']) {
                throw new \InvalidArgumentException('Cultivable area cannot exceed total area');
            }
        }

        return true;
    }
}