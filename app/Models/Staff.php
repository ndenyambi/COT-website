<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo',
        'post',
        'instagram',
        'description',
        'skills',
        'email',
        'phone_number',
        'facebook',
        'twitter',
        'linkedin',
        'degrees',
        'courses',
        'biography',
        'books_publications',
        'conferences_submits',
        'certifications_trainings',
        'distinctions',
    ];
}