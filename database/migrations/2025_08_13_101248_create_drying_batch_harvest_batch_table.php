<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('drying_batch_harvest_batch', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drying_batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('harvest_batch_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['drying_batch_id', 'harvest_batch_id'], 'drying_harvest_unique');
            $table->index('drying_batch_id');
            $table->index('harvest_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drying_batch_harvest_batch');
    }
};
