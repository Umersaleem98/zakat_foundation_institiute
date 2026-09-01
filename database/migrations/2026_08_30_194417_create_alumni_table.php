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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();

            // Personal information
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('image')->nullable();

            // Education information
            $table->string('program')->nullable();
            $table->string('department')->nullable();
            $table->year('graduation_year')->nullable();

            // Professional information
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('location')->nullable();

            // Alumni story
            $table->string('story_title');
            $table->text('short_description');
            $table->longText('story');
            $table->text('quote')->nullable();

            // Social media links
            $table->string('linkedin_url', 500)->nullable();
            $table->string('facebook_url', 500)->nullable();
            $table->string('instagram_url', 500)->nullable();
            $table->string('website_url', 500)->nullable();

            // Display settings
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
