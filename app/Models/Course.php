<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'credit_value',
        'master',
        'level',
        'option_id',
        'semester',
    ];

    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}