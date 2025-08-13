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
        Schema::create('dryers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->decimal('capacity', 10, 2); // in kg
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->string('location')->nullable();
            $table->decimal('temperature_min', 5, 2)->default(35); // °C
            $table->decimal('temperature_max', 5, 2)->default(45); // °C
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dryers');
    }
};
