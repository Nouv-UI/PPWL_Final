<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'nim',
        'headline',
        'bio',
        'email',
        'github_url',
        'linkedin_url',
        'avatar',
    ];
}
