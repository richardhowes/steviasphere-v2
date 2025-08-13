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
        Schema::create('bales', function (Blueprint $table) {
            $table->id();
            $table->string('bale_code')->unique();
            $table->foreignId('deleafing_batch_id')->constrained()->onDelete('cascade');
            $table->decimal('weight', 8, 2); // Standard weights: 100, 150, 200kg
            $table->decimal('compression_ratio', 5, 2)->default(3.0);
            $table->string('qr_code')->unique();
            $table->enum('quality_grade', ['premium', 'standard', 'industrial', 'reject'])->default('standard');
            $table->enum('status', ['stored', 'allocated', 'shipped', 'damaged', 'rejected'])->default('stored');
            $table->string('storage_location')->nullable();
            $table->date('baled_date');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('bale_code');
            $table->index('qr_code');
            $table->index('quality_grade');
            $table->index('status');
            $table->index('deleafing_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bales');
    }
};
