<?php

namespace App\Domain\Processing\Events;

use App\Domain\Processing\Models\DeleafingBatch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BalesCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public DeleafingBatch $deleafingBatch,
        public Collection $bales
    ) {}
}