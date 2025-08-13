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
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->decimal('area', 10, 2)->comment('Area in hectares');
            $table->date('planting_date')->nullable();
            $table->date('expected_harvest_date')->nullable();
            $table->string('soil_type')->nullable();
            $table->enum('irrigation_type', ['drip', 'sprinkler', 'flood', 'rainfed', 'mixed'])->nullable();
            $table->integer('plant_count')->default(0);
            $table->decimal('plant_spacing', 5, 2)->nullable()->comment('Spacing in meters');
            $table->decimal('row_spacing', 5, 2)->nullable()->comment('Spacing in meters');
            $table->enum('status', ['active', 'dormant', 'harvesting', 'replanting'])->default('active');
            $table->text('notes')->nullable();
            $table->json('boundaries')->nullable()->comment('GeoJSON coordinates for field boundaries');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('farm_id');
            $table->index('status');
            $table->index('planting_date');
            $table->index('expected_harvest_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};