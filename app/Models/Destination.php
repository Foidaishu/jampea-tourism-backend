<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
        'category_id',
        'ticket_price',
        'open_time',
        'image',
    ];
    
    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return $this->image 
            ? asset('storage/' . $this->image)
            : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
