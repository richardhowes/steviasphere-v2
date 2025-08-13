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
        Schema::create('drying_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code')->unique();
            $table->date('process_date');
            $table->foreignId('dryer_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('stage', ['created', 'drying', 'dried', 'bagging', 'completed'])->default('created');
            $table->decimal('target_temperature', 5, 2)->nullable();
            $table->decimal('actual_temperature', 5, 2)->nullable();
            $table->integer('duration_hours')->nullable();
            $table->decimal('total_wet_weight', 10, 2)->default(0);
            $table->decimal('total_dry_weight', 10, 2)->default(0);
            $table->decimal('moisture_content', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('drying_completed_at')->nullable();
            $table->timestamp('bagging_completed_at')->nullable();
            $table->timestamps();
            
            $table->index('batch_code');
            $table->index('process_date');
            $table->index('stage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drying_batches');
    }
};
