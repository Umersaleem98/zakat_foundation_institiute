<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'image',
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
        'linkedin_url',
        'facebook_url',
        'instagram_url',
        'website_url',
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

    /*
     * Add image_url automatically when the model
     * is converted into an array or JSON.
     */
    protected $appends = [
        'image_url',
    ];

    /*
     * Use the slug instead of the numeric ID
     * for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /*
     * Return the complete public URL of the alumni image.
     *
     * Database value:
     * john-profile.jpg
     *
     * Generated URL:
     * /templates/images/alumni/john-profile.jpg
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        $fileName = basename(
            str_replace('\\', '/', $this->image)
        );

        return \App\Support\SiteAsset::url(
            'templates/images/alumni/' . $fileName
        );
    }

    /*
     * Determine whether the alumni story can
     * currently be displayed publicly.
     */
    public function getIsPublishedAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        return is_null($this->published_at) ||
            $this->published_at->isPast();
    }
}