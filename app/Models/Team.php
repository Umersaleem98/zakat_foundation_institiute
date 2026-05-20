<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'teams';

     protected $fillable = [
        'name',
        'designation',
        'description',
        'email',
        'phone',
        'linkedin',
        'profile_photo',
        'status'
    ];
}
