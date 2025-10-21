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
        Schema::create('eggs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Egg name (e.g., "Basic Egg", "Golden Egg")
            $table->text('description')->nullable();
            $table->string('image_url')->nullable(); // Path to egg image
            $table->integer('required_clicks'); // How many clicks needed to break
            $table->integer('coin_reward'); // Coins given when egg is broken
            $table->boolean('is_premium')->default(false); // Whether egg requires ad to unlock
            $table->integer('unlock_order')->default(1); // Order of unlocking eggs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eggs');
    }
};
