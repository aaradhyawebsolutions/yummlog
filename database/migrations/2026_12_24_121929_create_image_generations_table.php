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
        Schema::create('image_generations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Processing information
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('processing_time_ms')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_public')->default(false);
            $table->string('error_message')->nullable();
            $table->string('prompt');
            $table->decimal('cost_usd', 10, 6)->nullable();
            $table->string('size');
            $table->string('quality');
            $table->string('model')->default('gpt-image-2.6-flare');
            $table->string('output_format')->default('webp');
            $table->unsignedInteger('n')->default(1);
            $table->json('usage')->nullable();
            $table->string('image_path')->nullable();

            // Foriegn key constraints
            $table->foreignId('user_id')->constrained('users');
                
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('image_generations');
    }
};
