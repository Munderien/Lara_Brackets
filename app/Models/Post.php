<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Stuurt data naar de table 
    protected $fillable = [
        'title',
        'description',
        'image',
    ];
}
