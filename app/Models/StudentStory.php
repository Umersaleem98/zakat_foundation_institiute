<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StudentStory extends Model
{
    use HasFactory;

    protected $table = 'student_stories';

    protected $fillable = [
        'name',
        'slug',
        'email',
        'program',
        'department',
        'graduation_year',
        'job_title',
        'company',
        'location',
        'story_title',
        'short_description',
        'story',
        'quote',
        'media_type',
        'image',
        'video',
        'video_url',
        'social_post_url',
        'professional_url',
        'is_featured',
        'is_active',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    protected $appends = [
        'image_url',
        'video_file_url',
        'display_video_url',
        'is_published',
    ];

    /*
    |--------------------------------------------------------------------------
    | Route Binding
    |--------------------------------------------------------------------------
    */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }


    /*
    |--------------------------------------------------------------------------
    | Active Stories
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }


    /*
    |--------------------------------------------------------------------------
    | Published Stories
    |--------------------------------------------------------------------------
    |
    | NULL published_at means publish immediately.
    |
    */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {

            $query
                ->whereNull('published_at')
                ->orWhere(
                    'published_at',
                    '<=',
                    now()
                );
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Homepage Ordering
    |--------------------------------------------------------------------------
    */

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }


    /*
    |--------------------------------------------------------------------------
    | Image URL
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (
            Str::startsWith(
                $this->image,
                ['http://', 'https://']
            )
        ) {
            return $this->image;
        }

        $image = ltrim($this->image, '/');

        if (Str::startsWith($image, 'templates/')) {
            return \App\Support\SiteAsset::url($image);
        }

        return \App\Support\SiteAsset::url(
            'templates/images/student-stories/' .
            basename($image)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Video File URL
    |--------------------------------------------------------------------------
    */

    public function getVideoFileUrlAttribute(): ?string
    {
        if (!$this->video) {
            return null;
        }

        if (
            Str::startsWith(
                $this->video,
                ['http://', 'https://']
            )
        ) {
            return $this->video;
        }

        $video = ltrim($this->video, '/');

        if (Str::startsWith($video, 'templates/')) {
            return \App\Support\SiteAsset::url($video);
        }

        return \App\Support\SiteAsset::url(
            'templates/videos/student-stories/' .
            basename($video)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Video To Display
    |--------------------------------------------------------------------------
    */

    public function getDisplayVideoUrlAttribute(): ?string
    {
        return $this->video_file_url
            ?: $this->video_url;
    }


    /*
    |--------------------------------------------------------------------------
    | Publication Status
    |--------------------------------------------------------------------------
    */

    public function getIsPublishedAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if (!$this->published_at) {
            return true;
        }

        return $this->published_at->lte(now());
    }
}