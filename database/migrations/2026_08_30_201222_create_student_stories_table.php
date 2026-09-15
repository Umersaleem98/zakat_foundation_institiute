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

            /*
            |--------------------------------------------------------------------------
            | Student Information
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('slug')
                ->unique();

            $table->string('email')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Academic Information
            |--------------------------------------------------------------------------
            */

            $table->string('program')
                ->nullable();

            $table->string('department')
                ->nullable();

            $table->year('graduation_year')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Professional Information
            |--------------------------------------------------------------------------
            */

            $table->string('job_title')
                ->nullable();

            $table->string('company')
                ->nullable();

            $table->string('location')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Story Information
            |--------------------------------------------------------------------------
            */

            $table->string('story_title');

            $table->text('short_description');

            $table->longText('story');

            $table->text('quote')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Story Media
            |--------------------------------------------------------------------------
            */

            $table->enum(
                'media_type',
                [
                    'image',
                    'video',
                ]
            )->default('image');

            /*
             * Local image filename/path
             *
             * Example:
             * student-umer.jpg
             *
             * OR:
             * templates/images/student-stories/student-umer.jpg
             */
            $table->string('image')
                ->nullable();

            /*
             * Local uploaded video filename/path
             */
            $table->string('video')
                ->nullable();

            /*
             * External video URL
             *
             * Example:
             * YouTube / Vimeo / hosted MP4 URL
             */
            $table->string('video_url', 1000)
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Social / Professional Links
            |--------------------------------------------------------------------------
            */

            $table->string('social_post_url', 1000)
                ->nullable();

            $table->string('professional_url', 1000)
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Publishing Settings
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_featured')
                ->default(false);

            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamp('published_at')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('is_active');
            $table->index('is_featured');
            $table->index('sort_order');
            $table->index('published_at');

            $table->index([
                'is_active',
                'published_at',
            ]);

            $table->index([
                'is_active',
                'is_featured',
                'sort_order',
            ]);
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