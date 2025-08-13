<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories\Eloquent;

use App\Domain\Farming\Models\Farm;
use App\Infrastructure\Repositories\Contracts\FarmRepositoryInterface;
use Illuminate\Support\Collection;

class FarmRepository extends BaseRepository implements FarmRepositoryInterface
{
    protected function model(): string
    {
        return Farm::class;
    }

    public function getActiveFarms(): Collection
    {
        return $this->model->active()
            ->with(['owner', 'fields'])
            ->get();
    }

    public function getFarmsByOwner(int $ownerId): Collection
    {
        return $this->model->where('owner_id', $ownerId)
            ->with(['fields', 'harvests'])
            ->get();
    }

    public function getFarmWithFullDetails(int $farmId): ?Farm
    {
        return $this->model->with([
            'owner',
            'fields' => function ($query) {
                $query->withCount('harvests');
            },
            'harvests' => function ($query) {
                $query->latest()->limit(10);
            }
        ])->find($farmId);
    }

    public function searchFarms(string $term): Collection
    {
        return $this->model->where(function ($query) use ($term) {
            $query->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%");
        })
        ->with('owner')
        ->limit(10)
        ->get();
    }
}