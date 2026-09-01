<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasFactory;

    /**
     * Database table.
     */
    protected $table = 'contact_us';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'inquiry_type',
        'subject',
        'message',
        'consent',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
        ];
    }
}