<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = [
        'title', 'badge', 'description', 
        'primary_link', 'secondary_link', 
        'image_path', 'order', 'is_active'
    ];
}
