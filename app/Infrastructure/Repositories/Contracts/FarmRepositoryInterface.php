<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories\Contracts;

use App\Domain\Farming\Models\Farm;
use Illuminate\Support\Collection;

interface FarmRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveFarms(): Collection;
    
    public function getFarmsByOwner(int $ownerId): Collection;
    
    public function getFarmWithFullDetails(int $farmId): ?Farm;
    
    public function searchFarms(string $term): Collection;
}