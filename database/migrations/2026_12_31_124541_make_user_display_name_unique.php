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
        // make user display name unique
        Schema::table('users', function (Blueprint $table) {
            $table->string('display_name')->unique()->change();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // revert user display name to non-unique
        Schema::table('users', function (Blueprint $table) {
            $table->string('display_name')->nullable()->change();
        });
    }
};
