<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        return asset(
            'templates/images/student-stories/' .
            basename($this->image)
        );
    }

    public function getVideoFileUrlAttribute(): ?string
    {
        if (!$this->video) {
            return null;
        }

        return asset(
            'templates/videos/student-stories/' .
            basename($this->video)
        );
    }

    public function getIsPublishedAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        return is_null($this->published_at) ||
            $this->published_at->isPast();
    }
}