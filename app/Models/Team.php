<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    public const CATEGORY_MANAGEMENT = 'management';
    public const CATEGORY_FACULTY = 'faculty';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'designation',
        'department',
        'qualification',
        'specialization',
        'experience',
        'email',
        'phone',
        'bio',
        'image',
        'linkedin_url',
        'facebook_url',
        'twitter_url',
        'website_url',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'experience' => 'integer',
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public static function categories(): array
    {
        return [
            self::CATEGORY_MANAGEMENT,
            self::CATEGORY_FACULTY,
        ];
    }
}