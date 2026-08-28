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
        Schema::create('teams', function (Blueprint $table) {
             $table->id();

            // Basic information
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', [
                'management',
                'faculty',
            ])->index();

            // Professional information
            $table->string('designation');
            $table->string('department')->nullable();
            $table->string('qualification')->nullable();
            $table->string('specialization')->nullable();
            $table->unsignedSmallInteger('experience')
                ->nullable()
                ->comment('Experience in years');

            // Contact information
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();

            // Profile information
            $table->text('bio')->nullable();
            $table->string('image')->nullable();

            // Social links
            $table->string('linkedin_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('website_url')->nullable();

            // Display settings
            $table->unsignedInteger('display_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
