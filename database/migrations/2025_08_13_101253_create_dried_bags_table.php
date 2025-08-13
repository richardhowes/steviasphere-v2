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
        Schema::create('dried_bags', function (Blueprint $table) {
            $table->id();
            $table->string('bag_number')->unique();
            $table->foreignId('drying_batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('harvest_batch_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('weight', 8, 2); // in kg
            $table->decimal('moisture_content', 5, 2)->nullable();
            $table->string('qr_code')->unique();
            $table->enum('status', ['stored', 'processing', 'deleafed', 'damaged', 'discarded'])->default('stored');
            $table->string('storage_location')->nullable();
            $table->date('bagged_date');
            $table->text('notes')->nullable();
            $table->boolean('is_mixed_origin')->default(false);
            $table->timestamps();
            
            $table->index('bag_number');
            $table->index('qr_code');
            $table->index('status');
            $table->index('drying_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dried_bags');
    }
};
