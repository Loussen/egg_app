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
        Schema::create('user_eggs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('egg_id')->constrained()->onDelete('cascade');
            $table->integer('current_clicks')->default(0); // Current clicks on this egg
            $table->boolean('is_unlocked')->default(false); // Whether user has unlocked this egg
            $table->boolean('is_broken')->default(false); // Whether egg has been broken
            $table->timestamp('broken_at')->nullable(); // When egg was broken
            $table->timestamps();
            
            $table->unique(['user_id', 'egg_id']); // User can have only one instance of each egg type
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_eggs');
    }
};
