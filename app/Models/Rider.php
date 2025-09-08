<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rider extends Model
{
    protected $fillable = [
        'name', 'phone', 'latitude', 'longitude', 'is_available'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
