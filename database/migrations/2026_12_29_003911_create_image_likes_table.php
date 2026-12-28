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
        Schema::create('image_likes', function (Blueprint $table) {

            $table->foreignId('image_generation_id')
                ->constrained('image_generations')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->primary(['image_generation_id', 'user_id']);

            $table->index('user_id');
        });
    }

    // remove the table if it exists
    public function down(): void
    {
        Schema::dropIfExists('image_likes');
    }
};
