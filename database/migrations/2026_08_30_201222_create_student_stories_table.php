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
        Schema::create('student_stories', function (Blueprint $table) {
            $table->id();

            // Student information
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->nullable();

            // Academic information
            $table->string('program')->nullable();
            $table->string('department')->nullable();
            $table->year('graduation_year')->nullable();

            // Professional information
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('location')->nullable();

            // Story information
            $table->string('story_title');
            $table->text('short_description');
            $table->longText('story');
            $table->text('quote')->nullable();

            // Story media
            $table->enum('media_type', ['image', 'video'])
                ->default('image');

            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->string('video_url', 1000)->nullable();

            // Social and professional links
            $table->string('social_post_url', 1000)->nullable();
            $table->string('professional_url', 1000)->nullable();

            // Publishing settings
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
        Schema::dropIfExists('student_stories');
    }
};
