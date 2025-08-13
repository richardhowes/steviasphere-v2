<?php

namespace App\Domain\Processing\Events;

use App\Domain\Processing\Models\DryingBatch;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DryingBatchCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public DryingBatch $dryingBatch
    ) {}
}