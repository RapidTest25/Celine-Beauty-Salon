<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries';
    protected $fillable = [
        'title',
        'category',
        'before_image',
        'after_image',
        'client',
        'date',
        'highlight',
        'description',
        'duration',
        'expertise',
        'rating',
    ];
}
