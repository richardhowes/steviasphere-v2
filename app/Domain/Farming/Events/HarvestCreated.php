<?php

declare(strict_types=1);

namespace App\Domain\Farming\Events;

use App\Domain\Farming\Models\HarvestBatch;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HarvestCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public HarvestBatch $harvest
    ) {}
}