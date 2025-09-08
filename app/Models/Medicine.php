<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name', 'slug', 'brand', 'type', 'category_id', 'description', 'image_path',
        'is_prescription_only', 'stock', 'price', 'is_available'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
