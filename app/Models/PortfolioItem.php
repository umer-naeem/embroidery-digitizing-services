<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'before_image_label',
        'after_image_label',
        'description',
        'is_featured',
        'sort_order',
    ];
}
