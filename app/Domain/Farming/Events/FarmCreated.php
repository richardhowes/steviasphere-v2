<?php

declare(strict_types=1);

namespace App\Domain\Farming\Events;

use App\Domain\Farming\Models\Farm;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FarmCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Farm $farm
    ) {}
}