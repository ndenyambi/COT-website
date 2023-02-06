<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slogan',
        'description',
        'photo',
        'github',
        'linkedin',
        'email',
        'whatsapp',
        'whatsapp_num',
        'phone',
    ];
}
