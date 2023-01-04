<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'photo',
        'qualification',
        'entry_requirements',
        'graduation_requirements',
        'type',
    ];

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}