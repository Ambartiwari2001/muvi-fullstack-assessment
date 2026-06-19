<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description', 
        'category_id',
        'release_year',
        'duration',
        'status',
        'thumbnail_url'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}