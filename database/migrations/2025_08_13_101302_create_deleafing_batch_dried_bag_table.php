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
        Schema::create('deleafing_batch_dried_bag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deleafing_batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('dried_bag_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['deleafing_batch_id', 'dried_bag_id'], 'deleafing_bag_unique');
            $table->index('deleafing_batch_id');
            $table->index('dried_bag_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deleafing_batch_dried_bag');
    }
};
