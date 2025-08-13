<?php

namespace App\Domain\Processing\Events;

use App\Domain\Processing\Models\DeleafingBatch;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeleafingBatchCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public DeleafingBatch $deleafingBatch
    ) {}
}