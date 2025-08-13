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
            $table->string('batch_number')->unique();
            $table->foreignId('farm_id')->constrained()->onDelete('restrict');
            $table->foreignId('field_id')->constrained()->onDelete('restrict');
            $table->dateTime('harvest_date');
            $table->decimal('quantity', 10, 2)->comment('Quantity in kg');
            $table->decimal('moisture_content', 5, 2)->nullable()->comment('Moisture percentage');
            $table->decimal('temperature', 5, 2)->nullable()->comment('Temperature in Celsius');
            $table->enum('quality_grade', ['A', 'B', 'C', 'Rejected'])->nullable();
            $table->foreignId('harvested_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', [
                'pending',
                'in_transit', 
                'delivered',
                'processing',
                'processed',
                'rejected'
            ])->default('pending');
            $table->text('notes')->nullable();
            $table->string('qr_code')->unique()->nullable();
            $table->json('metadata')->nullable()->comment('Additional harvest data');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('batch_number');
            $table->index('farm_id');
            $table->index('field_id');
            $table->index('harvest_date');
            $table->index('status');
            $table->index('quality_grade');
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