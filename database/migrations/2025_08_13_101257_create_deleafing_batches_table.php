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
        Schema::create('deleafing_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->unique();
            $table->date('processed_date');
            $table->decimal('input_weight', 10, 2)->default(0); // Total weight of dried bags
            $table->decimal('output_weight', 10, 2)->default(0); // Weight after deleafing
            $table->decimal('leaf_weight', 10, 2)->default(0); // Weight of removed leaves
            $table->decimal('waste_weight', 10, 2)->default(0); // Weight of waste
            $table->enum('stage', ['created', 'preparation', 'feeding', 'deleafing', 'sieving', 'baling', 'completed'])
                ->default('created');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('deleafing_completed_at')->nullable();
            $table->timestamp('baling_completed_at')->nullable();
            $table->timestamps();
            
            $table->index('batch_number');
            $table->index('processed_date');
            $table->index('stage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deleafing_batches');
    }
};
