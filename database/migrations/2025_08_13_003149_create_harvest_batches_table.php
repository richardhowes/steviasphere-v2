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
        Schema::create('harvest_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code')->unique();
            // Remove farm_id as it's accessible through field relationship
            $table->foreignId('field_id')->constrained()->onDelete('restrict');
            $table->date('harvest_date');
            $table->integer('row_start')->nullable();
            $table->integer('row_end')->nullable();
            $table->decimal('wet_weight', 10, 2)->comment('Wet weight in kg');
            $table->decimal('received_weight', 10, 2)->nullable()->comment('Weight when received at processing');
            $table->date('delivery_date')->nullable();
            $table->enum('status', [
                'scheduled',
                'in_progress',
                'completed',
                'delivered',
                'processing',
                'processed'
            ])->default('scheduled');
            $table->text('notes')->nullable();
            $table->boolean('is_dried')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('batch_code');
            $table->index('field_id');
            $table->index('harvest_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_batches');
    }
};