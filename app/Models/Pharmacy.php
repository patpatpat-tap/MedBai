<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    protected $fillable = [
        'name', 'address', 'latitude', 'longitude', 'phone', 'is_open'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
